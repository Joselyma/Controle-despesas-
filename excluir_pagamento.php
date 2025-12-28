<?php
$pagamentos = file_exists("pagamentos.json")
    ? json_decode(file_get_contents("pagamentos.json"), true)
    : [];

if (!is_array($pagamentos)) $pagamentos = [];

if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    if (isset($pagamentos[$id])) {
        unset($pagamentos[$id]);
        $pagamentos = array_values($pagamentos);

        file_put_contents(
            "pagamentos.json",
            json_encode($pagamentos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}

header("Location: index.php");
exit;