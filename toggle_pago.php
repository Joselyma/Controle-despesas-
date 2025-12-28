<?php
/* ===============================
   CARREGAR DADOS
================================ */
$despesas = file_exists("despesas.json")
    ? json_decode(file_get_contents("despesas.json"), true)
    : [];

$conta = file_exists("conta.json")
    ? json_decode(file_get_contents("conta.json"), true)
    : ["saldo" => 0];

$movimentos = file_exists("movimentos.json")
    ? json_decode(file_get_contents("movimentos.json"), true)
    : [];

if (!is_array($despesas))   $despesas = [];
if (!is_array($movimentos)) $movimentos = [];

/* ===============================
   DADOS RECEBIDOS
================================ */
$id = intval($_POST['id'] ?? -1);
$p  = intval($_POST['p'] ?? -1);
$pagamentoFinal = trim($_POST['pagamento_final'] ?? '');

if (!isset($despesas[$id]['parcelas'][$p])) {
    header("Location: index.php");
    exit;
}

$parcela = &$despesas[$id]['parcelas'][$p];
$valor   = floatval($parcela['valor']);

/* ===============================
   TOGGLE PAGO / ESTORNO
================================ */
if (empty($parcela['pago'])) {
    // 🔻 PAGAR PARCELA
    $parcela['pago'] = true;
    $parcela['data_pagamento'] = date('Y-m-d H:i:s');
    $parcela['forma_pagamento'] = $pagamentoFinal;

    // Debita saldo (pode ficar negativo)
    $conta['saldo'] -= $valor;

    // Registra movimento
    $movimentos[] = [
        "descricao" => $despesas[$id]['descricao'],
        "valor"     => $valor,
        "tipo"      => "saida",
        "data"      => date('Y-m-d H:i:s')
    ];

} else {
    // 🔺 DESFAZER PAGAMENTO (ESTORNO)
    $parcela['pago'] = false;
    unset($parcela['data_pagamento'], $parcela['forma_pagamento']);

    // Estorna saldo
    $conta['saldo'] += $valor;

    // Registra estorno
    $movimentos[] = [
        "descricao" => "Estorno - " . $despesas[$id]['descricao'],
        "valor"     => $valor,
        "tipo"      => "entrada",
        "data"      => date('Y-m-d H:i:s')
    ];
}

/* ===============================
   SALVAR DADOS
================================ */
file_put_contents(
    "despesas.json",
    json_encode($despesas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

file_put_contents(
    "conta.json",
    json_encode($conta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

file_put_contents(
    "movimentos.json",
    json_encode($movimentos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

header("Location: index.php");
exit;