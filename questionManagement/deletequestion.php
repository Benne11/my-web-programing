<?php
try{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';
    //$sql = 'DELETE FROM question WHERE id = :id';
    //$stmt = $pdo->prepare($sql);
   ///$stmt->bindValue(':id', $_POST['id'], PDO::PARAM_INT);
    //$stmt->execute();
    deleteQuestion($pdo, $_POST['id']);
    header('Location: question.php?deleted=success');
}catch (PDOException $e){
    $title ='An error has occurred';
    $output = 'Database error: ' . $e->getMessage().' in ' . $e->getFile() . ':' . $e->getLine();
}
include '../template/layout.html.php';
?>