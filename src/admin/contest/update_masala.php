<?php
include "db.php";

// POSTdan ma'lumotlarni olish
$id = $_POST['id'] ?? '' ;
$nomi = $_POST['nomi'] ?? '';
$masala_sharti = $_POST['masala_sharti'] ?? '';
$ball = $_POST['ball'] ?? 0;
$qabulqilinganlar = $_POST['qabulqilinganlar'] ?? 0;
$time_limit = $_POST['time_limit'] ?? 1.0;
$memorylimit = $_POST['memorylimit'] ?? 32;

// Agar masala_sharti bo‘sh bo‘lsa, xatolik chiqarish
if (trim($masala_sharti) == '') {
    die("❌ Xatolik: Masala sharti bo‘sh bo‘lishi mumkin emas!");
}

// SQL tayyorlash
$sql = "UPDATE masala01 SET 
    nomi = ?, 
    masala_sharti = ?, 
    ball = ?, 
    qabulqilinganlar = ?, 
    time_limit = ?, 
    memorylemit = ?
    WHERE id = ?";

$stmt = mysqli_prepare($link, $sql);

if (!$stmt) {
    die("❌ Tayyorlanishda xatolik: " . mysqli_error($link));
}

mysqli_stmt_bind_param($stmt, "ssiiidi", $nomi, $masala_sharti, $ball, $qabulqilinganlar, $time_limit, $memorylimit, $id);

if (mysqli_stmt_execute($stmt)) {
    echo "✅ Masala muvaffaqiyatli yangilandi!";
} else {
    echo "❌ Xatolik: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>
<script>
     window.location.href = "masalalar.php";
</script>
