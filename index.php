<?php
/* ===== CARREGAR DADOS ===== */
$categorias = file_exists("categorias.json") ? json_decode(file_get_contents("categorias.json"), true) : [];
$pagamentos = file_exists("pagamentos.json") ? json_decode(file_get_contents("pagamentos.json"), true) : [];
$despesas   = file_exists("despesas.json")   ? json_decode(file_get_contents("despesas.json"), true)   : [];

if(!is_array($categorias)) $categorias=[];
if(!is_array($pagamentos)) $pagamentos=[];
if(!is_array($despesas))   $despesas=[];

$conta = file_exists("conta.json")
  ? json_decode(file_get_contents("conta.json"), true)
  : ["saldo"=>0];

$movimentos = file_exists("movimentos.json")
  ? json_decode(file_get_contents("movimentos.json"), true)
  : [];

$saldoConta = floatval($conta['saldo'] ?? 0);

/* ===== TOTAIS ===== */
$totalDivida = 0;
$totalPago   = 0;

foreach ($despesas as $d){
  if(!empty($d['parcelas']) && is_array($d['parcelas'])){
    foreach ($d['parcelas'] as $p){
      $valor = floatval($p['valor'] ?? 0);
      $totalDivida += $valor;
      if(!empty($p['pago'])) $totalPago += $valor;
    }
  }
}

$totalAberto = $totalDivida - $totalPago;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Controle de Despesas</title>
<style>
body{margin:0;font-family:Arial;background:#eef2f6}
.app{max-width:420px;margin:auto;padding:10px}
h2{text-align:center}
.card{background:#fff;padding:15px;border-radius:16px;margin-bottom:12px;box-shadow:0 6px 15px rgba(0,0,0,.08)}
input,select,button{width:100%;padding:12px;margin-top:6px;border-radius:12px;border:1px solid #ccc;font-size:15px}
button{background:#0d6efd;color:#fff;border:none;cursor:pointer}
.field{display:flex;gap:6px;align-items:center}
.icon{padding:10px;background:#e9ecef;border-radius:10px;cursor:pointer}
.despesa{padding:12px;border-bottom:1px solid #eee;position:relative}
.btn-ver{background:#6c757d;padding:8px;border-radius:12px;font-size:14px;width:100%;color:#fff}
.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:10}
.modal-content{background:#fff;max-width:360px;margin:60px auto;border-radius:16px;padding:15px}
.parcela{display:flex;justify-content:space-between;padding:10px;border-radius:12px;margin-bottom:6px;font-size:13px}
.verde{background:#d4edda}
.vencida{background:#f8d7da}
.neutra{background:#f1f1f1}
.totais{display:flex;gap:6px;text-align:center}
.totais div{flex:1;padding:10px;border-radius:12px;text-align:center;cursor:pointer}
.t-divida{background:#fff3cd}
.t-pago{background:#d4edda}
.t-aberto{background:#f8d7da}
.excluir-despesa{position:absolute;top:12px;right:12px}
.excluir-despesa button{background:none;border:none;color:#dc3545;font-size:18px;padding:4px;cursor:pointer}
</style>
<script>
function abrir(id){document.getElementById(id).style.display='block'}
function fechar(id){document.getElementById(id).style.display='none'}
function parcelar(){
  let v=document.getElementById('parcelado').value;
  document.getElementById('parcelasBox').style.display = v==='sim'?'block':'none';
}
</script>
</head>
<body>
<div class="app">

<h2>💰 Controle de Despesas</h2>

<!-- SALDO CONTA -->
<div class="card" style="text-align:center">
Saldo da Conta<br>
<b>R$ <?=number_format($saldoConta,2,',','.')?></b><br>
<a href="conta.php">Movimentar</a>
</div>

<!-- USO POR FORMA DE PAGAMENTO -->
<div class="card" style="text-align:center">
  <button class="btn-ver" onclick="abrir('modalPagamentos')">
    💳 Ver uso por forma de pagamento
  </button>
</div>

<!-- TOTAIS -->
<div class="card totais">
  <div class="t-divida" onclick="abrir('modalDivida')">
    Dívida<br>R$ <?=number_format($totalDivida,2,',','.')?>
  </div>
  <div class="t-pago" onclick="abrir('modalPago')">
    Pago<br>R$ <?=number_format($totalPago,2,',','.')?>
  </div>
  <div class="t-aberto" onclick="abrir('modalAberto')">
    Aberto<br>R$ <?=number_format($totalAberto,2,',','.')?>
  </div>
</div>

<!-- NOVA DESPESA -->
<form action="salvar.php" method="post" class="card">
<input name="descricao" placeholder="Descrição" required>

<div class="field">
<select name="categoria" required>
<option value="">Categoria</option>
<?php foreach($categorias as $c): ?>
<option><?=htmlspecialchars($c)?></option>
<?php endforeach ?>
</select>
<div class="icon" onclick="abrir('modalCat')">✏️</div>
</div>

<input type="number" step="0.01" name="valor" placeholder="Valor total" required>

<div class="field">
<select name="pagamento_origem" required>
<option value="">Forma de pagamento</option>
<?php foreach($pagamentos as $p): ?>
<option><?=htmlspecialchars($p)?></option>
<?php endforeach ?>
</select>
<div class="icon" onclick="abrir('modalPag')">✏️</div>
</div>

<select name="parcelado" id="parcelado" onchange="parcelar()">
<option value="nao">Despesa parcelada? NÃO</option>
<option value="sim">Despesa parcelada? SIM</option>
</select>

<div id="parcelasBox" style="display:none">
<input type="number" name="parcelas" min="1" value="2">
<input type="date" name="vencimento">
</div>

<button>Salvar Despesa</button>
</form>

<!-- LISTA DE DESPESAS -->
<div class="card">
<?php foreach($despesas as $i=>$d): $parcelas=$d['parcelas']??[]; ?>
<div class="despesa">

<form class="excluir-despesa" action="excluir_despesa.php" method="post"
      onsubmit="return confirm('Excluir despesa?')">
  <input type="hidden" name="id" value="<?=$i?>">
  <button>🗑️</button>
</form>

<b><?=htmlspecialchars($d['descricao'] ?? '')?></b>
<small>
  — <?=!empty($d['data']) ? date('d/m/Y', strtotime($d['data'])) : ''?>
</small><br>

<?=count($parcelas)?> parcelas
<button class="btn-ver" onclick="abrir('modal<?=$i?>')">Ver parcelas</button>
</div>

<!-- MODAL PARCELAS -->
<div class="modal" id="modal<?=$i?>">
<div class="modal-content">
<h3><?=htmlspecialchars($d['descricao'] ?? '')?></h3>

<?php foreach($parcelas as $p=>$par): ?>
<?php
$classeParcela = 'neutra';
if(!empty($par['pago'])) $classeParcela='verde';
elseif(!empty($par['vencimento']) && strtotime($par['vencimento']) < time()) $classeParcela='vencida';
?>
<div class="parcela <?=$classeParcela?>">
Parcela <?=$p+1?><br>
<?=!empty($par['vencimento']) ? date('d/m/Y',strtotime($par['vencimento'])) : ''?><br>
R$ <?=number_format($par['valor'],2,',','.')?>

<form action="pagar.php" method="post" style="margin-top:6px">
  <input type="hidden" name="despesa_id" value="<?=$i?>">
  <input type="hidden" name="parcela_index" value="<?=$p?>">

  <?php if(empty($par['pago'])): ?>
    <select name="pagamento_usado" required>
      <option value="">Escolha forma de pagamento</option>
      <?php foreach($pagamentos as $pg): ?>
        <option value="<?=htmlspecialchars($pg)?>"><?=htmlspecialchars($pg)?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Marcar como pago</button>
  <?php else: ?>
    <button type="submit" name="desfazer" value="1">Desfazer pagamento</button>
  <?php endif; ?>
</form>
</div>
<?php endforeach ?>

<button onclick="fechar('modal<?=$i?>')">Fechar</button>
</div>
</div>
<?php endforeach ?>
</div>

<!-- MODAIS CATEGORIA -->
<div class="modal" id="modalCat">
<div class="modal-content">
<h3>Categorias</h3>
<form action="salvar_categoria.php" method="post">
<input name="nova_categoria" placeholder="Nova categoria" required>
<button>Cadastrar</button>
</form>
<hr>
<?php foreach($categorias as $i=>$c): ?>
<div style="display:flex;justify-content:space-between">
<?=htmlspecialchars($c)?>
<form action="excluir.php" method="post">
<input type="hidden" name="id" value="<?=$i?>">
<button style="background:#dc3545">🗑️</button>
</form>
</div>
<?php endforeach ?>
<button onclick="fechar('modalCat')">Fechar</button>
</div>
</div>

<!-- MODAIS PAGAMENTO -->
<div class="modal" id="modalPag">
<div class="modal-content">
<h3>Pagamentos</h3>
<form action="salvar_pagamento.php" method="post">
<input name="novo_pagamento" placeholder="Nova forma de pagamento" required>
<button>Cadastrar</button>
</form>
<hr>
<?php foreach($pagamentos as $i=>$p): ?>
<div style="display:flex;justify-content:space-between">
<?=htmlspecialchars($p)?>
<form action="excluir_pagamento.php" method="post">
<input type="hidden" name="id" value="<?=$i?>">
<button style="background:#dc3545">🗑️</button>
</form>
</div>
<?php endforeach ?>
<button onclick="fechar('modalPag')">Fechar</button>
</div>
</div>

<!-- MODAL USO POR FORMA DE PAGAMENTO -->
<div class="modal" id="modalPagamentos">
<div class="modal-content">
<iframe src="pagamento.php" style="width:100%;height:380px;border:none"></iframe>
<button onclick="fechar('modalPagamentos')">Fechar</button>
</div>
</div>

</div>
</body>
</html>