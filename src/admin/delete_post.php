<?php
include "db.php";

$id = $_GET['id'] ?? 0;

$sql = "DELETE FROM posts WHERE id = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo "✅ Post o‘chirildi!";
} else {
    echo "❌ Xatolik: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>
