<?php
    include_once 'checking.php';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tizimga kirish</title>
    <link rel="stylesheet" type="text/css" href="css/login-style.css">
</head>
<body>
    <!-- Fixed Header -->
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <a href="index.php"><img src="css/img7.png" alt="Logo"></a>
            </div>
            <nav class="nav-menu">
                <?php include_once 'menu.php'; ?>
            </nav>
        </div>
    </div>

    <div class="login-container">
        <h2>🔐 Tizimga Kirish</h2>
        
        <!-- Error Messages -->
        <?php if(isset($_GET['xabar']) && !empty($_GET['xabar'])): ?>
            <div class="error-message">
                ❌  <?php echo htmlspecialchars($_GET['xabar']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['xabar1']) && !empty($_GET['xabar1'])): ?>
            <div class="error-message1">
                 <?php echo htmlspecialchars($_GET['xabar1']); ?>
            </div>
        <?php endif; ?>

        <form action="login_check.php" method="post" id="loginForm">            
            <div class="input-group">
                <input type="text" name="login" placeholder="👤 Login" required>
            </div>
            
            <div class="input-group">
                <input type="password" name="parol" placeholder="🔒 Parol" required>
            </div>

            <button type="submit" id="submitBtn">Tizimga Kirish 🚀</button>
        </form>

        <div class="register-link">
            Hisobingiz yo'qmi? 
            <a href="register_restart.php">Ro'yxatdan O'tish</a>
        </div>
    </div>

    <script>
        // Add loading animation to button on form submit
        document.getElementById('loginForm').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Kutilmoqda...';
        });

        // Add input focus animations
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>