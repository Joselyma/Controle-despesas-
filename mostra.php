<?php
$despesas = file_exists("despesas.json")
  ? json_decode(file_get_contents("despesas.json"), true)
  : [];

if(!is_array($despesas)) $despesas = [];

$tipo = $_GET['tipo'] ?? 'divida';

$titulo = match($tipo){
  'pago'   => 'Parcelas Pagas',
  'aberto' => 'Parcelas em Aberto',
  default  => 'Todas as Dívidas'
};
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title><?= $titulo ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{margin:0;font-family:Arial;background:#eef2f6}
.box{max-width:420px;margin:20px auto;background:#fff;padding:15px;border-radius:16px}
h2{text-align:center;margin-top:0}

.parcela{
  display:flex;
  justify-content:space-between;
  padding:10px;
  border-radius:12px;
  margin-bottom:8px;
  font-size:14px
}
.verde{background:#d4edda}
.vermelho{background:#f8d7da}
.neutra{background:#f1f1f1}

small{color:#555}
button{
  width:100%;
  padding:12px;
  border:none;
  border-radius:12px;
  background:#6c757d;
  color:#fff;
  margin-top:10px
}
</style>
</head>

<body>

<div class="box">
<h2><?= $titulo ?></h2>

<?php
$achou = false;

foreach($despesas as $d){
  if(empty($d['parcelas']) || !is_array($d['parcelas'])) continue;

  foreach($d['parcelas'] as $p){
    $pago = !empty($p['pago']);
    $vencida = !$pago && ($p['vencimento'] ?? '') < date('Y-m-d');

    if(
      ($tipo == 'pago'   && !$pago) ||
      ($tipo == 'aberto' &&  $pago)
    ) continue;

    $classe = $pago ? 'verde' : ($vencida ? 'vermelho' : 'neutra');

    $achou = true;
?>
<div class="parcela <?= $classe ?>">
  <div>
    <b><?= htmlspecialchars($d['descricao'] ?? '') ?></b><br>
    <small><?= date('d/m/Y', strtotime($p['vencimento'])) ?></small>
  </div>
  <div>
    R$ <?= number_format($p['valor'],2,',','.') ?><br>
    <small><?= $pago ? 'Pago' : 'Em aberto' ?></small>
  </div>
</div>
<?php
  }
}

if(!$achou){
  echo "<p style='text-align:center'>Nenhum registro encontrado.</p>";
}
?>

<button onclick="window.close()">Fechar</button>
</div>

</body>
</html>