<?php
/**
 * Hämtar alla inlägg om användaren är inloggad
 * 
 * @return array $result Innehåller alla inlägg om användaren är inloggad, annars tom array
 */
session_start();

include('../../model/DbEgyTalk.php');
$db = new DbEgyTalk();

$result= [];

// Egen kod!
// $_SESSION['uid'] skall kontrolleras
if (!empty($_SESSION['uid']) && $_SERVER['HTTP_CSRF_TOKEN'] === $_SESSION['CSRF_Token']) {
    $response = $db->getAllPosts();
}

$result = $response;


header('Content-Type: application/json');
echo json_encode($result, JSON_UNESCAPED_UNICODE);