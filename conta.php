<?php
$conta = file_exists("conta.json")
  ? json_decode(file_get_contents("conta.json"), true)
  : ["saldo"=>0];

$movimentos = file_exists("movimentos.json")
  ? json_decode(file_get_contents("movimentos.json"), true)
  : [];

$saldo = floatval($conta['saldo'] ?? 0);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Conta / Saldo</title>
<style>
body{margin:0;font-family:Arial;background:#eef2f6}
.app{max-width:420px;margin:auto;padding:10px}
.card{background:#fff;padding:15px;border-radius:16px;margin-bottom:12px;box-shadow:0 6px 15px rgba(0,0,0,.08)}
input,select,button{width:100%;padding:12px;margin-top:6px;border-radius:12px;border:1px solid #ccc}
button{background:#0d6efd;color:#fff;border:none;cursor:pointer}
.entrada{color:green}
.saida{color:red}
a{cursor:pointer}
</style>
</head>
<body>
<div class="app">

<h2>🏦 Conta</h2>

<div class="card" style="text-align:center">
<h3>Saldo Atual</h3>
<h1>R$ <?=number_format($saldo,2,',','.')?></h1>
</div>

<form action="movimentar.php" method="post" class="card">
<input name="descricao" placeholder="Descrição" required>
<input type="number" step="0.01" name="valor" placeholder="Valor" required>
<select name="tipo" required>
  <option value="">Tipo</option>
  <option value="entrada">➕ Entrada</option>
  <option value="saida">➖ Saída</option>
</select>
<button>Salvar Movimentação</button>
</form>

<div class="card">
<h3>Movimentações</h3>
<?php foreach(array_reverse($movimentos, true) as $i => $m): ?>
<div style="border-bottom:1px solid #eee;padding:8px 0;display:flex;justify-content:space-between;gap:10px">
  <div>
    <b><?=htmlspecialchars($m['descricao'])?></b><br>
    <span class="<?=($m['tipo'] ?? '')?>">
      <?= ($m['tipo'] ?? '')=='entrada' ? '+' : '-' ?>
      R$ <?=number_format($m['valor'],2,',','.')?>
    </span><br>
    <small><?=date('d/m/Y H:i',strtotime($m['data'] ?? ''))?></small>
  </div>

  <a href="excluir_movimento.php?id=<?=$i?>"
     onclick="return confirm('Excluir esta movimentação?')"
     style="color:red;font-weight:bold;text-decoration:none;font-size:18px">
     ✖
  </a>
</div>
<?php endforeach ?>
</div>

<a href="index.php">⬅ Voltar despesas</a>

</div>
</body>
</html>