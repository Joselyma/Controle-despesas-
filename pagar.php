<?php
$despesas = json_decode(file_get_contents("despesas.json"), true);
$conta    = json_decode(file_get_contents("conta.json"), true);
$movimentos = file_exists("movimentos.json") ? json_decode(file_get_contents("movimentos.json"), true) : [];

$id = $_POST['despesa_id'];
$p  = $_POST['parcela_index'];
$desfazer = isset($_POST['desfazer']);
$pagamento_usado = $_POST['pagamento_usado'] ?? '';

if(!$desfazer) {
    $despesas[$id]['parcelas'][$p]['pago'] = true;
    $despesas[$id]['parcelas'][$p]['forma'] = $pagamento_usado;

    // Atualiza saldo
    $valor = floatval($despesas[$id]['parcelas'][$p]['valor'] ?? 0);
    $conta['saldo'] -= $valor;

    $movimentos[] = [
        "descricao"=>"Pagamento parcela: ".$despesas[$id]['descricao'],
        "valor"=>$valor,
        "tipo"=>"saida",
        "forma"=>$pagamento_usado,
        "data"=>date('Y-m-d H:i:s')
    ];

} else {
    $despesas[$id]['parcelas'][$p]['pago'] = false;

    $valor = floatval($despesas[$id]['parcelas'][$p]['valor'] ?? 0);
    $conta['saldo'] += $valor;

    $movimentos[] = [
        "descricao"=>"Estorno parcela: ".$despesas[$id]['descricao'],
        "valor"=>$valor,
        "tipo"=>"entrada",
        "data"=>date('Y-m-d H:i:s')
    ];
}

file_put_contents("despesas.json", json_encode($despesas, JSON_PRETTY_PRINT));
file_put_contents("conta.json", json_encode($conta, JSON_PRETTY_PRINT));
file_put_contents("movimentos.json", json_encode($movimentos, JSON_PRETTY_PRINT));

header("Location: index.php");