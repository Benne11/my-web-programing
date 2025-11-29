<?php
include '../../includes/DatabaseConnection.php';
include '../../includes/DatabaseFunctions.php';
include '../login/Check.php';


if (isset($_POST['id'])) {
    try {
        
        deleteContactById($pdo, $_POST['id']);
        
        header('Location: messages.php?deleted=1');
        exit();
        
    } catch (PDOException $e) {
        $title = "An error has occurred";
        $output = "Database error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        include '../../template/admin_layout.html.php';  
    }
} else {
    header('Location: messages.php');
    exit();
}
?>