<?php
require "../login/Check.php";
try{
    include '../../includes/DatabaseConnection.php';
    include '../../includes/DatabaseFunctions.php';

    // Lấy đủ các trường mà template cần: id, questiontext, questiondate, image, name, email
    $sql = 'SELECT
                question.id AS id,
                question.questiontext,
                question.questiondate,
                author.name AS name,
                author.email AS email,
                category.categoryName AS categoryName,
                images.img AS image
                
            FROM question
            INNER JOIN author ON question.authorid = author.id
            INNER JOIN category ON question.categoryid = category.id
            INNER JOIN images ON question.imageid = images.id
            ORDER BY question.questiondate DESC';
    
    $questions = allQuestions($pdo);
    $title = 'List of Questions';
    $totalQuestions = totalQuestions($pdo);

    ob_start();
    include 'template/question.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . ':' . $e->getLine();
}

include '../../template/admin_layout.html.php';
?>
