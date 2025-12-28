<?php
$movimentos = file_exists("movimentos.json")
    ? json_decode(file_get_contents("movimentos.json"), true)
    : [];

$conta = file_exists("conta.json")
    ? json_decode(file_get_contents("conta.json"), true)
    : ["saldo" => 0];

$id = intval($_GET['id'] ?? -1);

if (!isset($movimentos[$id])) {
    header("Location: conta.php");
    exit;
}

$mov = $movimentos[$id];

// Estorna saldo
if ($mov['tipo'] === 'entrada') {
    $conta['saldo'] -= $mov['valor'];
} else {
    $conta['saldo'] += $mov['valor'];
}

// Remove movimento
unset($movimentos[$id]);
$movimentos = array_values($movimentos);

file_put_contents("movimentos.json", json_encode($movimentos, JSON_PRETTY_PRINT));
file_put_contents("conta.json", json_encode($conta, JSON_PRETTY_PRINT));

header("Location: conta.php");
exit;