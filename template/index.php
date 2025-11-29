<?php
$title = 'Internet Questions Database';
ob_start();
include 'home.html.php';
$output = ob_get_clean();
include 'layout.html.php';
?>
