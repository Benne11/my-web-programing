<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

if (isset($_POST['id'])) {
    try{
        deleteContactById($db, $_POST['id']);
        header('Location: contact.php?deleted=1');
        exit();
    } catch (PDOException $e) {
        $title = "An error has occurred";
        $output = "Database error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine();
        include '../templates/layout.html.php';
    }
}else {
    header('Location: contact.php');
    exit();
}
?>