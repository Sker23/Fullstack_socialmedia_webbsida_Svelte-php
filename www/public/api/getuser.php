<?php

/**
 * Hämtar användarlistan om användaren är inloggad
 * 
 * @return array $result Innehåller användarlistan om användaren är inloggad, annars tom array
 */
session_start();
$result = null;

include('../../model/DbEgyTalk.php');
$db = new DbEgyTalk();

// Egen kod!
// $_SESSION['uid'] skall kontrolleras
if (!empty($_SESSION['uid']) && $_SERVER['HTTP_CSRF_TOKEN'] === $_SESSION['CSRF_Token']) {
    if (isset($_POST['uid'])) {
        $response = $db->getUserFromUid($_POST['uid']);
    }
}

if (!empty($response)) {
    $result = $response;
}

header('Content-Type: application/json');
echo json_encode($result, JSON_UNESCAPED_UNICODE);
