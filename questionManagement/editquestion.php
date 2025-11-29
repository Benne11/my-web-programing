<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
try{
    if(isset($_POST['questiontext'])){
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $questiontext = isset($_POST['questiontext']) ? trim($_POST['questiontext']) : '';
        
        if ($id <= 0) {
            throw new Exception("Invalid question ID");
        }
        
        if (empty($questiontext)) {
            throw new Exception("Question text cannot be empty");
        }
        
        if (strlen($questiontext) > 1000) {
            throw new Exception("Question text is too long (max 1000 characters)");
        }
        $existingQuestion = getQuestion($pdo, $id);
        
        if (!$existingQuestion) {
            throw new Exception("Question not found");
        }
        updateQuestion($pdo, $id, $questiontext);
        header('Location: question.php?edited=success');
        exit();
    }else{
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            throw new Exception("Question ID is required");
        }
        
        $id = (int)$_GET['id'];
        
        if ($id <= 0) {
            throw new Exception("Invalid question ID");
        }
        
        $question = getQuestion($pdo, $id);
        
        if (!$question) {
            throw new Exception("Question not found");
        }
        
        $title = 'Edit Question';
        ob_start();
        include 'template/editquestion.html.php';
        $output = ob_get_clean();
    }
}catch (PDOException $e){
    $title ='An error has occurred';
    $output = 'Database error: ' . $e->getMessage().' in ' . $e->getFile() . ':' . $e->getLine();
}

include '../template/layout.html.php';
?>
