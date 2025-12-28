<?php
$tipo = $_GET['tipo'];
$nome = $_GET['nome'];

$file = $tipo == 'categoria' ? "categorias.json" : "pagamentos.json";
$lista = json_decode(file_get_contents($file), true);

$lista = array_values(array_filter($lista, fn($i)=>$i!=$nome));

file_put_contents($file, json_encode($lista, JSON_PRETTY_PRINT));
header("Location: index.php");