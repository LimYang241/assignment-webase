<?php
include '../base.php';

setcookie('lang', $_SESSION['lang'], time() + (86400 * 30), "/");
setcookie('remember_token', $_SESSION['remember_token'] ?? '', time() + (86400 * 30), "/");

if(isset($_user->user_id)){
    $stm = $_db->prepare('
        UPDATE user
        SET remember_token = NULL
        WHERE user_id = ? ');
    $stm->execute([$_user->user_id]);
}
temp('info', 'You have been logged out successfully.');
logout();
redirect('/');