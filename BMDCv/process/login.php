<?php
require_once '../system/config.php';

$_POST = array_map('strip_tags', $_POST);
$_POST = array_map('trim', $_POST);
extract($_POST);
 
if (isset($login)) {

    if (!$userEmail || !$userPassword) {
        echo json_encode([
            'message' => ('Please do not leave blank'),
            'status' => ('warning')
        ]);
    } else {

        $userPasswordEncrypted = sha1(md5($userPassword));
        $Sql = 'SELECT * FROM website_admin WHERE ad_email="' . $userEmail . '" AND ad_password="' . $userPasswordEncrypted . '"';
        $check = $db->prepare($Sql);
        $check->execute();
        $checkLogin = $check->fetch(PDO::FETCH_ASSOC);
        if ($check->rowCount() > 0) {

            $_SESSION['login'] = true;
            $_SESSION['loginSession'] = $cookiehash = md5(sha1($checkLogin['ad_id'] . time()));

            if (isset($rememberMe)) {
                setcookie('rememberMe', $cookiehash, time() + (86400), "/");
            }

            $sessionAdd = $db->prepare('UPDATE website_admin SET ad_session=? WHERE ad_id=?');
            $sessionAdd->execute(array($cookiehash, $checkLogin['ad_id']));

            echo json_encode([
                'location' => ($adminUrl),
                'message' => ('Login success'),
                'status' => ('success')
            ]);
        } else {
            echo json_encode([
                'message' => ('Password or e-mail is incorrect'),
                'status' => ('danger')
            ]);
        }
    }
}
