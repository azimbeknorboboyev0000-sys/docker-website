<?php include_once 'ximoya.php'; ?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin sahifasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 50px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            text-align: center;
            animation: slideIn 0.8s ease-out;
        }

        .welcome-section {
            margin-bottom: 40px;
        }

        .welcome-title {
            font-size: 48px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .admin-emoji {
            font-size: 60px;
            animation: wave 2s ease-in-out infinite;
        }

        .welcome-subtitle {
            color: #666;
            font-size: 18px;
            font-weight: 400;
        }

        .navigation-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .nav-card {
            background: white;
            border-radius: 20px;
            padding: 30px 20px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .nav-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .nav-card:hover::before {
            transform: scaleX(1);
        }

        .nav-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
            border-color: rgba(102, 126, 234, 0.2);
        }

        .nav-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
        }

        .nav-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .nav-description {
            font-size: 14px;
            color: #666;
            line-height: 1.4;
        }

        .logout-section {
            border-top: 1px solid #eee;
            padding-top: 30px;
        }

        .logout-btn {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: white;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.3);
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 107, 107, 0.4);
        }

        .stats-bar {
            display: flex;
            justify-content: space-around;
            margin: 30px 0;
            padding: 20px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 15px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #667eea;
            display: block;
        }

        .stat-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 5px;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 30px 20px;
                margin: 10px;
            }

            .welcome-title {
                font-size: 36px;
            }

            .admin-emoji {
                font-size: 45px;
            }

            .navigation-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .nav-card {
                padding: 25px 15px;
            }

            .nav-icon {
                font-size: 40px;
            }

            .stats-bar {
                flex-direction: column;
                gap: 15px;
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-10deg); }
            75% { transform: rotate(10deg); }
        }

        .current-time {
            color: #888;
            font-size: 14px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    
    
    <div class="dashboard-container">
        <div class="welcome-section">
            <h1 class="welcome-title">
                <span class="admin-emoji">👨‍💼</span>
                Salom Admin
            </h1>
            <p class="welcome-subtitle">Boshqaruv paneliga xush kelibsiz</p>
            <div class="current-time" id="currentTime"></div>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <span class="stat-number">42</span>
                <span class="stat-label">Jami postlar</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">15</span>
                <span class="stat-label">Yangi masalalar</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">128</span>
                <span class="stat-label">Foydalanuvchilar</span>
            </div>
             <a href="contest/index.php" class="nav-card">
                <span class="nav-icon">📊</span>
                <div class="nav-title">Contest</div>
                <div class="nav-description"></div>
            </a>
        </div>

        <div class="navigation-grid">
            <a href="postlarni.php" class="nav-card">
                <span class="nav-icon">📝</span>
                <div class="nav-title">Postlarni boshqarish</div>
                <div class="nav-description">Barcha postlarni ko'rish, tahrirlash va o'chirish</div>
            </a>

            <a href="insert_contest_uchun.php" class="nav-card">
                <span class="nav-icon">📊</span>
                <div class="nav-title">Masalalarni ko'rish</div>
                <div class="nav-description">Tizim masalalari va hisobotlarni tekshirish</div>
            </a>
        </div>

        <div class="logout-section">
            <a href="../logout.php" class="logout-btn">
                🚪 Tizimdan chiqish
            </a>
        </div>
    </div>

    <script>
        // Display current time
        function updateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            document.getElementById('currentTime').textContent = 
                now.toLocaleDateString('uz-UZ', options);
        }

        updateTime();
        setInterval(updateTime, 60000); // Update every minute

        // Add click animations
        document.querySelectorAll('.nav-card').forEach(card => {
            card.addEventListener('click', function(e) {
                this.style.transform = 'scale(0.95) translateY(-5px)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Add hover sound effect simulation
        document.querySelectorAll('.nav-card, .logout-btn').forEach(element => {
            element.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
            });
        });
    </script>
</body>
</html>