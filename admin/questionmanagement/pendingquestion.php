<?php
include '../../includes/DatabaseConnection.php';
include '../../includes/DatabaseFunctions.php';
include '../login/Check.php';

try{
    $stitle = 'Pending Questions';
    $pendingQuestions = pendingQuestions($pdo);
    ob_start();
    include 'template/pendingquestion.html.php';
    $output = ob_get_clean();

}catch (PDOException $e){
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . ':' . $e->getLine();
}
include '../../template/admin_layout.html.php';
?>