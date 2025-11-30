<?php
include "db.php";

// Barcha masalalarni olish
$sql = "SELECT * FROM masala01 ORDER BY id DESC";
$result = mysqli_query($link, $sql);
?>
    
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masalalar ro'yxati</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .add-btn {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(76, 175, 80, 0.3);
        }

        .add-btn:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.4);
        }

        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            padding: 18px 12px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #e9ecef;
            font-size: 14px;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #e9ecef;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f8f9fa;
            transition: background-color 0.2s ease;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            background: #e3f2fd;
            color: #1976d2;
        }

        .points {
            font-weight: 600;
            color: #2e7d32;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-edit {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .btn-edit:hover {
            background: #ffeaa7;
        }

        .btn-delete {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .btn-delete:hover {
            background: #f5c6cb;
        }

        .btn-test {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .btn-test:hover {
            background: #bee5eb;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state h3 {
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header h1 {
                font-size: 1.8rem;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 12px 8px;
            }
            
            .actions {
                flex-direction: column;
                gap: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📘 Masalalar ro'yxati</h1>
            <button class="add-btn" >
               <a href="insert_contest_uchun.php"> ➕ Yangi masala qo'shish</a>
            </button>
        </div>

        <div class="table-container">
            <table id="problemsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nomi</th>
                        <th>Sharti</th>
                        <th>Ball</th>
                        <th>Qabul qilinganlar</th>
                        <th>Time Limit (s)</th>
                        <th>Memory Limit (MB)</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody id="problemsBody">
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['nomi']) ?></td>
        <td><?= nl2br(htmlspecialchars(substr($row['masala_sharti'], 0, 100))) ?>...</td>
        <td><?= $row['ball'] ?></td>
        <td><?= $row['qabulqilinganlar'] ?></td>
        <td><?= $row['time_limit'] ?></td>
        <td><?= $row['memorylimit'] ?></td>
        <td><div class="actions">
    <a class="btn btn-edit" href="edit_masala.php?id=<?= $row['id'] ?>">✏️ Tahrirlash</a> 
    <a class="btn btn-delete" href="delete_masala.php?id=<?= $row['id'] ?>" onclick="return confirm('Masalani o‘chirilsinmi?')">🗑 O‘chirish</a> 
    <a class="btn btn-test" href="testqush.php?id=<?= $row['id'] ?>">🧪 Testlar</a>
       </div></td>
    </tr>
    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
      

        function editProblem(id) {
            alert(`Masala ${id} tahrirlanmoqda...`);
        }

        function deleteProblem(id) {
            if (confirm('Rostdan ham bu masalani o\'chirmoqchimisiz?')) {
                alert(`Masala ${id} o\'chirildi!`);
                // Here you would actually remove the row from the table
            }
        }

        function viewTests(id) {
            alert(`Masala ${id} testlari ko\'rsatilmoqda...`);
        }

        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('click', function(e) {
                    if (!e.target.closest('button')) {
                        this.style.backgroundColor = '#e3f2fd';
                        setTimeout(() => {
                            this.style.backgroundColor = '';
                        }, 200);
                    }
                });
            });
        });
    </script>
</body>
</html>