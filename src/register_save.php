<?php
    include_once 'checking.php';

    $login = $_POST['login'];
    $parol = md5($_POST['parol']);

    $result = mysqli_query($link, "SELECT * FROM users WHERE login='$login'");
    if (mysqli_num_rows($result) > 0) {
        echo "Bunday login allaqachon mavjud.";
    } else {
        mysqli_query($link, "INSERT INTO users (login, parol) VALUES ('$login', '$parol')");
        header('Location: login.php?xabar1=Siz kirishingiz mumkin');
        //header('Location: login.php?xabar=error');
    }
?>
