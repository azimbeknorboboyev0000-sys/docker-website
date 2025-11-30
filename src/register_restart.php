<?php
    include_once 'checking.php';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ro'yxatdan o'tish</title>
    <link rel="stylesheet" type="text/css" href="css/register_restart.css">
</head>
<body>
    <!-- Floating Background Elements -->
    <div class="floating-elements">
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
    </div>

    <!-- Fixed Header Navigation -->
    <div class="header">
        <div class="logo-section">
            <a href="index.php"><img src="css/img7.png" alt="Logo" onerror="this.style.display='none'"></a>            
        </div>
        <div class="nav-links">
            <?php include_once 'menu.php';?>
        </div>
    </div>

    <!-- Registration Container -->
    <div class="register-container">
        <h2 class="register-title">Hisob yaratish</h2>
        <p class="register-subtitle">Yangi hisob yaratish uchun ma'lumotlaringizni kiriting</p>
        
        <!-- Error and Success Messages -->
        <div class="message error-message" id="error-message"></div>
        <div class="message success-message" id="success-message"></div>

        <form action="register_save.php" method="POST" id="registerForm">
            <div class="form-group">
                <input type="text" name="login" placeholder="Foydalanuvchi nomi" required autocomplete="username">
            </div>
            
            <div class="form-group">
                <input type="password" name="parol" placeholder="Parol" required autocomplete="new-password">
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
                Ro'yxatdan o'tish
            </button>
        </form>

        <div class="login-link">
            Hisobingiz bormi? <a href="login.php">Tizimga kirish</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const submitBtn = document.getElementById('submitBtn');
            const errorMessage = document.getElementById('error-message');
            const successMessage = document.getElementById('success-message');

            // Form submission with loading state
            form.addEventListener('submit', function(e) {
                // Show loading state
                submitBtn.innerHTML = '<span class="loading"></span> Ro\'yxatdan o\'tilmoqda...';
                submitBtn.disabled = true;
                
                // Hide any previous messages
                errorMessage.style.display = 'none';
                successMessage.style.display = 'none';
                
                // Form validation
                const login = form.login.value.trim();
                const parol = form.parol.value.trim();
                
                if (login.length < 3) {
                    e.preventDefault();
                    showError('Foydalanuvchi nomi kamida 3 ta belgidan iborat bo\'lishi kerak');
                    resetButton();
                    return;
                }
                
                if (parol.length < 6) {
                    e.preventDefault();
                    showError('Parol kamida 6 ta belgidan iborat bo\'lishi kerak');
                    resetButton();
                    return;
                }
            });

            // Input focus effects
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });

            function showError(message) {
                errorMessage.textContent = message;
                errorMessage.style.display = 'block';
                errorMessage.style.animation = 'fadeIn 0.3s ease';
            }

            function showSuccess(message) {
                successMessage.textContent = message;
                successMessage.style.display = 'block';
                successMessage.style.animation = 'fadeIn 0.3s ease';
            }

            function resetButton() {
                submitBtn.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    Ro'yxatdan o'tish
                `;
                submitBtn.disabled = false;
            }

            // Add CSS animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes fadeIn {
                    from { opacity: 0; transform: translateY(-10px); }
                    to { opacity: 1; transform: translateY(0); }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>