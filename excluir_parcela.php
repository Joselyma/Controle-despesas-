<?php
$id = $_GET['id'] ?? null;
$p  = $_GET['p']  ?? null;

$arquivo = "despesas.json";
$dados = json_decode(file_get_contents($arquivo), true);

if(isset($dados[$id]['parcelas'][$p])){
  unset($dados[$id]['parcelas'][$p]);
  $dados[$id]['parcelas'] = array_values($dados[$id]['parcelas']);

  // se não sobrar parcelas, remove a despesa inteira
  if(count($dados[$id]['parcelas']) == 0){
    unset($dados[$id]);
    $dados = array_values($dados);
  }

  file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT));
}

header("Location: index.php");
exit;