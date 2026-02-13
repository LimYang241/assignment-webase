<?php

date_default_timezone_set('Asia/Kuala_lumpur');
echo "The current date and time is: " . date("Y-m-d H:i:s");


// general page functions
function is_get() {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}
function is_post() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}
function get($key, $default = null) {
    return $_GET[$key] ?? $default;
}
function post($key, $default = null) {
    return $_POST[$key] ?? $default;
}
function req($key, $default = null) {
    $value = $_REQUEST[$key] ?? $default;
    return is_array($value) ? array_map('trim', $value) : ($value !== null ? trim($value) : $default);
}
function redirect($url = null) {
    $url ??= $_SERVER['REQUEST_URI'];
    header("Location: $url");
    exit();
}

function temp($key, $value = null) {
    $temp = $_SESSION['_temp'] ?? [];
    if ($value === null) {
        $val = $temp[$key] ?? null;
        unset($temp[$key]);
        $_SESSION['_temp'] = $temp;
        return $val;
    } else {
        $temp[$key] = $value;
        $_SESSION['_temp'] = $temp;
    }
}
function get_file($key) {
    return $_FILES[$key] ?? null;
    if ($f && $f['error'] === UPLOAD_ERR_OK) {
        return  (object)$f;
    }
    return null;
}

// function of working for calidation function
function is_money($value) {
    return preg_match('/^\d+(\.\d{2})?$/', $value);
}
function is_email($value) {
    return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
}
function is_phone($value) {
    return preg_match('/^\+?[0-9]{7,15}$/', $value);
}
function is_username($value) {
    return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $value);
}
function generateStrongPassword($length = 16) {
    $sets = [];
    $sets[] = 'abcdefghjkmnpqrstuvwxyz'; // Lowercase
    $sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ'; // Uppercase
    $sets[] = '23456789';               // Numbers
    $sets[] = '!@#$%^&*?_';            // Special characters

    $password = '';
    
    // 1. Ensure at least one character from each set is included
    foreach ($sets as $set) {
        $password .= $set[random_int(0, strlen($set) - 1)];
    }

    // 2. Fill the rest of the length with a mix of all characters
    $allChars = implode('', $sets);
    while (strlen($password) < $length) {
        $password .= $allChars[random_int(0, strlen($allChars) - 1)];
    }

    // 3. Shuffle the string so the first characters aren't predictable
    return str_shuffle($password);
}

// Usage
echo "Your secure password: " . generateStrongPassword(12);

function isValidPassword($password) {
    $hasUpper   = preg_match('@[A-Z]@', $password);
    $hasLower   = preg_match('@[a-z]@', $password);
    $hasNumber  = preg_match('@[0-9]@', $password);
    $hasSpecial = preg_match('@[^\w]@', $password);

    return $hasUpper && $hasLower && $hasNumber && $hasSpecial && strlen($password) >= 8;
}

// HTML helper functions
function encode($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
function decode($value) {
    return htmlspecialchars_decode($value, ENT_QUOTES);
}
function html_search($key, $attr = '') {
    $value = get($key);
    return "<input type='text' name='$key' value='" . encode($value) . "' $attr>";
}
function html_hidden($key, $attr = '') {
    $value = get($key);
    return "<input type='hidden' name='$key' value='" . encode($value) . "' $attr>";
}
function html_text($key, $attr = '') {
    $value = get($key);
    return "<input type='text' name='$key' value='" . encode($value) . "' $attr>";
}
function html_password($key, $attr = '') {
    echo "<input type='password' id='$key' name='$key' value='' $attr>";
}

function html_file($key, $accept = '', $attr = '') {
    echo "<input type='file' id='$key' name='$key' accept='$accept' $attr>";
}
function html_textarea($key, $attr = '') {
    $value = get($key);
    return "<textarea name='$key' $attr>" . encode($value) . "</textarea>";
}
function html_select($key, $options, $selected = null, $attr = '') {
    $selected ??= get($key);
    $html = "<select name='$key' $attr>";
    foreach ($options as $value => $label) {
        $isSelected = ($value == $selected) ? 'selected' : '';
        $html .= "<option value='" . encode($value) . "' $isSelected>" . encode($label) . "</option>";
    }
    $html .= "</select>";
    return $html;
}

//error handling functions
$_err = [];

function err($key) {
    global $_err;
    if ($_err[$key] ?? false) {
        echo "<span class='err'>" . htmlentities($_err[$key]) . "</span>";
    } else {
        echo '<span></span>';
    }
}

//security
$_user = $_SESSION['users'] ?? null;

function login($user, $url = '/') {
    $_SESSION['users'] = $user;
    redirect($url);
}

function logout($url = '/') {
    unset($_SESSION['users']);
    redirect($url);
}

function auth(...$roles) {
    global $_user;
    if ($_user) {
        if (!$roles || in_array($_user->role, $roles)) {
            return;
        }
    }
    redirect('/login.php');
}

//database connection
$_db = new PDO('mysql:host=localhost;dbname=assignment', 'root', '', [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
]);

function is_unique($value, $table, $field) {
    global $_db;
    $stm = $_db->prepare("SELECT COUNT(*) FROM $table WHERE $field = ?");
    $stm->execute([$value]);
    return $stm->fetchColumn() == 0;
}

function is_exists($value, $table, $field) {
    global $_db;
    $stm = $_db->prepare("SELECT COUNT(*) FROM $table WHERE $field = ?");
    $stm->execute([$value]);
    return $stm->fetchColumn() > 0;
}

//image upload function
function save_photo($f, $folder, $width = 200, $height = 200) {
    // Create folder if not exist
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $photo = uniqid() . '.jpg';
    require_once 'lib/SimpleImage.php';
    $img = new SimpleImage();
    $img->fromFile($f->tmp_name)
        ->thumbnail($width, $height)
        ->toFile("$folder/$photo", 'image/jpeg');
    return $photo;
}

//global settings
$_units = array_combine(range(0, 10), range(0, 10));

function get_mail() {
    require_once 'lib/PHPMailer.php';
    require_once 'lib/SMTP.php';

    $m = new PHPMailer(true);
    $m->isSMTP();
    $m->SMTPAuth = true;
    $m->Host = 'smtp.gmail.com';
    $m->Port = 587;
    $m->Username = 'irvintan123456@gmail.com';
    // $m->Username = 'AACS3173@gmail.com';
    // $m->Password = 'npsg gzfd pnio aylm';  
    $m->Password = 'upay jevm iime yhxy';
    $m->CharSet = 'utf-8';
    $m->setFrom($m->Username, 'Dont Reply this Message');

    return $m;
}

if (!isset($_SESSION['lang'])) {
    $browser_lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
    $_SESSION['lang'] = ($browser_lang == 'bm') ? 'bahasa' : (($browser_lang == 'zh') ? 'chinese' : 'english');
}

function base($path = '') {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

    // Ensure no duplicate `/user/` in the path
    if (strpos($path, 'user/') === 0) {
        $path = ltrim($path, '/');
    }

    return $protocol . '://' . $host . $basePath . '/' . ltrim($path, '/');
}

function getUserByRememberToken($token) {
    global $_db;
    $stm = $_db->prepare("SELECT * FROM users WHERE remember_token = ? AND verified = 1");
    $stm->execute([$token]);
    return $stm->fetch(PDO::FETCH_OBJ);
}

function html_date($key, $attr = '') {
    $value = get($key);
    return "<input type='date' name='$key' value='" . encode($value) . "' $attr>";
}

function get_cart(){
    return $_SESSION['_cart'] ?? [];    
}

function set_cart($cart){
    $_SESSION['_cart'] = $cart;    
}
function update_cart($id, $unit){
    $cart = get_cart();
    if($unit <=0 ){
        unset($cart[$id]);
    } else {
        $cart[$id] = $unit;
    }
}