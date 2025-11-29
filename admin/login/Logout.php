<?php
session_start();
session_destroy();
header("Location: /coursework_1/template/index.php");
?>