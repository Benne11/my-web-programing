<?php
try {
    include '../../includes/DatabaseConnection.php';
    include '../../includes/DatabaseFunctions.php';
    
    if (isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        
        // Kiểm tra xem category có questions không
        $questionCount = countQuestionsByCategory($pdo, $id);
        
        if ($questionCount > 0) {
            // Không cho xóa nếu còn questions
            header('Location: /coursework_1/admin/categoryManagement/categories.php?error=has_questions');
            exit();
        } else {
            // Xóa category
            deleteCategoryById($pdo, $id);
            header('Location: /coursework_1/admin/categoryManagement/categories.php?deleted=success');
            exit();
        }
    } else {
        header('Location: /coursework_1/admin/categoryManagement/categories.php');
        exit();
    }
    
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . 
              ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . 
              ':' . $e->getLine();
    include '../../template/admin_layout.html.php';
}
?>