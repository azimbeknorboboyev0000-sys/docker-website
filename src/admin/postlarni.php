<?php
include "db.php";

// Ma'lumotlarni olish
$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postlar ro'yxati</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: slideIn 0.6s ease-out;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h2 {
            font-size: 32px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .add-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .add-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .table-container {
            padding: 30px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        tr:hover {
            background: #f8f9fa;
            transition: all 0.3s ease;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .id-cell {
            font-weight: bold;
            color: #667eea;
            text-align: center;
            width: 60px;
        }

        .title-cell {
            font-weight: 600;
            color: #333;
            max-width: 200px;
        }

        .content-cell {
            color: #666;
            line-height: 1.5;
            max-width: 300px;
        }

        .date-cell {
            color: #888;
            font-size: 14px;
            white-space: nowrap;
        }

        .user-cell {
            text-align: center;
            color: #667eea;
            font-weight: 600;
        }

        .actions-cell {
            white-space: nowrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-right: 5px;
        }

        .edit-btn {
            background: #28a745;
            color: white;
        }

        .edit-btn:hover {
            background: #218838;
            transform: translateY(-1px);
        }

        .delete-btn {
            background: #dc3545;
            color: white;
        }

        .delete-btn:hover {
            background: #c82333;
            transform: translateY(-1px);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            color: #333;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }

            .header {
                padding: 20px;
            }

            .header h2 {
                font-size: 24px;
            }

            .table-container {
                padding: 20px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 12px 8px;
            }

            .action-btn {
                padding: 6px 8px;
                font-size: 11px;
                margin-bottom: 5px;
                display: block;
                text-align: center;
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            background: #e9ecef;
            border-radius: 12px;
            font-size: 12px;
            color: #495057;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📋 Postlar ro'yxati</h2>
            <a href="insert_post01.php" class="add-btn">➕ Yangi post qo'shish</a>
        </div>

        <div class="table-container">
            <?php
            // Sample data for demonstration
            $samplePosts =$result;
            ?>

            <?php if (!empty($samplePosts)): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Sarlavha</th>
                    <th>Kontent</th>
                    <th>Yaratilgan sana</th>
                    <th>Foydalanuvchi</th>
                    <th>Amallar</th>
                </tr>

                <?php foreach ($samplePosts as $row): ?>
                <tr>
                    <td class="id-cell"><?= $row['id'] ?></td>
                    <td class="title-cell"><?= htmlspecialchars($row['title']) ?></td>
                    <td class="content-cell"><?= nl2br(htmlspecialchars(substr($row['content'], 0, 100))) ?>...</td>
                    <td class="date-cell"><?= date('d.m.Y H:i', strtotime($row['created_at'])) ?></td>
                    <td class="user-cell">
                        <span class="badge">ID: <?= $row['user_id'] ?></span>
                    </td>
                    <td class="actions-cell">
                        <a href="edit_post.php?id=<?= $row['id'] ?>" class="action-btn edit-btn">✏️ Tahrirlash</a>
                        <a href="delete_post.php?id=<?= $row['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Rostdan ham o\'chirmoqchimisiz?')">🗑 O'chirish</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <h3>Hozircha postlar yo'q</h3>
                <p>Birinchi postingizni yaratish uchun yuqoridagi tugmani bosing.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Confirm delete functionality
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('Rostdan ham bu postni o\'chirmoqchimisiz?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>