<?php
include '../../includes/DatabaseConnection.php';
include '../../includes/DatabaseFunctions.php';
include '../login/Check.php';

if (isset($_GET['id'])){
    try{
        $message = getContactById($pdo, $_GET['id']);
        if (!$message) {
            header('Location: messages.php');
            exit();
        }
        //mark as read
        if ($message['status'] === 'unread'){
            markContactAsRead($pdo, $_GET['id']);
        }
        $title = "View Message";
        ob_start();
        include 'template/viewMessage.html.php';
        $output = ob_get_clean();

    }catch (PDOException $e){
        $title = "An error has occurred";
        $output = "Database error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine();
    }
}else{
    header('Location: messages.php');
    exit();
}
include '../../template/admin_layout.html.php';
?>