<?php

/**
 * Hämtar inlägg (och kommentarer) för en specifik användare om användaren är inloggad
 * 
 * @return array $result Innehåller inlägg för den specifika användaren om användaren är inloggad och användar-ID är giltigt, annars tom array
 */
session_start();

include('../../model/DbEgyTalk.php');
$db = new DbEgyTalk();

$result = [];

// Egen kod!
// $_SESSION['uid'] skall kontrolleras
if (!empty($_SESSION['uid']) && $_SERVER['HTTP_CSRF_TOKEN'] === $_SESSION['CSRF_Token']) {
    if (isset($_POST['uid'])) {
        $response = $db->getPosts($_POST['uid']);
        $result = $response;
    }
}

header('Content-Type: application/json');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
