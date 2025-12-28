<?php
// ====== CARREGAR ARQUIVOS JSON ======
$categorias = file_exists("categorias.json")
    ? json_decode(file_get_contents("categorias.json"), true)
    : [];

$pagamentos = file_exists("pagamentos.json")
    ? json_decode(file_get_contents("pagamentos.json"), true)
    : [];

$despesas = file_exists("despesas.json")
    ? json_decode(file_get_contents("despesas.json"), true)
    : [];

if (!is_array($categorias)) $categorias = [];
if (!is_array($pagamentos)) $pagamentos = [];
if (!is_array($despesas))   $despesas   = [];

/* =========================
   NOVA CATEGORIA
========================= */
if (!empty($_POST['nova_categoria'])) {
    $nova = trim($_POST['nova_categoria']);

    if ($nova !== '' && !in_array($nova, $categorias)) {
        $categorias[] = $nova;
        file_put_contents(
            "categorias.json",
            json_encode($categorias, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    header("Location: index.php");
    exit;
}

/* =========================
   NOVA FORMA DE PAGAMENTO
========================= */
if (!empty($_POST['novo_pagamento'])) {
    $novo = trim($_POST['novo_pagamento']);

    if ($novo !== '' && !in_array($novo, $pagamentos)) {
        $pagamentos[] = $novo;
        file_put_contents(
            "pagamentos.json",
            json_encode($pagamentos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    header("Location: index.php");
    exit;
}

/* =========================
   NOVA DESPESA
========================= */
if (!empty($_POST['descricao'])) {

    $descricao  = trim($_POST['descricao']);
    $categoria  = $_POST['categoria'] ?? '';
    $valorTotal = floatval($_POST['valor'] ?? 0);
    $pagamento  = $_POST['pagamento_origem'] ?? '';
    $parcelado  = $_POST['parcelado'] ?? 'nao';

    // ✅ DATA DA DESPESA
    $data = date('Y-m-d');

    $parcelas = [];

    if ($parcelado === 'sim') {
        // 🔹 DESPESA PARCELADA
        $parcelasQtd = max(1, intval($_POST['parcelas'] ?? 1));
        $vencimento  = $_POST['vencimento'] ?? date('Y-m-d');
        $valorParcela = round($valorTotal / $parcelasQtd, 2);

        for ($i = 0; $i < $parcelasQtd; $i++) {
            $parcelas[] = [
                "valor"      => $valorParcela,
                "vencimento" => date(
                    'Y-m-d',
                    strtotime("+$i month", strtotime($vencimento))
                ),
                "pago" => false
            ];
        }

    } else {
        // 🔹 DESPESA NÃO PARCELADA → 1 PARCELA ÚNICA
        $parcelas[] = [
            "valor"      => round($valorTotal, 2),
            "vencimento" => date('Y-m-d'),
            "pago" => false
        ];
    }

    // ✅ SALVA COM OS DOIS NOMES
    $despesas[] = [
        "descricao"      => $descricao,
        "categoria"      => $categoria,
        "valor"          => $valorTotal,
        "pagamento"      => $pagamento,
        "data"           => $data,          // 👈 index.php usa este
        "data_registro"  => $data,          // 👈 compatibilidade
        "parcelas"       => $parcelas
    ];

    file_put_contents(
        "despesas.json",
        json_encode($despesas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    header("Location: index.php");
    exit;
}

/* =========================
   FALLBACK
========================= */
header("Location: index.php");
exit;