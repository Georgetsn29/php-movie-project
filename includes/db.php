<?php
$host = 'localhost';
$user = 'root'; // XAMPP/WAMP-ის სტანდარტული იუზერი
$pass = '';     // სტანდარტულად ცარიელია
$dbname = "php_project";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("ბაზასთან კავშირის შეცდომა: " . $conn->connect_error);
}
// ქართული ფონტების პრობლემა რომ არ იყოს
$conn->set_charset("utf8mb4");
?>