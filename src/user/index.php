<?php
    include_once 'ximoya.php';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bosh sahifa</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <!-- Fixed Header -->
   <?php include_once 'menu3.php'?>
       
    </div>
       
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Assalomu alaykum! <?=$_SESSION['login']?></h1>
            <p>O'z bilimingizni mustahkamlash uchun zo'r imkoniyat. Dasturlashni biz bilan oson mustaqil o'rganing va olgan bilimlaringizni mustahkamlang. Sizni tizimda ko'plab qiziqarli masala va contestlar kutmoqda.</p>
        </div>

        <!-- Posts Section -->
        <h2 class="posts-title">Oxirgi yangiliklar 📮</h2>
        

        <?php 
            $posts = mysqli_query($link,"SELECT * FROM posts");
            while ($row = mysqli_fetch_assoc($posts)): ?>
            <div class="post-card">
                <div class="post-meta">
                    <span class="post-author">@<?= htmlspecialchars($row['login']) ?></span>
                    <span>📅 <?= date('d.m.Y H:i', strtotime($row['created_at'])) ?></span>
                </div>
                <h3 class="post-title"><?= htmlspecialchars($row['title']) ?></h3>
                <div class="post-content"><?= nl2br(htmlspecialchars($row['content'])) ?></div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>