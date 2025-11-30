<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Login - LoginUz</title>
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
        }

        /* Fixed Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            z-index: 1000;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            height: 70px;
        }

        .logo img {
            height: 45px;
            width: auto;
            transition: transform 0.3s ease;
        }

        .logo img:hover {
            transform: scale(1.05);
        }

        /* Navigation Menu */
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .nav-item {
            position: relative;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            color: #475569;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
            background: transparent;
            border: 2px solid transparent;
        }

        .nav-item:nth-child(odd) {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border-radius: 8px;
        }

        .nav-item:nth-child(even) {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border-radius: 8px;
        }

        .nav-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .nav-item:nth-child(odd):hover {
            background: linear-gradient(135deg, #059669, #047857);
        }

        .nav-item:nth-child(even):hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
        }

        /* Main Content */
        .main-content {
            margin-top: 70px;
            min-height: calc(100vh - 70px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .form-container {
            background: linear-gradient(145deg, #ffffff, #f1f5f9);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            max-width: 500px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #3b82f6, #10b981);
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.75rem;
            background: linear-gradient(135deg, #10b981, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-header p {
            color: #64748b;
            font-size: 1.1rem;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 1.75rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(5px);
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: rgba(255, 255, 255, 0.95);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        /* Alternating Button Styles */
        .btn {
            width: 100%;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(16, 185, 129, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(59, 130, 246, 0.3);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #6b7280;
            text-decoration: none;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            background: rgba(243, 244, 246, 0.8);
            backdrop-filter: blur(5px);
        }

        .back-link:hover {
            color: #374151;
            background: rgba(243, 244, 246, 1);
            transform: translateX(-3px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                padding: 0 1rem;
            }

            .nav-menu {
                gap: 1rem;
            }

            .nav-item {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .form-container {
                margin: 1rem;
                padding: 2rem;
            }

            .form-header h1 {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 480px) {
            .nav-menu {
                flex-direction: column;
                gap: 0.5rem;
            }

            .header {
                position: relative;
            }

            .main-content {
                margin-top: 0;
                padding: 1rem;
            }

            .form-container {
                padding: 1.5rem;
            }
        }

        /* Animation for form validation */
        .shake {
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .success-message {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #10b981;
        }

        .error-message {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #ef4444;
        }
    </style>
</head>
<body>
   
       <?php include_once 'menu3.php'?>
  

    <div class="main-content">
        <div class="form-container">
            <div class="form-header">
                <h1>Parolingizni o'zgartiring</h1>
                <p>Quyida yangi parolingizni kiriting</p>
            </div>
            
            <form action="loginni_uzgartirish2.php" method="POST" id="passwordForm">
                <div class="form-group">
                    <label for="password1">Eski parol</label>
                    <input type="password" name="password1" id="password1" class="form-control" placeholder="Eski parolni kiriting" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Yangi parol</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Yangi parolni kiriting" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm-password">Parolni tasdiqlang</label>
                    <input type="password" id="confirm-password" class="form-control" placeholder="Yangi parolni tasdiqlang" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Parolni yangilash</button>
            </form>
            
            <a href="index.php" class="back-link">
                <span>←</span>
                Boshqaruv paneli sahifasiga qaytish
            </a>
        </div>
    </div>
    
    <script>
        // Enhanced form validation with visual feedback
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            const form = this;
            
            // Remove any existing error messages
            const existingError = document.querySelector('.error-message');
            if (existingError) {
                existingError.remove();
            }
            
            if (password !== confirmPassword) {
                e.preventDefault();
                
                // Create error message
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.textContent = 'Parollar mos kelmaydi. Iltimos, qaytadan urinib ko\'ring.';
                
                // Insert error message before the form
                form.parentNode.insertBefore(errorDiv, form);
                
                // Add shake animation to form
                form.classList.add('shake');
                setTimeout(() => {
                    form.classList.remove('shake');
                }, 500);
                
                // Focus on confirm password field
                document.getElementById('confirm-password').focus();
            }
        });
        
        // Real-time password match validation
        const passwordField = document.getElementById('password');
        const confirmField = document.getElementById('confirm-password');
        
        function validatePasswordMatch() {
            if (confirmField.value && passwordField.value !== confirmField.value) {
                confirmField.style.borderColor = '#ef4444';
                confirmField.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
            } else if (confirmField.value && passwordField.value === confirmField.value) {
                confirmField.style.borderColor = '#10b981';
                confirmField.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
            } else {
                confirmField.style.borderColor = '#e2e8f0';
                confirmField.style.boxShadow = 'none';
            }
        }
        
        passwordField.addEventListener('input', validatePasswordMatch);
        confirmField.addEventListener('input', validatePasswordMatch);
        
        // Mobile menu toggle functionality
        if (window.innerWidth <= 480) {
            const header = document.querySelector('.header');
            const navMenu = document.querySelector('.nav-menu');
            
            // Create mobile menu toggle button
            const toggleBtn = document.createElement('button');
            toggleBtn.innerHTML = '☰';
            toggleBtn.style.cssText = `
                background: none;
                border: none;
                font-size: 1.5rem;
                color: #374151;
                cursor: pointer;
                padding: 0.5rem;
            `;
            
            header.querySelector('.header-content').appendChild(toggleBtn);
            
            toggleBtn.addEventListener('click', () => {
                navMenu.style.display = navMenu.style.display === 'flex' ? 'none' : 'flex';
            });
        }
    </script>
</body>
</html>