<?php
/**
 * Lägger till en post
 * 
 * @param $_POST['post_txt']  Postade texten
 * @return {"success": true/false} beroende på om det gick att lägga till en post
 */
session_start();

include('../../model/DbEgyTalk.php');
$db = new DbEgyTalk();

$success = false;

// Egen kod!
// $_SESSION['uid'] skall kontrolleras
if (!empty($_SESSION['uid']) && $_SERVER['HTTP_CSRF_TOKEN'] === $_SESSION['CSRF_Token']) {
    if (isset($_POST['title'], $_POST['posttxt'])) {
        $success = $db->addPost($_SESSION['uid'], $_POST['title'], $_POST['posttxt']);
    }
}

$result['success'] =  $success;

header('Content-Type: application/json');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
