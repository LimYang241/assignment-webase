<?php
include '../head.php';
if(is_post()){
    $email = req('email');

    if($email == ''){
        $_err[$text['email']] = $text['required'];
    }else if(!is_email($email)){
        $_err[$text['email']] = $text['invalid_email'];
    }else if(!is_exists($email, 'users', 'email')){
        $_err[$text['email']] = $text['email_not_registered'];
    }

    $stm = $_db->prepare("SELECT * FROM users WHERE email = ?");
    $stm->execute(($email));
    $user = $stm->fetch();

    $id = sha1(uniqid().rand());

    $stm = $_db->prepare("DELETE FROM token WHERE user_id = ?");
    $stm->execute(array($user['id']));

    $stm = $_db->prepare("INSERT INTO token (id, expire, user_id) VALUES (?, ADDTIME(NOW(), INTERVAL 1 HOUR), ?)");
    $stm->execute(array($id, $user['id']));

    $url = base("/token.php?id=$id");

    $m = get_mail();
        $m->addAddress($email, $u->name); // Use -> to access object properties
    if ($u->photo) { // Use -> to access object properties
        $m->addEmbeddedImage("../photos/{$u->photo}", 'photo');
        $photo_html = "<img src='cid:photo' style='width: 100px; height: 100px; border-radius: 50%; border: 2px solid #ddd'>";
    } else {
        $photo_html = "";
    }
$m->isHTML(true);
        $m->Subject = $text['mail_reset_sub'];
        $m->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                $photo_html
                <h2 style='color: #333;'>{$text['mail_reset_sub']}</h2>
                <p>" . sprintf($text['mail_reset_hi'], $user['name']) . "</p>
                <p>{$text['mail_reset_b1']}</p>
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='$url' 
                       style='background-color: #007bff; 
                              color: white; 
                              padding: 12px 24px; 
                              text-decoration: none; 
                              border-radius: 4px;
                              display: inline-block;'>
                        {$text['mail_reset_btn']}
                    </a>
                </p>
                <p>{$text['mail_reset_b2']}</p>
                <p>{$text['mail_reset_ft']}</p>
            </div>
        ";
        
        if ($m->send()) {
            temp('info', $text['info_sent']);
            redirect('/user/login.php');
        } else {
            $_err['email'] = $text['err_send'];
        }
}

$_title = $text['reset_title'];
include '../head.php';
?>

<h2><?= $text['reset_title'] ?></h2>
<p class="description"><?= $text['reset_desc'] ?></p>

<form method="post" class="form">
    
    <label for="email"><?= $text['email'] ?></label>
    <?= html_text('email', 'maxlength="100" placeholder="' . $text['email_place'] . '"') ?>
    <?= err('email') ?>

    <section>
        <button type="submit"><?= $text['btn_send_link'] ?></button>
        <a href="/user/login.php" class="back-link"><?= $text['back_to_login'] ?></a>
    </section>
</form>

<p class="note"><?= $text['spam_note'] ?></p>

<?php
include '../foot.php';
?>