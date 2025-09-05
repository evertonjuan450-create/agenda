<?php
if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];

    if (file_exists("eventos.txt")) {
        $eventos = file("eventos.txt", FILE_IGNORE_NEW_LINES);

        if (isset($eventos[$id])) {
            unset($eventos[$id]);

            // Reindexa os índices para evitar buracos no array (opcional, mas boa prática)
            $eventos = array_values($eventos);

            file_put_contents("eventos.txt", implode(PHP_EOL, $eventos) . PHP_EOL);
        }
    }
}

header("Location: index.php");
exit();
?>

