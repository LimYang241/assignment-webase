<?php
include '../base.php';
auth();

if(is_post()){
    $password = req('password');
    $new_password = req('new_password');
    $confirm = req('confirm');

    if($new_password == ''){
        $err['new_password'] = $text['err_required'] ;
    } elseif(!isValidPassword($new_password)){
        $err['new_password'] = $text['err_strong'];
    }
    if($confirm != $new_password){
        $err['confirm'] = $text['err_match'];
    }
    if(!$_err){
        $stm = $db->prepare('
            UPDATE users
            SET password = ?
            WHERE user_id = ? ');
        $stm->execute([password_hash($new_password, PASSWORD_BCRYPT), $_user->user_id]);

        temp('success', $text['msg_success']);
        redirect('/');
        exit();
    }
}
$_title = $text['pass_title'];
include '../head.php';
?>
<form method="post" class="form">
    <label><?= $text['current_pass'] ?></label>
    <?= html_password('password', 'maxlength="20"') ?>
    <?= err('password') ?>

    <label><?= $text['new_pass'] ?></label>
    <div style="display: flex; gap: 10px;">
        <?= html_password('new_password', 'id="new_password" maxlength="20"') ?>
        <button type="button" onclick="generatePass()"><?= $text['btn_generate'] ?></button>
    </div>
    <?= err('new_password') ?>

    <label><?= $text['confirm_pass'] ?></label>
    <?= html_password('confirm', 'id="confirm_pass" maxlength="20"') ?>
    <?= err('confirm') ?>

    <section>
        <button type="Submit"><?= $text['btn_submit'] ?></button>
        <button type="reset"><?= $text['btn_reset'] ?></button>
    </section>
</form>