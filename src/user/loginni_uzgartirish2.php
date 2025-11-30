<?php
session_start();
include_once 'ximoya.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Update - LoginUz</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .result-container {
            background: linear-gradient(145deg, #ffffff, #f1f5f9);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            max-width: 500px;
            width: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .result-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .result-container.success::before {
            background: linear-gradient(90deg, #10b981, #059669, #10b981);
        }

        .result-container.error::before {
            background: linear-gradient(90deg, #ef4444, #dc2626, #ef4444);
        }

        .result-icon {
            margin-bottom: 1.5rem;
            animation: fadeInScale 0.6s ease-out;
        }

        .result-icon i {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .success .result-icon i {
            color: #10b981;
            animation: successPulse 2s infinite;
        }

        .error .result-icon i {
            color: #ef4444;
            animation: errorShake 0.5s ease-in-out;
        }

        .result-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            animation: slideInUp 0.6s ease-out 0.2s both;
        }

        .success .result-title {
            background: linear-gradient(135deg, #10b981, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .error .result-title {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .result-message {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.6;
            animation: slideInUp 0.6s ease-out 0.4s both;
        }

        .user-details {
            background: rgba(248, 250, 252, 0.8);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: left;
            border: 1px solid #e2e8f0;
            animation: slideInUp 0.6s ease-out 0.6s both;
        }

        .user-details p {
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-details p:last-child {
            margin-bottom: 0;
        }

        .user-details strong {
            color: #374151;
            font-weight: 600;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            animation: slideInUp 0.6s ease-out 0.8s both;
        }

        .success .btn {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .success .btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(16, 185, 129, 0.3);
        }

        .error .btn {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }

        .error .btn:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(59, 130, 246, 0.3);
        }

        .countdown-timer {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(100, 116, 139, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            color: #64748b;
            backdrop-filter: blur(5px);
            animation: fadeIn 1s ease-out;
        }

        .progress-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #10b981, #3b82f6);
            border-radius: 0 0 20px 20px;
            animation: progressAnimation 50s linear;
        }

        /* Animations */
        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes slideInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes successPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        @keyframes errorShake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        @keyframes progressAnimation {
            0% { width: 100%; }
            100% { width: 0%; }
        }

        /* Status indicators */
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
            animation: fadeInScale 0.6s ease-out 0.3s both;
        }

        .success .status-badge {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border: 1px solid #10b981;
        }

        .error .status-badge {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        /* Responsive design */
        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }
            
            .result-container {
                padding: 2rem;
            }
            
            .result-title {
                font-size: 1.75rem;
            }
            
            .result-message {
                font-size: 1rem;
            }
            
            .user-details p {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.25rem;
            }
        }

        /* Loading spinner for transitions */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(248, 250, 252, 0.95);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #e2e8f0;
            border-top: 4px solid #10b981;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <?php
    $password = $_POST['password'];      // yangi parol
$oldpassword = md5($_POST['password1']); // eski parol (MD5 shaklda)
$login = $_SESSION['login'];
$id = $_SESSION['id'];

// Avval eski parolni tekshiramiz
$check = mysqli_query($link, "SELECT * FROM users WHERE login='$login' AND parol='$oldpassword'");

if (mysqli_num_rows($check) > 0) {
    // Agar eski parol to'g'ri bo‘lsa, yangilaymiz
    $newPasswordHash = md5($password);
    $sql = mysqli_query($link, "UPDATE users SET parol='$newPasswordHash' WHERE login='$login'");
    $isSuccess = $sql ? true : false;
} else {
    // Eski parol noto‘g‘ri
    $isSuccess = false;
}

    ?>
    
    <div class="result-container <?php echo $isSuccess ? 'success' : 'error'; ?>">
        <div class="countdown-timer" id="countdownTimer">
            Auto redirect in <span id="countdown">50</span>s
        </div>
        
        <div class="progress-bar"></div>
        
        <div class="status-badge">
            <?php echo $isSuccess ? 'SUCCESS' : 'FAILED'; ?>
        </div>
        
        <div class="result-icon">
            <?php if($isSuccess): ?>
                <i class="fas fa-check-circle"></i>
            <?php else: ?>
                <i class="fas fa-exclamation-circle"></i>
            <?php endif; ?>
        </div>
        
        <?php if($isSuccess ): ?>
            <h1 class="result-title">Parol muvaffaqiyatli yangilandi</h1>
            <p class="result-message">Parolingiz muvaffaqiyatli o'zgartirildi. Endi yangi parolingiz bilan tizimga kirishingiz mumkin.</p>
        <?php else: ?>
            <h1 class="result-title">Yangilash amalga oshmadi</h1>
            <p class="result-message">Parolingizni yangilay olmadik. Iltimos, qaytadan urinib ko'ring yoki qo'llab-quvvatlash xizmatiga murojaat qiling.</p>
        <?php endif; ?>
        
        <div class="user-details">
            <p>
                <strong>Foydalanuvchi ID:</strong>
                <span><?php echo htmlspecialchars($id); ?></span>
            </p>
            <p>
                <strong>Foydalanuvchi nomi:</strong>
                <span><?php echo htmlspecialchars($login); ?></span>
            </p>
            <p>
                <strong>Vaqt:</strong>
                <span><?php echo date('Y-m-d H:i:s'); ?></span>
            </p>
        </div>
        
        <a href="index.php" class="btn" id="dashboardBtn">
            <i class="fas fa-home"></i>
            Boshqaruv paneliga qaytish
        </a>
    </div>
    
    <!-- Loading overlay for smooth transition -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>
    
    <script>
        // Enhanced countdown with visual feedback
        let countdown = 50;
        const countdownElement = document.getElementById('countdown');
        const progressBar = document.querySelector('.progress-bar');
        
        function updateCountdown() {
            countdownElement.textContent = countdown;
            countdown--;
            
            if (countdown < 0) {
                // Show loading overlay
                document.getElementById('loadingOverlay').style.display = 'flex';
                
                // Redirect after a brief loading animation
                setTimeout(() => {
                    window.location.href = "index.php";
                }, 800);
            }
        }
        
        // Update countdown every second
        const countdownInterval = setInterval(updateCountdown, 1000);
        
        // Enhanced button click with loading state
        document.getElementById('dashboardBtn').addEventListener('click', function(e) {
            e.preventDefault();
            
            // Show loading overlay
            document.getElementById('loadingOverlay').style.display = 'flex';
            
            // Clear countdown
            clearInterval(countdownInterval);
            
            // Navigate after loading animation
            setTimeout(() => {
                window.location.href = this.href;
            }, 800);
        });
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Press Enter or Space to go to dashboard
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                document.getElementById('dashboardBtn').click();
            }
            
            // Press Escape to stay on page (cancel auto-redirect)
            if (e.key === 'Escape') {
                clearInterval(countdownInterval);
                document.getElementById('countdownTimer').style.display = 'none';
                document.querySelector('.progress-bar').style.display = 'none';
            }
        });
        
        // Add focus styles for accessibility
        document.addEventListener('DOMContentLoaded', function() {
            // Focus the main button for keyboard navigation
            document.getElementById('dashboardBtn').focus();
            
            // Add visual feedback for successful operations
            <?php if($isSuccess): ?>
                // Celebrate success with a subtle animation delay
                setTimeout(() => {
                    document.querySelector('.result-icon i').style.transform = 'scale(1.2)';
                }, 1000);
                
                setTimeout(() => {
                    document.querySelector('.result-icon i').style.transform = 'scale(1)';
                }, 1300);
            <?php endif; ?>
        });
        
        // Handle page visibility changes (pause countdown when tab is not active)
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                clearInterval(countdownInterval);
            } else {
                // Resume countdown when tab becomes active again
                if (countdown >= 0) {
                    setInterval(updateCountdown, 1000);
                }
            }
        });
    </script>
</body>
</html>