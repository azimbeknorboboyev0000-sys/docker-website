<?php
include "db.php";

// ID orqali masala ma'lumotini olish
$id = $_GET['id'];
$sql = "SELECT * FROM masala01 WHERE id = $id";
$result = mysqli_query($link, $sql);


$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masalani tahrirlash</title>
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
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, #ff6b6b, #feca57);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(255,255,255,0.1) 10px,
                rgba(255,255,255,0.1) 20px
            );
            animation: slidePattern 20s linear infinite;
        }

        @keyframes slidePattern {
            0% { transform: translateX(-50px) translateY(-50px); }
            100% { transform: translateX(0px) translateY(0px); }
        }

        .header h1 {
            font-size: 2.5em;
            font-weight: 300;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .header .subtitle {
            font-size: 1.1em;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .form-container {
            padding: 40px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 1.1em;
            position: relative;
        }

        label::before {
            content: '';
            position: absolute;
            left: -15px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            font-family: inherit;
        }

        textarea {
            font-family: 'Courier New', monospace;
            resize: vertical;
            min-height: 120px;
            line-height: 1.6;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
            transform: translateY(-1px);
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #95a5a6;
            font-size: 1.2em;
        }

        .submit-container {
            text-align: center;
            margin-top: 40px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 18px 40px;
            font-size: 1.2em;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .stats-card {
            background: linear-gradient(135deg, #48c9b0, #58d68d);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(72, 201, 176, 0.3);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            text-align: center;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.2);
            padding: 15px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .stat-value {
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }

        .form-tips {
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 5px solid #ff6b6b;
        }

        .form-tips h3 {
            color: #d63031;
            margin-bottom: 10px;
            font-size: 1.2em;
        }

        .form-tips ul {
            color: #2d3436;
            padding-left: 20px;
        }

        .form-tips li {
            margin-bottom: 5px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .container {
                margin: 10px;
                border-radius: 15px;
            }

            .header {
                padding: 20px;
            }

            .header h1 {
                font-size: 2em;
            }

            .form-container {
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .loading.show {
            display: flex;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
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
    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>

    <div class="container">
        <div class="header">
            <h1>✏️ Masalani tahrirlash</h1>
            <div class="subtitle">Masala ma'lumotlarini yangilash</div>
        </div>

        <div class="form-container">
            <?php
            // Sample data for demonstration - replace with your actual PHP code
          
            ?>

            <div class="stats-card">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-value"><?= $row['ball'] ?></div>
                        <div class="stat-label">Ball</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?= $row['qabulqilinganlar'] ?></div>
                        <div class="stat-label">Qabul qilingan</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?= $row['time_limit'] ?>s</div>
                        <div class="stat-label">Vaqt chegarasi</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value"><?= $row['memorylemit'] ?>MB</div>
                        <div class="stat-label">Xotira chegarasi</div>
                    </div>
                </div>
            </div>

            <div class="form-tips">
                <h3>📝 Maslahatlar:</h3>
                <ul>
                    <li>Masala nomini qisqa va tushunarli qiling</li>
                    <li>Masala shartini batafsil yozing</li>
                    <li>Vaqt va xotira chegaralarini ehtiyotkorlik bilan belgilang</li>
                    <li>Ball tizimini masala murakkabligiga qarab sozlang</li>
                </ul>
            </div>

            <form action="update_masala.php" method="POST" id="problemForm">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                

                <div class="form-grid">
                    <div class="form-group">
                        <label for="nomi">📋 Masala nomi:</label>
                        <div class="input-group">
                            <input type="text" id="nomi" name="nomi" value="<?= htmlspecialchars($row['nomi']) ?>" required>
                            <span class="input-icon">📝</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="ball">🏆 Ball:</label>
                        <div class="input-group">
                            <input type="number" id="ball" name="ball" value="<?= $row['ball'] ?>" min="1" max="1000" required>
                            <span class="input-icon">🎯</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="qabulqilinganlar">✅ Qabul qilinganlar:</label>
                        <div class="input-group">
                            <input type="number" id="qabulqilinganlar" name="qabulqilinganlar" value="<?= $row['qabulqilinganlar'] ?>" min="0" required>
                            <span class="input-icon">👥</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="time_limit">⏱️ Time limit (soniya):</label>
                        <div class="input-group">
                            <input type="number" id="time_limit" step="0.01" name="time_limit" value="<?= $row['time_limit'] ?>" min="0.01" max="1000" required>
                            <span class="input-icon">⏰</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="memorylimit">💾 Memory limit (MB):</label>
                        <div class="input-group">
                            <input type="number" id="memorylimit" name="memorylimit" value="<?= $row['memorylemit'] ?>" min="1" max="1024" required>
                            <span class="input-icon">🧠</span>
                        </div>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="masala_sharti">📄 Masala sharti:</label>
                    <textarea id="masala_sharti" name="masala_sharti" placeholder="Masala shartini batafsil yozing..." required><?= htmlspecialchars($row['masala_sharti']) ?></textarea>
                </div>

                <div class="submit-container">
                    <button type="submit" class="submit-btn">
                        💾 O'zgarishlarni saqlash
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Form validation and enhancement
        document.getElementById('problemForm').addEventListener('submit', function(e) {
            const requiredFields = ['nomi', 'masala_sharti', 'ball', 'qabulqilinganlar', 'time_limit', 'memorylimit'];
            let isValid = true;
            
            requiredFields.forEach(field => {
                const element = document.getElementById(field);
                if (!element.value.trim()) {
                    isValid = false;
                    element.style.borderColor = '#e74c3c';
                    element.focus();
                } else {
                    element.style.borderColor = '#e1e8ed';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('❌ Iltimos, barcha maydonlarni to\'ldiring!');
                return false;
            }
            
            // Show loading spinner
            document.getElementById('loading').classList.add('show');
            
            // Change button text
            const submitBtn = document.querySelector('.submit-btn');
            submitBtn.innerHTML = '⏳ Saqlanmoqda...';
            submitBtn.disabled = true;
        });

        // Auto-resize textarea
        function autoResize(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = Math.max(textarea.scrollHeight, 120) + 'px';
        }

        const textarea = document.getElementById('masala_sharti');
        textarea.addEventListener('input', () => autoResize(textarea));
        autoResize(textarea); // Initial resize

        // Real-time validation
        document.querySelectorAll('input[required], textarea[required]').forEach(field => {
            field.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.style.borderColor = '#e74c3c';
                } else {
                    this.style.borderColor = '#27ae60';
                }
            });
        });

        // Number input validation
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('input', function() {
                const min = parseFloat(this.min);
                const max = parseFloat(this.max);
                const value = parseFloat(this.value);
                
                if (value < min || value > max) {
                    this.style.borderColor = '#e74c3c';
                } else {
                    this.style.borderColor = '#27ae60';
                }
            });
        });

        // Smooth form reveal animation
        document.addEventListener('DOMContentLoaded', function() {
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    group.style.transition = 'all 0.4s ease';
                    group.style.opacity = '1';
                    group.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>