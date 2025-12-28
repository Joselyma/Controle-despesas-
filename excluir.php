<?php
$categorias = file_exists("categorias.json")
    ? json_decode(file_get_contents("categorias.json"), true)
    : [];

if (!is_array($categorias)) $categorias = [];

if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    if (isset($categorias[$id])) {
        unset($categorias[$id]);
        $categorias = array_values($categorias);

        file_put_contents(
            "categorias.json",
            json_encode($categorias, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}

header("Location: index.php");
exit;