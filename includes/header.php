<?php
session_start();

// ენის არჩევის ლოგიკა
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ka';

// შესაბამისი ენის ფაილის ჩატვირთვა
include "lang/{$current_lang}.php";
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>ფილმების პორტალი</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <nav>
        <ul>
            <li><a href="index.php"><?php echo $lang['home']; ?></a></li>
            <li><a href="info.php"><?php echo $lang['info']; ?></a></li>
            <li>
                <a href="#">მენიუ ▼</a> <ul>
                    <li><a href="register.php"><?php echo $lang['register']; ?></a></li>
                    <li><a href="login.php"><?php echo $lang['login']; ?></a></li>
                </ul>
            </li>
            <li><a href="contact.php"><?php echo $lang['contact']; ?></a></li>
        </ul>
        
        <div class="lang-switcher">
            <a href="?lang=ka">GEO</a> | 
            <a href="?lang=en">ENG</a>
        </div>
    </nav>
</header>
<main></main>