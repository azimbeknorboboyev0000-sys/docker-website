<?php
include_once "ximoya.php"; // Bazaga ulanish

// Sessiyadan foydalanuvchi id sini olish
session_start();
$user_id = $_SESSION['id'] ?? 0;
$problem_id=$_GET['id'];
//echo $user_id .$problem_id;
//exit();
// Agar user_id mavjud bo'lmasa, login sahifasiga yo'naltirish
if ($user_id == 0) {
    header("Location: login.php");
    exit();
}
$query = "SELECT id, last_status, attempts, run_time, last_submitted_at, code FROM user_problem_stats1 WHERE user_id = ? AND problem_id = ?";
$stmt = mysqli_prepare($link, $query);

if (!$stmt) {
    die("Database error: " . mysqli_error($link));
}

mysqli_stmt_bind_param($stmt, "ii", $user_id, $problem_id);
mysqli_stmt_execute($stmt);

// faqat agar mysqlnd mavjud bo‘lsa
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Query error (mysqlnd kerak): " . mysqli_error($link));
}

$total_records = mysqli_num_rows($result);
mysqli_stmt_close($stmt);
function getStatusColor($status) {
    $status = strtolower($status);
    if ($status === 'accepted') {
        return 'green';
    } elseif ($status === 'wrong') {
        return 'red';
    } else {
        return 'gray';
    }
}

?>
<?php mysqli_data_seek($result, 0); // Reset result pointer ?>
                            <?php $row = mysqli_fetch_assoc($result)?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shaxsiy Tarix</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
       
      

      
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(65, 239, 21, 0.04) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .header .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.2);
            padding: 15px 25px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .stat-number {
            font-size: 1.8em;
            font-weight: bold;
            display: block;
        }

        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }

        .content {
            padding: 40px;
        }

        .filters {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-weight: 600;
            color: #374151;
            font-size: 0.9em;
        }

        .filter-group select,
        .filter-group input {
            padding: 10px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.9em;
            transition: all 0.3s ease;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        th {
            padding: 20px 15px;
            text-align: left;
            font-weight: 700;
            color: #1f2937;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e5e7eb;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }

        tr {
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(253, 0, 0, 0.08);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .status-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .status-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .status-info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }

        .method-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.75em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .method-post {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .method-get {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }

        .method-put {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .method-delete {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .method-default {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .view-btn {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9em;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(12, 0, 232, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .view-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .view-btn:active {
            transform: translateY(0);
        }

        .id-badge {
            background: #f3f4f6;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            color: #374151;
            font-family: 'Courier New', monospace;
        }

        .execution-time {
            font-family: 'Courier New', monospace;
            background: #f8fafc;
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            font-weight: 600;
        }

        .datetime {
            color: #6b7280;
            font-size: 0.9em;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .no-data i {
            font-size: 4em;
            margin-bottom: 20px;
            color: #d1d5db;
        }

        .no-data h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #374151;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
            padding: 20px;
        }

        .page-btn {
            padding: 10px 15px;
            border: 2px solid #e5e7eb;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .page-btn:hover,
        .page-btn.active {
            background: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }

        @media (max-width: 768px) {
            .header .stats {
                flex-direction: column;
                gap: 15px;
            }
            
            .filters {
                flex-direction: column;
                align-items: stretch;
            }
            
            .table-container {
                overflow-x: auto;
            }
            
            table {
                min-width: 800px;
            }
            
            .header h1 {
                font-size: 2em;
            }
            
            .content {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .header {
                padding: 20px;
            }
            
            .content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div>
        <?php include_once 'menu3.php'; ?>
    </div>

    <div class="container">
       
        <div class="content">
            <!-- Filters section -->
           
            <div class="table-container">
                <?php if ($total_records > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-flag"></i> Holati</th>
                                <th><i class="fas fa-cog"></i> Urinishlar</th>
                                <th><i class="fas fa-clock"></i> Ishlash vaqti (s)</th>
                                <th><i class="fas fa-tasks"></i> Masala ID</th>
                                <th><i class="fas fa-calendar"></i> Yuborilgan vaqti</th>
                                 
                            </tr>
                            <tr>
                            <td>#<?= htmlspecialchars($row['id']) ?></td>
                            <td><span class="status-<?= getStatusColor($row['last_status']) ?>"><?= htmlspecialchars($row['last_status']) ?></span></td>
                            <td><?= htmlspecialchars($row['attempts']) ?></td>
                            <td><?= htmlspecialchars($row['run_time']) ?>s</td>
                            <td><?= htmlspecialchars($problem_id) ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($row['last_submitted_at'])) ?></td>
                            </tr>
                            <
                            <div style="max-height: 400px; overflow-y: auto; background:#f8f8f8; padding:10px; border-radius:5px; font-family: monospace; white-space: pre-wrap;">
                            <?= htmlspecialchars($row['code']) ?>
                            </div>
                            
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-history"></i>
                        <h3>Hali hech qanday tarix mavjud emas</h3>
                        <p>Birinchi marta kod yuborish orqali o'z tarixingizni boshlang.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

  

</body>
</html>