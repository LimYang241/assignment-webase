<?php
include'../base.php';

global $_user;
if (!$_user || !isset($_user->user_id)){
    throw new Exception("User not logged in or missing user_id.");
}
$user_id = $_user->user_id;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve POST data
    $pref_type = $_POST['pref_type'] ?? '';
    $pref_price = $_POST['pref_price'] ?? '';

    // Prepare and execute the query to update user preferences
    $stmt = $_db->prepare("UPDATE users SET pref_type = ?, pref_price = ? WHERE user_id = ?");
    $stmt->execute([$pref_type, $pref_price, $user_id]);

    echo "Preferences saved.";
}

// Retrieve user preferences
$stmt = $_db->prepare("SELECT pref_type, pref_price FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$pref = $stmt->fetch(PDO::FETCH_ASSOC);

$type = $pref['pref_type'] ?? '';
$price = $pref['pref_price'] ?? '';

// Include header and template
$_title = 'Product | Preferences'; 
include '../head.php'; 
?>
<h2>Set Your Product Preferences</h2>

<form method="post">
    <label>Preferred Type:</label>
    <select name="pref_type">
        <option value="electronics" <?= $type === 'electronics' ? 'selected' : '' ?>>Electronics</option>
        <option value="clothing" <?= $type === 'clothing' ? 'selected' : '' ?>>Clothing</option>
        <option value="books" <?= $type === 'books' ? 'selected' : '' ?>>Books</option>
    </select>
    <button type ="submit">Save Type</button>
</form>