<?php
include_once "db.php";

// Input validation
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if ($id === false || $id <= 0) {
    die("Invalid ID parameter");
}

$query = "SELECT * FROM foydalanuvchi_tarixi WHERE id = ?";
$stmt = mysqli_prepare($link, $query);

if (!$stmt) {
    die("Database error: " . mysqli_error($link));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Status color mapping
function getStatusColor($status) {
    switch (strtolower($status)) {
        case 'muvaffaqiyatli':
        case 'success':
        case 'bajarildi':
            return 'success';
        case 'xato':
        case 'error':
        case 'xatolik':
            return 'error';
        case 'kutilmoqda':
        case 'pending':
        case 'jarayonda':
            return 'warning';
        default:
            return 'info';
    }
}

// Method color mapping
function getMethodColor($method) {
    switch (strtolower($method)) {
        case 'post':
            return 'method-post';
        case 'get':
            return 'method-get';
        case 'put':
            return 'method-put';
        case 'delete':
            return 'method-delete';
        default:
            return 'method-default';
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foydalanuvchi Tarixi Tafsilotlari</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
  
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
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

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .content {
            padding: 40px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .detail-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #4f46e5;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .detail-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 0%, rgba(79, 70, 229, 0.03) 50%, transparent 100%);
            pointer-events: none;
        }

        .detail-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .detail-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-label i {
            margin-right: 8px;
            color: #4f46e5;
        }

        .detail-value {
            font-size: 1.1em;
            color: #1f2937;
            
            word-break: break-word;
        }

        .code-block {
            background: #1f2937;
            color: #e5e7eb;
            padding: 20px;
            border-radius: 10px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            line-height: 1.6;
            overflow-x: auto;
            border: 1px solid #374151;
            position: relative;
        }

        .code-block::before {
            content: 'CODE';
            position: absolute;
            top: 5px;
            right: 10px;
            font-size: 0.7em;
            color: #9ca3af;
            font-weight: 600;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9em;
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
            padding: 6px 12px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 0.8em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .method-post {
            background: #dcfce7;
            color: #166534;
            border: 2px solid #bbf7d0;
        }

        .method-get {
            background: #dbeafe;
            color: #1e40af;
            border: 2px solid #93c5fd;
        }

        .method-put {
            background: #fef3c7;
            color: #92400e;
            border: 2px solid #fde68a;
        }

        .method-delete {
            background: #fee2e2;
            color: #991b1b;
            border: 2px solid #fca5a5;
        }

        .method-default {
            background: #f3f4f6;
            color: #374151;
            border: 2px solid #d1d5db;
        }

        .not-found {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .not-found i {
            font-size: 4em;
            margin-bottom: 20px;
            color: #d1d5db;
        }

        .not-found h2 {
            font-size: 1.8em;
            margin-bottom: 10px;
            color: #374151;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 20px;
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
        }

        .back-button i {
            margin-right: 8px;
        }

        .execution-time {
            font-family: 'Courier New', monospace;
            background: #f8fafc;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        @media (max-width: 768px) {
            .details-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 2em;
            }
            
            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div>
    <?php include_once 'menu2.php'; ?>
    </div>
    <div class="container">
     
        
        <div class="content">
            <?php if ($row = mysqli_fetch_assoc($result)): ?>
                <div class="details-grid">
                    <div class="detail-card">
                        <div class="detail-label">
                            <i class="fas fa-hashtag"></i>
                            Identifikator
                        </div>
                        <div class="detail-value">
                            <strong>#<?php echo htmlspecialchars($row['id']); ?></strong>
                        </div>
                    </div>

                    <div class="detail-card">
                        <div class="detail-label">
                            <i class="fas fa-flag"></i>
                            Holati
                        </div>
                        <div class="detail-value">
                            <span class="status-badge status-<?php echo getStatusColor($row['holadi']); ?>">
                                <?php echo htmlspecialchars($row['holadi']); ?>
                            </span>
                        </div>
                    </div>

                    <div class="detail-card">
                        <div class="detail-label">
                            <i class="fas fa-cog"></i>
                            Metod
                        </div>
                        <div class="detail-value">
                            <span class="method-badge <?php echo getMethodColor($row['metod']); ?>">
                                <?php echo htmlspecialchars($row['metod']); ?>
                            </span>
                        </div>
                    </div>

                    <div class="detail-card">
                        <div class="detail-label">
                            <i class="fas fa-clock"></i>
                            Ishlash vaqti
                        </div>
                        <div class="detail-value">
                            <span class="execution-time">
                                <?php echo htmlspecialchars($row['ishlash_vaqti']); ?>
                            </span>
                        </div>
                    </div>

                    

                    <div class="detail-card">
                        <div class="detail-label">
                            <i class="fas fa-paper-plane"></i>
                            Yuborilgan vaqt
                        </div>
                        <div class="detail-value">
                            <?php echo htmlspecialchars($row['send_time']); ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($row['code'])): ?>
                    <div class="detail-card" style="grid-column: 1 / -1;">
                        <div class="detail-label">
                            <i class="fas fa-code"></i>
                            Kod
                        </div>
                        <div class="detail-value">
                            <div class="code-block"><?php echo htmlspecialchars($row['code']); ?></div>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="text-align: center; margin-top: 30px;">
                    <a href="javascript:history.back()" class="back-button">
                        <i class="fas fa-arrow-left"></i>
                        Orqaga qaytish
                    </a>
                </div>

            <?php else: ?>
                <div class="not-found">
                    <i class="fas fa-search"></i>
                    <h2>Ma'lumot topilmadi</h2>
                    <p>Kiritilgan ID bo'yicha hech qanday ma'lumot mavjud emas.</p>
                    <a href="javascript:history.back()" class="back-button">
                        <i class="fas fa-arrow-left"></i>
                        Orqaga qaytish
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php mysqli_stmt_close($stmt); ?>
</body>
</html>