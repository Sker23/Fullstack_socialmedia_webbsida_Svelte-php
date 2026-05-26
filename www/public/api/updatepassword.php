<?php
/**
 * Ändrar lösenordet för den inloggade användaren
 * 
 * @param string $_POST['pwd']    Det nya lösenordet
 * @param string $_POST['oldpwd'] Det gamla lösenordet
 * @return array {"success": true/false}
 */
session_start();

include('../../model/DbEgyTalk.php');
$db = new DbEgyTalk();


$success = false;

// Egen kod!
// $_SESSION['uid'] skall kontrolleras

if (!empty($_SESSION['uid']) && $_SERVER['HTTP_CSRF_TOKEN'] === $_SESSION['CSRF_Token']) {
    if (isset($_POST['opwd'], $_POST['npwd'])) {
        $success = $db->setPassword($_SESSION['uid'], $_POST['opwd'], $_POST['npwd']);
    }
}

$result['success'] = $success;

header('Content-Type: application/json');
echo json_encode($result, JSON_UNESCAPED_UNICODE); 