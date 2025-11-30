<?php
include "db.php";

$id = $_GET['id'] ?? 0;
$problem_id = $_GET['problem_id'] ?? 0;

$sql = "SELECT * FROM problem_tests01 WHERE id = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "❌ Test topilmadi.";
    exit;
}
?>


<?php
// Tahrirlashni saqlash
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $problem_id = $_POST['problem_id'];
    $input = $_POST['input'];
    $output = $_POST['output'];

  $update = "UPDATE problem_tests01 SET input = ?, output = ? WHERE id = ?";
$stmt = mysqli_prepare($link, $update);
mysqli_stmt_bind_param($stmt, "ssi", $input, $output, $id);

if (mysqli_stmt_execute($stmt)) {
    echo "✅ Test muvaffaqiyatli yangilandi!";
} else {
    echo "❌ Yangilashda xatolik: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);

}
?><!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testni tahrirlash</title>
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
            background: linear-gradient(135deg, #ff9a56, #ff6b6b);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="10" height="10" patternUnits="userSpaceOnUse"><circle cx="5" cy="5" r="1" fill="rgba(255,255,255,0.2)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
            opacity: 0.3;
        }

        .header h2 {
            font-size: 2.5em;
            font-weight: 300;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .header .test-info {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            font-size: 1em;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
        }

        .form-container {
            padding: 40px;
        }

        .test-navigation {
            background: linear-gradient(135deg, #48c9b0, #58d68d);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            color: white;
            text-align: center;
            box-shadow: 0 10px 30px rgba(72, 201, 176, 0.3);
        }

        .test-navigation h3 {
            margin-bottom: 10px;
            font-size: 1.3em;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .nav-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .form-group {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
            position: relative;
        }

        .form-group:hover {
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
        }

        .form-group.focused {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
        }

        label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.2em;
            position: relative;
            padding-left: 30px;
        }

        label::before {
            content: '';
            position: absolute;
            left: 0;
            top: 2px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(45deg, #667eea, #764ba2);
        }

        label.input-label::before {
            background: linear-gradient(45deg, #ff6b6b, #ff9a56);
        }

        label.output-label::before {
            background: linear-gradient(45deg, #48c9b0, #58d68d);
        }

        textarea {
            width: 100%;
            min-height: 150px;
            padding: 15px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.6;
            resize: vertical;
            transition: all 0.3s ease;
            background: white;
        }

        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .char-counter {
            position: absolute;
            bottom: 10px;
            right: 15px;
            font-size: 0.8em;
            color: #6c757d;
            background: rgba(255, 255, 255, 0.9);
            padding: 2px 8px;
            border-radius: 10px;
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

        .message {
            margin-top: 30px;
            padding: 20px;
            border-radius: 15px;
            font-weight: 500;
            text-align: center;
            animation: slideIn 0.5s ease;
            position: relative;
            overflow: hidden;
        }

        .message::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border: 2px solid #b8dacc;
        }

        .error {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border: 2px solid #f1aeb5;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-tips {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 5px solid #2196f3;
        }

        .form-tips h4 {
            color: #1976d2;
            margin-bottom: 10px;
            font-size: 1.1em;
        }

        .form-tips ul {
            color: #424242;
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

            .header h2 {
                font-size: 2em;
            }

            .form-container {
                padding: 20px;
            }

            .nav-buttons {
                flex-direction: column;
                align-items: center;
            }

            textarea {
                font-size: 16px; /* Prevents zoom on iOS */
            }
        }

        .preview-section {
            margin-top: 30px;
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            border: 2px dashed #dee2e6;
        }

        .preview-section h4 {
            color: #495057;
            margin-bottom: 15px;
            text-align: center;
        }

        .preview-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .preview-box {
            background: white;
            border-radius: 10px;
            padding: 15px;
            border: 1px solid #dee2e6;
        }

        .preview-box h5 {
            color: #6c757d;
            font-size: 0.9em;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .preview-content {
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            white-space: pre-wrap;
            color: #495057;
            max-height: 100px;
            overflow-y: auto;
        }

        @media (max-width: 600px) {
            .preview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>✏️ Testni tahrirlash</h2>
            <div class="test-info">Test ID: <?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '1'; ?> | Masala ID: <?php echo isset($_GET['problem_id']) ? htmlspecialchars($_GET['problem_id']) : '1'; ?></div>
        </div>

        <div class="form-container">
            <div class="test-navigation">
                <h3>🔄 Navigatsiya</h3>
                <div class="nav-buttons">
                    <a href="testqush.php?id=<?php echo isset($_GET['problem_id']) ? htmlspecialchars($_GET['problem_id']) : '1'; ?>" class="nav-btn">
                        ← Testlar ro'yxatiga qaytish
                    </a>
                    <a href="add_test.php?problem_id=<?php echo isset($_GET['problem_id']) ? htmlspecialchars($_GET['problem_id']) : '1'; ?>" class="nav-btn">
                        ➕ Yangi test qo'shish
                    </a>
                </div>
            </div>

            <div class="form-tips">
                <h4>💡 Maslahatlar:</h4>
                <ul>
                    <li>Input va Output ma'lumotlarini diqqat bilan tekshiring</li>
                    <li>Katta-kichik harflar va bo'shliqlarni hisobga oling</li>
                    <li>Test ma'lumotlari masala shartiga mos kelishini ta'minlang</li>
                    <li>Saqlashdan oldin quyidagi ko'rinishda tekshiring</li>
                </ul>
            </div>

            <form action="edit_test.php?id=<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '1'; ?>&problem_id=<?php echo isset($_GET['problem_id']) ? htmlspecialchars($_GET['problem_id']) : '1'; ?>" method="POST" id="testForm">
                <input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '1'; ?>">
                <input type="hidden" name="problem_id" value="<?php echo isset($_GET['problem_id']) ? htmlspecialchars($_GET['problem_id']) : '1'; ?>">

                <div class="form-grid">
                    <div class="form-group" id="inputGroup">
                        <label for="input" class="input-label">📥 Input (Kiruvchi ma'lumotlar):</label>
                        <textarea name="input" id="input" placeholder="Test uchun kiruvchi ma'lumotlarni kiriting..." required  ?><?php 
                            // Sample data for demonstration
                            echo htmlspecialchars($row['input']);
                        ?></textarea>
                        <div class="char-counter" id="inputCounter">0 belgi</div>
                    </div>

                    <div class="form-group" id="outputGroup">
                        <label for="output" class="output-label">📤 Output (Chiquvchi ma'lumotlar):</label>
                        <textarea name="output" id="output" placeholder="Kutilayotgan natijani kiriting..." required><?php 
                            // Sample data for demonstration
                            echo htmlspecialchars($row['output']);
                        ?></textarea>
                        <div class="char-counter" id="outputCounter">0 belgi</div>
                    </div>
                </div>

                <div class="preview-section">
                    <h4>👁️ Ko'rinish (Real-time preview)</h4>
                    <div class="preview-grid">
                        <div class="preview-box">
                            <h5>Input</h5>
                            <div class="preview-content" id="inputPreview"></div>
                        </div>
                        <div class="preview-box">
                            <h5>Output</h5>
                            <div class="preview-content" id="outputPreview"></div>
                        </div>
                    </div>
                </div>

                <div class="submit-container">
                    <button type="submit" class="submit-btn">
                        💾 O'zgarishlarni saqlash
                    </button>
                </div>
            </form>

       
    </div>


    <script>
        // Form enhancement and validation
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
            submitBtn.innerHTML = '⏳ Saqlanmoqda...';
            submitBtn.disabled = true;
            
            // Re-enable after 3 seconds (in case of slow response)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });

        // Character counter and real-time preview
        function updateCounter(textarea, counterId) {
            const counter = document.getElementById(counterId);
            const count = textarea.value.length;
            counter.textContent = count + ' belgi';
        }

        function updatePreview(textarea, previewId) {
            const preview = document.getElementById(previewId);
            preview.textContent = textarea.value || 'Ma\'lumot kiritilmagan...';
        }

        // Input field enhancements
        const inputField = document.getElementById('input');
        const outputField = document.getElementById('output');

        [inputField, outputField].forEach(field => {
            field.addEventListener('input', function() {
                const counterId = this.id + 'Counter';
                const previewId = this.id + 'Preview';
                updateCounter(this, counterId);
                updatePreview(this, previewId);
            });

            field.addEventListener('focus', function() {
                this.closest('.form-group').classList.add('focused');
            });

            field.addEventListener('blur', function() {
                this.closest('.form-group').classList.remove('focused');
            });

            // Auto-resize textarea
            field.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.max(this.scrollHeight, 150) + 'px';
            });
        });

        // Initialize counters and previews
        document.addEventListener('DOMContentLoaded', function() {
            updateCounter(inputField, 'inputCounter');
            updateCounter(outputField, 'outputCounter');
            updatePreview(inputField, 'inputPreview');
            updatePreview(outputField, 'outputPreview');

            // Initial auto-resize
            [inputField, outputField].forEach(field => {
                field.style.height = 'auto';
                field.style.height = Math.max(field.scrollHeight, 150) + 'px';
            });

            // Animate form groups
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    group.style.transition = 'all 0.4s ease';
                    group.style.opacity = '1';
                    group.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+S to save
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                document.getElementById('testForm').submit();
            }
        });
    </script>
</body>
</html>