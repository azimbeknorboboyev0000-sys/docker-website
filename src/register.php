<?php
    include_once 'checking.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $method = $_POST['mathod'];

    $sql = mysqli_query($link, "SELECT * FROM users WHERE login='$login'");
    $user = mysqli_fetch_assoc($sql);

    if ($user && $user['login'] == $login) {
        $code = mt_rand(10000, 99999);
        $user_id = $user['id'];
        mysqli_query($link, "INSERT INTO register_save (user_id, code, method) VALUES ('$user_id', '$code', 'mathod')");
        echo "Muvaffaqiyatli ro‘yxatdan o‘tildi. <a href='login.php'>Kirish</a>";
    } else {
        header('Location: login.php?xabar=error');
        exit();
    }
}
?>
