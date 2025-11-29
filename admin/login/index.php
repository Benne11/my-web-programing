<?php require "Check.php";?>
<?php
$title = 'Internet Questions Database';
ob_start();
include '../../template/home.html.php';
$output = ob_get_clean();
include '../../template/admin_layout.html.php';
?>