<?php
include("../db.php");
require("../vendor/phpqrcode/qrlib.php");

$id = $_GET['id'];
$url = "http://localhost/php-qr-funcionarios/funcionario.php?id=$id";

QRcode::png($url);
?>