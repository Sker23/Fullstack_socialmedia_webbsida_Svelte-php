<?php
session_start();

include('../../model/DbEgyTalk.php');
$db = new DbEgyTalk();

$result = [];

// Egen kod!
// $_SESSION['uid'] skall kontrolleras
if (!empty($_SESSION['uid']) && $_SERVER['HTTP_CSRF_TOKEN'] === $_SESSION['CSRF_Token']) {
    $response = $db->getPendingFriends($_SESSION['uid']);
}

if (!empty($response)) {
    $result = $response;
}

header('Content-Type: application/json');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
