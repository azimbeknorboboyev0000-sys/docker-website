<?php
$host = "db";          // Docker service nomi
$db_user = "root";     // docker-compose dagi MYSQL_ROOT_PASSWORD
$db_pass = "root";
$db_name = "mydb";     // docker-compose dagi MYSQL_DATABASE

$link = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$link) {
    die("MySQL bilan bog‘lanishda xatolik: " . mysqli_connect_error());
}
?>
