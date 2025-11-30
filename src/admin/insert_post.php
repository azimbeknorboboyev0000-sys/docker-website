<?php
include "ximoya.php";

$title = $_POST['title'] ?? 'KIMM';
$content = $_POST['content'] ?? 'SALOM';
$user_id = $_POST['user_id'] ?? 0;

if (trim($title) == '' || trim($content) == '') {
    die("❌ Sarlavha va kontent bo‘sh bo‘lmasligi kerak.");
}
$sql = "INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "ssi", $title, $content,$user_id);

if (mysqli_stmt_execute($stmt)) {
    echo "✅ Post muvaffaqiyatli qo‘shildi!";
} else {
    echo "❌ Xatolik: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>
