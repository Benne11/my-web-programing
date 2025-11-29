<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
try{
    // get all contacts from the database
    $messages = getAllContacts($pdo);
    $title = "Contact administrator";

    ob_start();
    include 'template/contact.html.php';
    $output = ob_get_clean();

}catch (PDOException $e){
    $title = "An error has occurred";
    $output = "Database error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine();
}
include '../template/layout.html.php';
?>