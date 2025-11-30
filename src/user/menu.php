<a href="index.php">Bosh Sahifa</a>
<a href="maslalar.php">Masalalar</a>
<a href="contest.php">Contest</a>
<a href="natijalar.php">Natijalar</a>
<a href="loginni_uzgartirish.php">parolni uzgartirish</a>
<a href="loginni_uzgartirish.php">asas</a>
<?
    if(isset($_SESSION['rol'])){
?>
<a href="../logout.php" class="logout-btn">Chiqish</a>
<?
    }
    else{
        ?>
<a href="login.php">Kirish</a>
        <?
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="contest-style.css">
</head>
<body>
    
</body>
</html>