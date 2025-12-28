<?php
// segurança básica
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : -1;

$arquivoDespesas = 'despesas.json';
$arquivoConta = 'conta.json';
$arquivoMovimentos = 'movimentos.json';

// carrega despesas
$despesas = file_exists($arquivoDespesas) ? json_decode(file_get_contents($arquivoDespesas), true) : [];
if (!is_array($despesas) || !isset($despesas[$id])) {
    header('Location: index.php');
    exit;
}

// carrega conta
$conta = file_exists($arquivoConta) ? json_decode(file_get_contents($arquivoConta), true) : ['saldo' => 0];
$saldo = floatval($conta['saldo'] ?? 0);

// carrega movimentos
$movimentos = file_exists($arquivoMovimentos) ? json_decode(file_get_contents($arquivoMovimentos), true) : [];

// despesa a remover
$despesa = $despesas[$id];

// percorre parcelas e remove movimentações correspondentes
if(!empty($despesa['parcelas']) && is_array($despesa['parcelas'])){
    foreach($despesa['parcelas'] as $p){
        if(!empty($p['pago'])){
            $valor = floatval($p['valor'] ?? 0);

            // devolve o valor pago para o saldo
            $saldo += $valor;

            // remove todas as movimentações correspondentes à despesa
            foreach($movimentos as $k => $m){
                if(isset($m['descricao']) && strpos($m['descricao'], $despesa['descricao']) !== false){
                    unset($movimentos[$k]);
                }
            }
        }
    }
}

// atualiza conta
$conta['saldo'] = $saldo;
file_put_contents($arquivoConta, json_encode($conta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// salva movimentos atualizados
$movimentos = array_values($movimentos); // reindexa
file_put_contents($arquivoMovimentos, json_encode($movimentos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// remove despesa
array_splice($despesas, $id, 1);
file_put_contents($arquivoDespesas, json_encode($despesas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// volta para página principal
header('Location: index.php');
exit;