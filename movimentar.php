<?php
$conta = file_exists("conta.json")
    ? json_decode(file_get_contents("conta.json"), true)
    : ["saldo" => 0];

$movimentos = file_exists("movimentos.json")
    ? json_decode(file_get_contents("movimentos.json"), true)
    : [];

$descricao = trim($_POST['descricao'] ?? '');
$valor     = floatval($_POST['valor'] ?? 0);
$tipo      = $_POST['tipo'] ?? '';

if ($descricao === '' || $valor <= 0 || !in_array($tipo, ['entrada','saida'])) {
    header("Location: conta.php");
    exit;
}

// Atualiza saldo
if ($tipo === 'entrada') {
    $conta['saldo'] += $valor;
} else {
    $conta['saldo'] -= $valor;
}

// Salva movimento
$movimentos[] = [
    "descricao" => $descricao,
    "valor"     => $valor,
    "tipo"      => $tipo,
    "data"      => date('Y-m-d H:i:s')
];

file_put_contents("conta.json", json_encode($conta, JSON_PRETTY_PRINT));
file_put_contents("movimentos.json", json_encode($movimentos, JSON_PRETTY_PRINT));

header("Location: conta.php");
exit;