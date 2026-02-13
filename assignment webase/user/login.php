<?php
include '../base.php';

if (isset($_COOKIE['lang'])) {
    $_SESSION['lang'] = $_COOKIE['lang'];
} elseif (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('lang', $_GET['lang'], time() + (86400 * 30), "/"); // 30 days
}
if (isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $user = getUserByRememberToken($token);

    $stm = $_db->prepare("SELECT * FROM users WHERE remember_token = ? AND verifified = 1");
    $stm->execute([$token]);
    $user = $stm->fetch(PDO::FETCH_ASSOC);

    if($user->blocked){
temp('error', $text['err_blocked']);
        redirect(base('login.php'));
    } else {
        login($user);
        temp('info',$text['info_welcome_back']);
        redirect('/');
    }
    } else {
        // Invalid token, clear cookie
        setcookie('remember_token', '', time() - 3600, "/");
    }
//------------------------------

include '../head.php';
$_title = $text['login_title'];
$content = "<h2>{$text['login_header']}</h2><p>{$text['login_desc']}</p>";
?>

<?=  $content  ?>

<form method="post" class="form">
    <label for="email"><?= $text['email'] ?></label>
    <?= html_text('email', 'maxlength="100" value="' . htmlspecialchars($email ?? '') . '"') ?>
    <?= err('email') ?>

    <label for="password"><?= $text['password'] ?></label>
    <?= html_password('password', 'maxlength="100" autofocus') ?>
    <?= err('password') ?>

    <div class="remember-me">
        <label>
            <input type="checkbox" name="remember" value="1"> <?= $text['remember_me'] ?>
        </label>
    </div>

    <section>
        <button><?= $text['btn_login'] ?></button><br><br>
        
        <p>
            <?= $text['no_account'] ?> 
            <a href="/user/register.php" class="register-link"><?= $text['register_here'] ?></a>
        </p>
        
        <p>
            <?= $text['forgot_pass'] ?> 
            <a href="/user/reset_password.php" class="reset-link"><?= $text['reset_here'] ?></a>
        </p>
    </section>
</form>

<?php
include '../foot.php';
?>