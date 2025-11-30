<?php
    include_once 'checking.php';


    $login = htmlspecialchars($_POST['login'],ENT_QUOTES);
    $parol = md5($_POST['parol']);

    $sql = mysqli_query($link, "SELECT * FROM users WHERE login='$login' AND parol='$parol'");
    $user = mysqli_fetch_assoc($sql);

    if ($user['id']>0 && $user['login']==$login) {
        $_SESSION['id']=$user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['rol'] = $user['rol'];
        header("Location: ".$user['rol']."/index.php");
    } else {
    header('Location: login.php?xabar=Login yoke parol xato');
    }
?>
