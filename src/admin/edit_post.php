<?php
include "db.php";

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ Post ID topilmadi!");
}

$id = $_GET['id'];
$sql = "SELECT * FROM posts WHERE id = ?";
$stmt = mysqli_prepare($link, $sql);

if (!$stmt) {
    die("❌ So'rov tayyorlanmadi: " . mysqli_error($link));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("❌ Post topilmadi!");
}

mysqli_stmt_close($stmt);
mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Tahrirlash</title>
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
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .post-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            margin-top: 15px;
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

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            outline: none;
            border-color: #ff6b6b;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
        }

        textarea {
            height: 200px;
            resize: vertical;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 15px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            flex: 1;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 107, 107, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-col {
            flex: 1;
        }

        .char-counter {
            font-size: 12px;
            color: #6c757d;
            text-align: right;
            margin-top: 5px;
        }

        .required {
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
            }

            .form-container {
                padding: 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Post Tahrirlash</h1>
            <div class="post-info">
                <strong>Post ID:</strong> <?= $row['id'] ?> |
                <strong>Yaratilgan:</strong>
                <?= isset($row['created_at']) ? date('d.m.Y H:i', strtotime($row['created_at'])) : 'Noma\'lum' ?>
            </div>
        </div>

        <div class="form-container">
            <form action="update_post.php" method="POST" id="editForm">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                <div class="form-group">
                    <label for="title">📝 Sarlavha <span class="required">*</span></label>
                    <input type="text" id="title" name="title" value="<?= htmlspecialchars($row['title']) ?>" required
                        maxlength="200" placeholder="Post sarlavhasini kiriting">
                    <div class="char-counter">
                        <span id="titleCounter">0</span>/200 belgi
                    </div>
                </div>

                <div class="form-group">
                    <label for="content">📄 Kontent</label>
                    <textarea id="content" name="content"
                        placeholder="Post kontentini kiriting..."><?= htmlspecialchars($row['content']) ?></textarea>
                    <div class="char-counter">
                        <span id="contentCounter">0</span> belgi
                    </div>
                </div>
                <input type="hidden" id="user_id" name="user_id" value="<?= $row['user_id'] ?>">

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        💾 Saqlash
                    </button>
                    <a href="javascript:history.back()" class="btn btn-secondary">
                        ❌ Bekor qilish
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Character counter for title
        const titleInput = document.getElementById('title');
        const titleCounter = document.getElementById('titleCounter');

        function updateTitleCounter() {
            titleCounter.textContent = titleInput.value.length;
        }

        titleInput.addEventListener('input', updateTitleCounter);
        updateTitleCounter(); // Initial count

        // Character counter for content
        const contentInput = document.getElementById('content');
        const contentCounter = document.getElementById('contentCounter');

        function updateContentCounter() {
            contentCounter.textContent = contentInput.value.length;
        }

        contentInput.addEventListener('input', updateContentCounter);
        updateContentCounter(); // Initial count

        // Form validation
        document.getElementById('editForm').addEventListener('submit', function (e) {
            const title = titleInput.value.trim();
            const userId = document.getElementById('user_id').value;

            if (!title) {
                alert('Sarlavha kiritish majburiy!');
                e.preventDefault();
                titleInput.focus();
                return;
            }

            if (!userId || userId < 1) {
                alert('To\'g\'ri foydalanuvchi ID kiritish majburiy!');
                e.preventDefault();
                document.getElementById('user_id').focus();
                return;
            }

            // Confirm before submitting
            if (!confirm('Haqiqatan ham o\'zgarishlarni saqlashni xohlaysizmi?')) {
                e.preventDefault();
            }
        });
    </script>
</body>

</html>