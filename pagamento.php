<?php
/* ===== CARREGAR DADOS ===== */
$pagamentos = file_exists("pagamentos.json")
  ? json_decode(file_get_contents("pagamentos.json"), true)
  : [];

$despesas = file_exists("despesas.json")
  ? json_decode(file_get_contents("despesas.json"), true)
  : [];

if(!is_array($pagamentos)) $pagamentos=[];
if(!is_array($despesas))   $despesas=[];

/* ===== INICIAR ===== */
$totais = [];
$lista  = [];

foreach($pagamentos as $p){
  $totais[$p] = 0;
  $lista[$p]  = [];
}

/* ===== PROCESSAR DESPESAS ===== */
foreach($despesas as $d){

  /* ===== DESPESA PARCELADA (NOVO PADRÃO) ===== */
  if(!empty($d['parcelas']) && is_array($d['parcelas'])){
    foreach($d['parcelas'] as $par){

      if(empty($par['pago'])) continue;

      // NOVO
      $forma = $par['pagamento_final']
        // LEGADO
        ?? ($d['pagamento'] ?? '');

      if(!$forma) continue;

      $valor = floatval($par['valor'] ?? 0);

      if(!isset($totais[$forma])){
        $totais[$forma] = 0;
        $lista[$forma]  = [];
      }

      $totais[$forma] += $valor;

      $lista[$forma][] = [
        'descricao' => $d['descricao'] ?? '',
        'valor'     => $valor,
        'data'      => $par['vencimento'] ?? ''
      ];
    }

  /* ===== DESPESA NÃO PARCELADA (ANTIGO) ===== */
  } else {

    if(empty($d['pago'])) continue;

    $forma = $d['pagamento'] ?? '';
    if(!$forma) continue;

    $valor = floatval($d['valor'] ?? 0);

    if(!isset($totais[$forma])){
      $totais[$forma] = 0;
      $lista[$forma]  = [];
    }

    $totais[$forma] += $valor;

    $lista[$forma][] = [
      'descricao' => $d['descricao'] ?? '',
      'valor'     => $valor,
      'data'      => $d['data'] ?? ''
    ];
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pagamentos</title>

<style>
body{margin:0;font-family:Arial;background:#f4f6f8}
.app{max-width:420px;margin:auto;padding:10px}
.card{
  background:#fff;
  padding:14px;
  border-radius:16px;
  margin-bottom:10px;
  box-shadow:0 6px 15px rgba(0,0,0,.08)
}
.titulo{text-align:center;margin-bottom:10px}
.linha{
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:#f1f1f1;
  padding:10px;
  border-radius:12px
}
.valor{font-weight:bold}
.btn{
  margin-top:10px;
  width:100%;
  background:#6c757d;
  color:#fff;
  border:none;
  padding:8px;
  border-radius:12px
}
.modal{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.5);
  z-index:10
}
.modal-content{
  background:#fff;
  max-width:360px;
  margin:60px auto;
  border-radius:16px;
  padding:15px
}
.item{
  display:flex;
  justify-content:space-between;
  padding:8px;
  background:#f1f1f1;
  border-radius:10px;
  margin-bottom:6px;
  font-size:13px
}
small{color:#6c757d}
</style>

<script>
function abrir(id){document.getElementById(id).style.display='block'}
function fechar(id){document.getElementById(id).style.display='none'}
</script>
</head>

<body>
<div class="app">

<div class="titulo">
  <h3>💳 Total por Forma de Pagamento</h3>
</div>

<?php foreach($totais as $forma=>$valor): ?>
<div class="card">
  <div class="linha">
    <div><?=htmlspecialchars($forma)?></div>
    <div class="valor">
      R$ <?=number_format($valor,2,',','.')?>
    </div>
  </div>

  <button class="btn" onclick="abrir('m<?=md5($forma)?>')">
    Ver despesas
  </button>
</div>

<div class="modal" id="m<?=md5($forma)?>">
  <div class="modal-content">
    <h3><?=htmlspecialchars($forma)?></h3>

    <?php if(empty($lista[$forma])): ?>
      <div style="text-align:center;color:#6c757d">
        Nenhuma despesa encontrada
      </div>
    <?php endif; ?>

    <?php foreach($lista[$forma] as $l): ?>
      <div class="item">
        <div>
          <?=htmlspecialchars($l['descricao'])?><br>
          <small>
            <?= $l['data'] ? date('d/m/Y',strtotime($l['data'])) : '' ?>
          </small>
        </div>
        <b>R$ <?=number_format($l['valor'],2,',','.')?></b>
      </div>
    <?php endforeach; ?>

    <button class="btn" onclick="fechar('m<?=md5($forma)?>')">
      Fechar
    </button>
  </div>
</div>
<?php endforeach; ?>

</div>
</body>
</html>