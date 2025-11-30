<?php
include "db.php";

$problem_id = $_GET['id'] ?? 0;

// problem_tests jadvalidan testlarni olish
$sql = "SELECT * FROM problem_tests01 WHERE problem_id = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $problem_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>


<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Management - Problem Tests</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: slideIn 0.5s ease-out;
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

        .header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 30px;
            text-align: center;
            color: white;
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
                rgba(255, 255, 255, 0.05) 10px,
                rgba(255, 255, 255, 0.05) 20px
            );
            animation: move 20s linear infinite;
        }

        @keyframes move {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 300;
            position: relative;
            z-index: 2;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .header .problem-id {
            font-size: 1.2rem;
            margin-top: 10px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .content {
            padding: 40px;
        }

        .test-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .test-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .test-table td {
            padding: 20px 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .test-table tr:hover td {
            background: #f8f9ff;
            transform: scale(1.01);
        }

        .test-table tr:last-child td {
            border-bottom: none;
        }

        .test-id {
            font-weight: bold;
            color: #667eea;
            font-size: 1.1rem;
        }

        .test-code {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            max-width: 300px;
            max-height: 150px;
            overflow: auto;
            white-space: pre-wrap;
            word-wrap: break-word;
            color: #2d3748;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.06);
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
            font-size: 0.9rem;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
            background: linear-gradient(135deg, #ff5252, #ff7979);
        }

        .add-test-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            background: linear-gradient(135deg, #4ecdc4, #44a08d);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(78, 205, 196, 0.3);
            margin-top: 20px;
        }

        .add-test-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(78, 205, 196, 0.4);
            background: linear-gradient(135deg, #45b7b8, #3d8b85);
        }

        .no-tests {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .no-tests-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.6;
        }

        .no-tests h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #444;
        }

        .no-tests p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .stats-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(240, 147, 251, 0.3);
        }

        .stats-card h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            font-weight: 300;
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .content {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .test-table {
                font-size: 0.9rem;
            }
            
            .test-table th,
            .test-table td {
                padding: 15px 10px;
            }
            
            .test-code {
                max-width: 200px;
                max-height: 100px;
                font-size: 0.8rem;
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧪 Test Management</h1>
            <div class="problem-id">Masala ID:  <strong></strong></div>
        </div>
        
        <div class="content">
            <!-- Stats Card -->
            <div class="stats-card">
                <h3>Jami Testlar soni</h3>
                <div class="stats-number">5</div>
            </div>

            <!-- Tests Table -->
            <table class="test-table">
                 <tr>
        <th>ID</th>
        <th>Input</th>
        <th>Output</th>
        <th>Amallar</th>
    </tr>

   <?php while ($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td class="test-id"><?= $row['id'] ?></td>
    <td>
        <div class="test-code"><?= nl2br(htmlspecialchars($row['input'])) ?></div>
    </td>
    <td>
        <div class="test-code"><?= nl2br(htmlspecialchars($row['output'])) ?></div>
    </td>
    <td>
        <div >
    <a href="edit_test.php?id=<?= $row['id'] ?>&problem_id=<?= $problem_id ?>" 
       style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #00f2fe; text-decoration: none; max-width: 200px;
                max-height: 100px;
                font-size: 0.8rem;
            ">
        ✏️ Tahrirlash
    </a>
    </div>
                </td>

                </tr>
                <tr rowspan="3">
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php else: ?><p>❗ Bu masala uchun testlar topilmadi.</p>  
                                <?php endif;?>
                </tr>
            </table>

            <div style="text-align: center;">
                <a href="add_test.php?problem_id=<?php echo $problem_id?>" class="add-test-btn pulse">
                    ➕ Yangi test qo'shish
                </a>
            </div>
        </div>
    </div>

    <!-- Alternative: No Tests State -->
    <div class="container" style="margin-top: 40px; display: none;" id="no-tests-state">
        <div class="header">
            <h1>🧪 Test Management</h1>
            <div class="problem-id">Masala ID: <strong>456</strong></div>
        </div>
        
        <div class="content">
            <div class="no-tests">
                <div class="no-tests-icon">📝</div>
                <h3>Testlar topilmadi</h3>
                <p>Bu masala uchun hozircha testlar mavjud emas. Birinchi testni qo'shish uchun quyidagi tugmani bosing.</p>
                <a href="add_test.php" class="add-test-btn pulse">
                    ➕ Test qo'shish
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scrolling for any anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Add hover effect to table rows
            const tableRows = document.querySelectorAll('.test-table tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.02)';
                    this.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = 'none';
                });
            });

            // Demo: Toggle between states
            let showNoTests = false;
            setInterval(() => {
                const hasTests = document.querySelector('.container');
                const noTests = document.getElementById('no-tests-state');
                
                if (showNoTests) {
                    hasTests.style.display = 'none';
                    noTests.style.display = 'block';
                } else {
                    hasTests.style.display = 'block';
                    noTests.style.display = 'none';
                }
                showNoTests = !showNoTests;
            }, 10000); // Switch every 10 seconds for demo
        });
    </script>
</body>
</html>