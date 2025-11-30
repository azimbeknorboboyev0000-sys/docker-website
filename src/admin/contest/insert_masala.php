<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include "db.php";
    
    // Get form data
    $nomi = $_POST['nomi'];
    $masala_sharti = $_POST['masala_sharti'];
    $ball = $_POST['ball'];
    $qabulqilinganlar = $_POST['qabulqilinganlar'];
    $time_limit = $_POST['time_limit'];
    $memorylimit = $_POST['memorylimit'];
    
    // Prepare SQL statement
    $sql = "INSERT INTO masala01 (nomi, masala_sharti, ball, qabulqilinganlar, time_limit, memorylemit) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($link, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssiiid", $nomi, $masala_sharti, $ball, $qabulqilinganlar, $time_limit, $memorylimit);
        
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "✅ Masala muvaffaqiyatli qo'shildi!";
        } else {
            $error_message = "❌ Xatolik yuz berdi: " . mysqli_error($link);
        }
        
        mysqli_stmt_close($stmt);
    } else {
        $error_message = "❌ So'rov tayyorlanmadi: " . mysqli_error($link);
    }
    
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masala Qo'shish</title>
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
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
        }

        .form-container {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #4facfe;
            box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .submit-btn {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 172, 254, 0.3);
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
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

        .row {
            display: flex;
            gap: 20px;
        }

        .col {
            flex: 1;
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 Masala Qo'shish</h1>
        </div>

        <div class="form-container">
            <?php if (isset($success_message)): ?>
                <div class="message success"><?= $success_message ?></div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="message error"><?= $error_message ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="nomi">📝 Masala nomi</label>
                    <input type="text" id="nomi" name="nomi" required placeholder="Masala nomini kiriting">
                </div>

                <div class="form-group">
                    <label for="masala_sharti">📋 Masala sharti</label>
                    <textarea id="masala_sharti" name="masala_sharti" placeholder="Masala shartini batafsil yozing..."></textarea>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="ball">🏆 Ball</label>
                            <input type="number" id="ball" name="ball" required min="1" placeholder="100">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="qabulqilinganlar">✅ Qabul qilinganlar</label>
                            <input type="number" id="qabulqilinganlar" name="qabulqilinganlar" value="0" required min="0">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="time_limit">⏱️ Vaqt limiti (sekund)</label>
                            <input type="number" id="time_limit" name="time_limit" step="0.01" required min="0.01" placeholder="1.00">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="memorylimit">💾 Xotira limiti (MB)</label>
                            <input type="number" id="memorylimit" name="memorylimit" required min="1" placeholder="256">
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    ➕ Masala Qo'shish
                </button>
            </form>
        </div>
    </div>
</body>
</html>