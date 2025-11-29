<?php
try {
    include '../../includes/DatabaseConnection.php';
    include '../../includes/DatabaseFunctions.php';
    
    // Kiểm tra message từ add/edit/delete
    $addSuccess = isset($_GET['added']) && $_GET['added'] === 'success';
    $editSuccess = isset($_GET['edited']) && $_GET['edited'] === 'success';
    $deleteSuccess = isset($_GET['deleted']) && $_GET['deleted'] === 'success';
    $deleteError = isset($_GET['error']) && $_GET['error'] === 'has_questions';
    
    // Lấy danh sách categories
    $categories = allCategories($pdo);
    
    $title = 'Manage Categories';
    
    ob_start();
    include 'template/categories.html.php';
    $output = ob_get_clean();
    
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . 
              ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . 
              ':' . $e->getLine();
}

include '../../template/admin_layout.html.php';