<?php
include '../base.php';

if(is_post()){
    $email = req('email');
    $password = req('password');
    $confirm = req('confirm');
    $name = req('name');
    $gender = req('gender');
    $birthdate = req('birthdate');
    $f = get_file('photo');

$gender = '';

if(!$email) $_err['email'] = $text['err_req'];
    else if (!is_email($email)) $_err['email'] = $text['err_email'];
    else if (!is_unique($email, 'users', 'email')) $_err['email'] = 'Duplicated';

// Validate: password (Using your Strong Password function)
    if (!$password) $_err['password'] = $text['err_req'];
    else if (!isValidPassword($password)) $_err['password'] = $text['err_strong'];
    
    // Validate: confirm
    if ($confirm != $password) $_err['confirm'] = $text['err_match'];

    // Validate: name, photo, gender (Simplified for brevity)
    if (!$name) $_err['name'] = $text['err_req'];
    if (!$f) $_err['photo'] = $text['err_req'];
    if (!$gender) $_err['gender'] = $text['err_req'];

    if (!$_err) {
        $photo = save_photo($f, '../photos');
        
        // Generate Member ID (Your existing logic)
        $lastId = $_db->query('SELECT user_id FROM users ORDER BY user_id DESC LIMIT 1')->fetchColumn();
        $id = $lastId ? 'M' . str_pad((int)substr($lastId, 1) + 1, 4, '0', STR_PAD_LEFT) : 'M0001';

        $stm = $_db->prepare('INSERT INTO users (user_id, email, password, name, gender, brithdate, photo, role, verified) VALUES (?, ?, ?, ?, ?, ?, ?, "Member", 0)');
        $stm->execute([$id, $email, $password, $name, $gender, $birthdate, $photo]);

        // Verification Token
        $token = sha1(uniqid() . rand());
        $expire = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $_db->prepare('INSERT INTO verification_tokens (user_id, token, expire) VALUES (?, ?, ?)')->execute([$id, $token, $expire]);

        // Send Multi-language Email
        $verification_link = base("/verify_email.php?token=$token");
        $mail = get_mail();
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = $text['mail_sub'];
        $mail->Body = "
            <p>".sprintf($text['mail_hi'], $name)."</p>
            <p>{$text['mail_body']}</p>
            <p><a href='$verification_link'>$verification_link</a></p>
            <p>{$text['mail_expire']}</p>
        ";
        $mail->send();

        temp('info', $text['reg_success']);
        redirect('login.php');
    }
}

$_title = $text['reg_title'];
include '../head.php';
?>

<form method="post" class="form" enctype="multipart/form-data">
    <label><?= $text['email'] ?></label>
    <?= html_text('email', 'maxlength="100"') ?>
    <?= err('email') ?>

    <label><?= $text['password'] ?></label>
    <div style="display: flex; gap: 5px; align-items: center;">
        <?= html_password('password', 'id="p1" maxlength="100"') ?>
        <button type="button" onclick="genPass()"><?= $text['btn_gen'] ?></button>
    </div>
    <?= err('password') ?>

    <label><?= $text['confirm'] ?></label>
    <?= html_password('confirm', 'id="p2" maxlength="100"') ?>
    <?= err('confirm') ?>

    <label><?= $text['name'] ?></label>
    <?= html_text('name', 'maxlength="100"') ?>
    <?= err('name') ?>

    <label><?= $text['birthdate'] ?></label>
    <?= html_date('birthdate') ?>
    <?= err('birthdate') ?>

    <label><?= $text['gender'] ?></label>
    <div class="gender-options">
        <label><input type="radio" name="gender" value="M" <?= $gender === 'M' ? 'checked' : '' ?>> <?= $text['male'] ?></label>
        <label><input type="radio" name="gender" value="F" <?= $gender === 'F' ? 'checked' : '' ?>> <?= $text['female'] ?></label>
    </div>
    <?= err('gender') ?>

    <label><?= $text['photo'] ?></label>
    <label class="upload" tabindex="0">
        <?= html_file('photo', 'image/*', 'hidden') ?>
        <img src="/images/photo.jpg" alt="Default Photo">
    </label>
    <?= err('photo') ?>

    <section>
        <button><?= $text['btn_submit'] ?></button><br><br>
        <p><a href="/user/login.php"><?= $text['login_link'] ?></a></p>
    </section>
</form>

<?php 
include '../foot.php'; 
?>