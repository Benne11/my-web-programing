<?php
include '../../includes/DatabaseConnection.php';
include '../../includes/DatabaseFunctions.php';
include '../login/Check.php';

if(isset($_POST['id'])){
    $id= $_POST['id'];
    try{
        //approve question
        approveQuestion($pdo, $id);

        //redirect to pending question list
        header('Location: pendingquestion.php');
        exit();
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . ':' . $e->getLine();
        include '../../template/admin_layout.html.php';
    }
}else{
    header('Location: pendingquestion.php');
    exit();
}
?>