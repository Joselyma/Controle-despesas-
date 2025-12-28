<?php
$despesasFile = "despesas.json";
$despesas = json_decode(file_get_contents($despesasFile), true);

$id = $_GET['id'];
$p  = $_GET['p'];

if($_SERVER['REQUEST_METHOD']=='POST'){
  $despesas[$id]['parcelas'][$p]['valor'] = $_POST['valor'];
  $despesas[$id]['parcelas'][$p]['vencimento'] = $_POST['vencimento'];
  file_put_contents($despesasFile, json_encode($despesas, JSON_PRETTY_PRINT));
  header("Location: index.php"); exit;
}

$par = $despesas[$id]['parcelas'][$p];
?>
<form method="post" style="padding:20px;font-family:Arial">
<h3>Editar Parcela</h3>
<input type="number" step="0.01" name="valor" value="<?= $par['valor'] ?>"><br><br>
<input type="date" name="vencimento" value="<?= $par['vencimento'] ?>"><br><br>
<button>Salvar</button>
</form>