<a href="index.php">Bosh Sahifa</a>
<a href="maslalar.php">Masalalar</a>
<a href="contest.php">Contest</a>
<a href="natijalar.php">Natijalar</a>
<?
    if(isset($_SESSION['rol'])){
?>
<a href="logout.php" class="logout-btn">Chiqish</a>
<?
    }
    else{
        ?>
<a href="login.php">Kirish</a>
        <?
    }
?>