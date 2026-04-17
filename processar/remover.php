<?php
require_once '../config.php';
verificarLogin();

$apg = isset($_GET["apg"]) ? intval($_GET["apg"]) : -1;
$fl = "../seguro/boleto1.json";

if ($apg >= 0 && file_exists($fl)) {
    $h = fopen($fl, "r");
    $arr = json_decode(fread($h, filesize($fl)));
    fclose($h);
    if (is_array($arr) && isset($arr[$apg])) {
        array_splice($arr, $apg, 1);
        $fhs = fopen($fl, 'w');
        fwrite($fhs, json_encode($arr));
        fclose($fhs);
    }
}

header("Location: ../index.php");
exit();
