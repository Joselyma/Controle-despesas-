<?php
$id=$_GET['id'];
$dados=json_decode(file_get_contents("despesas.json"),true);
$d=$dados[$id];
?>
<form action="salvar.php" method="post" class="card">
<input type="hidden" name="editar" value="<?= $id ?>">
<input name="descricao" value="<?= $d['descricao'] ?>">
<input name="valor" value="<?= $d['valor'] ?>">
<button>Atualizar</button>
</form>