<?php
session_start();

//select languages
if (isset($_GET['lang'])) {
    $lang = $_GET['lang'];
    $_SESSION['lang'] = $lang;
} 

$current_lang = $_SESSION['lang'] ?? substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2) ?? 'english';

$lang_file = __DIR__ . "/languages/{$current_lang}.php";
if (!file_exists($lang_file)) {
    $lang_file = __DIR__ . "/languages/english.php";
}

$text = include($lang_file);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $_title ?? 'My Tester' ?></title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="header-left">
    <header>
        <h1>Welcome to My Tester</h1>
</div>
    <label for="lang-select"><?php echo $text['change_lang'] ?? 'Language:'; ?></label>
    <select id="lang-select" onchange="changeLanguage(this.value)">
        <option value="en" <?php echo ($current_lang == 'en') ? 'selected' : ''; ?>>English</option>
        <option value="ms" <?php echo ($current_lang == 'ms') ? 'selected' : ''; ?>>Bahasa Melayu</option>
        <option value="zh" <?php echo ($current_lang == 'zh') ? 'selected' : ''; ?>>中文</option>
    </select>
<nav>

    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Services</a></li>
        <li><a href="#">Contact</a></li>
    </ul>
</nav>
</body>
</html>