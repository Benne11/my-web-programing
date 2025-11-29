<?php
include '../../includes/DatabaseConnection.php';
include '../../includes/DatabaseFunctions.php';
include '../login/Check.php';

try{
    //get all contact messages from the database
    $messages = getAllContacts($pdo);

    //get unread messages count
    $unreadCount = getUnreadContactCount($pdo);

    $title = "Manage Contact Messages";

    ob_start();
    include 'template/messages.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = "An error has occurred";
    $output = "Database error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine();
}
include '../../template/admin_layout.html.php';
?>