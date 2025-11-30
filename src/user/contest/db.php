<?php
session_start(); // Sessionni ishga tushuramiz

$host = "localhost";
$db_user = "mysql";
$db_pass = "mysql";
$db_name = "new";

$link = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$link) {
    die("MySQL bilan bog‘lanishda xatolik: " . mysqli_connect_error());
}

// Vaqt sessioni mavjudligini va tugaganligini tekshiramiz
if (isset($_SESSION['vaqt']) && time() > $_SESSION['vaqt']) {
    // Vaqt tugagan, foydalanuvchini yo'naltiramiz
    header("Location: http://new.uz/user/test_natijalari.php");
    exit(); // Muhim! Yo'naltirishdan keyin skript to'xtashi kerak
}
?>
