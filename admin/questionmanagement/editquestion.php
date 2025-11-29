<?php
include '../../includes/DatabaseConnection.php';
include '../../includes/DatabaseFunctions.php';
try{
    if(isset($_POST['questiontext'])){
        updateQuestion($pdo, $_POST['id'], $_POST['questiontext']);
        header('Location: question.php');
    }else{
        //$sql = 'SELECT id, questiontext FROM question WHERE id = :id';
        //$stmt = $pdo->prepare($sql);
        //$stmt->bindValue(':id', $_GET['id'], PDO::PARAM_INT);
        //$stmt->execute();
        $question = getQuestion($pdo, $_GET['id']);

        $title = 'Edit Question';
        ob_start();
        include '../../template/editquestion.html.php';
        $output = ob_get_clean();
    }
}catch (PDOException $e){
    $title ='An error has occurred';
    $output = 'Database error: ' . $e->getMessage().' in ' . $e->getFile() . ':' . $e->getLine();
}

include '../../template/admin_layout.html.php';
?>