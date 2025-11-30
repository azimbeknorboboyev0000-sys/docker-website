<?php
    $host = "localhost";
    $db_user = "mysql";
    $db_pass = "mysql"; // parolingiz bo‘sh bo‘lishi mumkin
    $db_name = "new";

    $link = mysqli_connect($host, $db_user, $db_pass, $db_name);

    if (!$link) {
        die("MySQL bilan bog‘lanishda xatolik: " . mysqli_connect_error());
    }
?>
