<?php
include '../base.php';
$user = $session['users'] ?? null;

auth();
if(is_get()){
    $stm = $_db->prepare("SELECT id, name, email, role, created_at FROM users WHERE id = ?");
    $stm->execute([$_user->$user['id']]);
    $user = $stm->fetch();

    if(!$user){
        echo $text['user_not_found'];
        exit;
    }
    extract((array)$user);
    $_SESSION['photo'] = $user->photo;
    
}
if(is_post()){
    $email = req('email');
    $name = req('name');
    $photo = $_SESSION['photo'];
    $f = get_file('photo');

    if($email == ''){
        $_err['email'] = 'Required';
    } else if(strlen($email) > 100){
        $_err['email'] = 'Maximum 100 characters';
    } else if(!is_email($email)){
        $_err['email'] = 'Invalid email';
    } else {
        $stm = $_db->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id != ?");
        $stm->execute([$email, $_user->user['id']]);
        if($stm->fetchColumn() > 0){
            $_err['email'] = 'Duplicated';
        }
    }
    if($name == ''){
        $_err['name'] = 'Required';
    } else if(strlen($name) > 100){
        $_err['name'] = 'Maximum 100 characters';
    }
    if($f['size'] > 0){
        if(!in_array($f['type'], ['image/jpeg', 'image/png', 'image/gif'])){
            $_err['photo'] = 'Must be umage file (jpg, png, gif)';
        } else if($f['size'] > 2 * 1024 * 1024){
            $_err['photo'] = 'Maximum 2MB';
        }
    }
    if (!$_err) {
        if ($f) {
            if ($photo && file_exists("../photos/$photo")) {
                unlink("../photos/$photo");
            }
            $photo = save_photo($f, '../photos');
        }
        $stm = $_db->prepare("UPDATE users SET email = ?, name = ?, photo = ? WHERE id = ?");
        $stm->execute([$email, $name, $photo, $_user->user_id]);

        $_user->email = $email;
        $_user->name = $name;
        $_user->photo = $photo;

        temp('info', 'Profile updated');
        redirect('/');
    }
}

$_title = $text['profile_title'];
include '../head.php';
?>
<form method="post" class="form" enctype="multipart/form-data">
    <label><?= $text['email'] ?></label>
    <?= html_text('email', 'maxlength="100" value="' . htmlspecialchars($email ?? '') . '"') ?>
    <?= err('email') ?>

    <label><?= $text['name'] ?></label>
    <?= html_text('name', 'maxlength="100" value="' . htmlspecialchars($name ?? '') . '"') ?>
    <?= err('name') ?>

    <label><?= $text['photo'] ?></label>
    <?php if ($photo) : ?>
        <div>
            <img src="/photos/<?= htmlspecialchars($photo) ?>" alt="Profile Photo" style="max-width: 150px; max-height: 150px;">
        </div>
    <?php endif; ?>
    <?= html_file('photo', '') ?>
    <?= err('photo') ?>

    <section>
        <button type="Submit"><?= $text['btn_submit'] ?></button>
    </section>