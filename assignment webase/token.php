<?php
include '../base.php';

// ----------------------------------------------------------------------------

// Validate token
$id = get('id'); // Use 'id' as the query parameter name
if (!$id) {
    temp('error', 'Invalid or missing token.');
    redirect('/user/reset_password.php'); // Redirect to reset password request page
}

// Fetch token and user information
$stm = $_db->prepare('
    SELECT t.*, u.name, u.user_id 
    FROM token t 
    JOIN users u ON u.user_id = t.user_id 
    WHERE t.id = ? AND t.expire > NOW()
');
$stm->execute([$id]);
$t = $stm->fetch();

if (!$t) {
    temp('error', 'The token is invalid or has expired. Please request a new password reset.');
    redirect('/user/reset_password.php');
}

if (is_post()) {
    $password = req('password');
    $confirm = req('confirm');

    // Validate: password
    if ($password == '') {
        $_err['password'] = 'Required';
    } else if (strlen($password) < 6 || strlen($password) > 20) {
        $_err['password'] = 'Between 6-20 characters';
    }

    // Validate: confirm
    if ($confirm == '') {
        $_err['confirm'] = 'Required';
    } else if ($confirm != $password) {
        $_err['confirm'] = 'Passwords do not match';
    }

    // Update password
    if (!$_err) {
        // Store the password as plain text (not recommended)
        $plain_password = $password;

        // Update the user's password and delete the token
        $stm = $_db->prepare('
            UPDATE users SET password = ? WHERE user_id = ?;
            DELETE FROM token WHERE id = ?;
        ');
        $stm->execute([$plain_password, $t->user_id, $id]);

        temp('info', 'Password updated successfully. Please login.');
        redirect('/user/login.php');
    }
}

// ----------------------------------------------------------------------------

$_title = 'Reset Password';
include '../head.php';
?>

<div class="container">
    <form method="post" class="form">
        <label for="password">Password</label>
        <?= html_password('password', 'maxlength="20" placeholder="Enter new password" required') ?>
        <?= err('password') ?>

        <label for="confirm">Confirm</label>
        <?= html_password('confirm', 'maxlength="20" placeholder="Confirm new password" required') ?>
        <?= err('confirm') ?>

        <section>
            <button type="submit">Submit</button>
            <button type="reset">Reset</button>
        </section>
    </form>
</div>

<?php
include '../foot.php';
?>