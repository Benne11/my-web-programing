<?php
try{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';
    //delete: check for delete success message
    $deleteSuccess = isset($_GET['deleted']) && $_GET['deleted'] === 'success';
    //Added: Check for edited success message
    $editedSuccess = isset($_GET['edited']) && $_GET['edited'] === 'success';

    //add search functionality and pagination
    $search=isset($_GET['search']) ? trim($_GET['search']) : '';
    $categoryFilter= isset($_GET['category']) ? $_GET['category'] : '';

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $perPage = 5;
    if($search || $categoryFilter){
        $questions = searchQuestionsWithPagination($pdo, $search, $categoryFilter, $page, $perPage);
        $totalQuestions = countSearchQuestions($pdo, $search, $categoryFilter);
    }else{
        $questions = searchQuestionsWithPagination($pdo, '', '', $page, $perPage);
        $totalQuestions = totalQuestionsApproved($pdo);
    }
    $totalPages = ceil($totalQuestions / $perPage);

    // take only approved questions by admin
    //$questions = allQuestions($pdo);
    $title = 'List of Questions';
    //$totalQuestions = totalQuestionsApproved($pdo);

    ob_start();
    include 'template/question.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . ':' . $e->getLine();
}

include '../template/layout.html.php';
?>
