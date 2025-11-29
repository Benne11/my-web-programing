<?php
if(isset($_POST['questiontext'])){
    try{
        include '../includes/DatabaseConnection.php';
        include '../includes/DatabaseFunctions.php';
        // add question with status = 'pending'(WATTING FOR ADMIN APPROVAL)
        insertQuestion($pdo, $_POST['questiontext'], date('Y-m-d'), $_POST['images'] ?? NULL, $_POST['author'], $_POST['category']);
        header('Location: question.php');
        
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . ':' . $e->getLine();
    }
}else{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';
    $title = 'Add a Question';
    
    $authors = allAuthors($pdo);
    
    $categories = allCategories($pdo);
    
    // Danh sách ảnh có sẵn trong thư mục images/
    $imageDir = '../images/';
    $images = [];
    if (is_dir($imageDir)) {
        $files = scandir($imageDir);
        foreach($files as $file) {
            if ($file != '.' && $file != '..' && in_array(pathinfo($file, PATHINFO_EXTENSION), ['jpg','jpeg','png','gif'])) {
                $images[] = $file;
            }
        }
    }
    
    ob_start();
    include 'template/addquestion.html.php';
    $output = ob_get_clean();
}
include '../template/layout.html.php';
?>