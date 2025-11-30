<?php
$problem_id = $_GET['problem_id'] ?? 0;
?>



<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include "db.php";

    $problem_id = $_POST['problem_id'];
    $input = $_POST['input'];
    $output = $_POST['output'];

    if (trim($input) === '' || trim($output) === '') {
        echo "❌ Input yoki Output bo‘sh bo‘lmasligi kerak.";
        exit;
    }

    $sql = "INSERT INTO problem_tests01 (problem_id, input, output) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "iss", $problem_id, $input, $output);

    if (mysqli_stmt_execute($stmt)) {
        echo "✅ Test muvaffaqiyatli qo‘shildi!";
    } else {
        echo "❌ Xatolik: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test qo'shish</title>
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
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .header h2 {
            font-size: 2.2em;
            font-weight: 300;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .header .problem-id {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            font-size: 0.9em;
            position: relative;
            z-index: 1;
        }

        .form-container {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 1.1em;
        }

        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.5;
            resize: vertical;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            background: white;
        }

        .submit-btn {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.1em;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 12px;
            font-weight: 500;
            text-align: center;
            animation: slideIn 0.3s ease;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icon {
            margin-right: 8px;
            font-size: 1.2em;
        }

        .form-tips {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 0 8px 8px 0;
        }

        .form-tips h4 {
            color: #1976d2;
            margin-bottom: 8px;
        }

        .form-tips ul {
            color: #424242;
            padding-left: 20px;
        }

        .form-tips li {
            margin-bottom: 4px;
        }

        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }

            .header {
                padding: 20px;
            }

            .header h2 {
                font-size: 1.8em;
            }

            .form-container {
                padding: 20px;
            }

            textarea {
                font-size: 16px; /* Prevents zoom on iOS */
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><span class="icon">➕</span>Test qo'shish</h2>
            <div class="problem-id">Masala ID: <?php echo isset($_GET['problem_id']) ? htmlspecialchars($_GET['problem_id']) : '0'; ?></div>
        </div>

        <div class="form-container">
            <div class="form-tips">
                <h4>📝 Maslahatlar:</h4>
                <ul>
                    <li>Input va Output maydonlarini to'liq to'ldiring</li>
                    <li>Test ma'lumotlarini diqqat bilan tekshiring</li>
                    <li>Katta-kichik harflar va bo'shliqlarni hisobga oling</li>
                </ul>
            </div>

            <form action="add_test.php?problem_id=<?echo $problem_id?>" method="POST" id="testForm">
                <input type="hidden" name="problem_id" value="<?php echo isset($_GET['problem_id']) ? htmlspecialchars($_GET['problem_id']) : '0'; ?>">
                
                <div class="form-group">
                    <label for="input"><span class="icon">📥</span>Input (Kiruvchi ma'lumotlar):</label>
                    <textarea name="input" id="input" rows="6" placeholder="Bu yerga test uchun kiruvchi ma'lumotlarni kiriting..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="output"><span class="icon">📤</span>Output (Chiquvchi ma'lumotlar):</label>
                    <textarea name="output" id="output" rows="6" placeholder="Bu yerga kutilayotgan natijani kiriting..." required></textarea>
                    
                </div>

                <button id="utkaz" type="submit" class="submit-btn">
                    <span class="icon">💾</span>Testni saqlash
                </button>
            </form>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <div class="message <?php 
                    // Simulate message type based on validation
                    $problem_id = $_POST['problem_id'] ?? '';
                    $input = $_POST['input'] ?? '';
                    $output = $_POST['output'] ?? '';
                    
                    if (trim($input) === '' || trim($output) === '') {
                        echo 'error';
                    } else {
                        echo 'success';
                    }
                ?>">
                    <?php
                    if (trim($input) === '' || trim($output) === '') {
                        echo '<span class="icon">❌</span>Input yoki Output bo\'sh bo\'lmasligi kerak.';
                    } else {
                        echo '<span class="icon">✅</span>Test muvaffaqiyatli qo\'shildi!';
                    }
                    ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Form validation and enhancement
        document.getElementById('testForm').addEventListener('submit', function(e) {
            const input = document.getElementById('input').value.trim();
            const output = document.getElementById('output').value.trim();
            
            if (!input || !output) {
                e.preventDefault();
                alert('❌ Iltimos, barcha maydonlarni to\'ldiring!');
                return false;
            }
            
            // Show loading state
            const submitBtn = document.querySelector('.submit-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="icon">⏳</span>Saqlanmoqda...';
            submitBtn.disabled = true;
            
            // Re-enable after 3 seconds (in case of slow response)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                  window.location.href = "testqush.php";
            }, 3000);
        });

        // Auto-resize textareas
        function autoResize(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        }

        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.addEventListener('input', () => autoResize(textarea));
        });

        // Add smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';
           
            setTimeout(() => {
                container.style.transition = 'all 0.6s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
                
            }, 100);
        });
    </script>
</body>
</html>