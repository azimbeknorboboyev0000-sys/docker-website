<?php
include "db.php";

$id = $_POST['id'];
$title = $_POST['title'] ?? '';
$content = $_POST['content'] ?? '';
$user_id = $_POST['user_id'] ?? 0;

if (trim($title) == '' || trim($content) == '') {
    die("❌ Sarlavha va kontent bo‘sh bo‘lmasligi kerak.");
}

$sql = "UPDATE posts SET title = ?, content = ?, user_id = ? WHERE id = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "ssii", $title, $content, $user_id, $id);

if (mysqli_stmt_execute($stmt)) {
    echo "✅ Post yangilandi!";
} else {
    echo "❌ Xatolik: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>
