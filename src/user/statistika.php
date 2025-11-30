<?php
session_start();
include_once "db.php";
?>

<?php
// Hozirgi foydalanuvchini olish
$user_id = $_SESSION['id'] ?? null;
$problem_id = $_GET['id'] ?? null;
echo $problem_id;

if (!$user_id || !$problem_id) {
    die("Foydalanuvchi yoki masala ID topilmadi.");
}

$query = "SELECT status, run_time, submitted_at FROM user_problem_stats_masala_uchun 
          WHERE user_id = ? AND problem_id = ? 
          ORDER BY submitted_at DESC";

$stmt = mysqli_prepare($link, $query);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $problem_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);



if ($counter === 1) {
    echo "<tr><td colspan='4'>Hali natijalar yo‘q</td></tr>";
}

echo "</table>";

mysqli_stmt_close($stmt);

?>



<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeSniper - Masala Statistikasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
.results-table {
    width: 100%;
    border-collapse: collapse;
    font-family: Arial, sans-serif;
}

.results-table th, .results-table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center;
}

.results-table th {
    background-color: #f2f2f2;
    font-weight: bold;
}

.status-passed {
    color: green;
    font-weight: bold;
}

.status-failed {
    color: red;
    font-weight: bold;
}
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding-top: 80px;
        }

        /* Fixed Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            height: 70px;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-section img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(45deg, #28a745, #17a2b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links a {
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            color: #495057;
            position: relative;
        }

        .nav-links a:hover {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
            transform: translateY(-1px);
        }

        .logout-btn {
            background: linear-gradient(45deg, #dc3545, #c82333) !important;
            color: white !important;
            margin-left: 8px;
        }

        .logout-btn:hover {
            background: linear-gradient(45deg, #c82333, #bd2130) !important;
            transform: translateY(-1px);
        }

        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #343a40;
            margin-bottom: 30px;
            text-align: center;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Sub Navigation */
        .sub-nav {
            background: linear-gradient(135deg, #ffffff 0%, #f1f3f4 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .sub-nav-links {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .sub-nav-links a {
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: #6c757d;
            border: 2px solid transparent;
        }

        .sub-nav-links a:nth-child(1) {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border-color: #28a745;
        }

        .sub-nav-links a:nth-child(2) {
            background: linear-gradient(45deg, #17a2b8, #20c997);
            color: white;
            border-color: #17a2b8;
        }

        .sub-nav-links a:nth-child(3) {
            background: linear-gradient(45deg, #28a745, #17a2b8);
            color: white;
            border-color: #28a745;
        }

        .sub-nav-links a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Results Section */
        .results-section {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .results-section h3 {
            color: #343a40;
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: 600;
            text-align: center;
        }

        /* Table Styling */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .results-table th {
            background: linear-gradient(45deg, #28a745, #17a2b8);
            color: white;
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 16px;
        }

        .results-table td {
            padding: 16px;
            border-bottom: 1px solid #e9ecef;
            font-size: 14px;
        }

        .results-table tr:nth-child(even) {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        }

        .results-table tr:hover {
            background: linear-gradient(135deg, #e3f2fd 0%, #f0f8ff 100%);
            transform: scale(1.01);
            transition: all 0.3s ease;
        }

        .status-passed {
            color: #28a745;
            font-weight: 600;
            background: rgba(40, 167, 69, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
        }

        .status-failed {
            color: #dc3545;
            font-weight: 600;
            background: rgba(220, 53, 69, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
        }

        .no-results {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 40px;
            background: linear-gradient(135deg, #f1f3f4 0%, #ffffff 100%);
        }

        /* Info Card */
        .info-card {
            background: linear-gradient(135deg, #e8f5e8 0%, #f0f8ff 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }

        .problem-id {
            font-size: 18px;
            font-weight: 600;
            color: #17a2b8;
            text-align: center;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                height: auto;
                padding: 15px;
                gap: 15px;
            }

            body {
                padding-top: 120px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .sub-nav-links {
                flex-direction: column;
                align-items: center;
            }

            .page-title {
                font-size: 24px;
            }

            .results-table {
                font-size: 12px;
            }

            .results-table th,
            .results-table td {
                padding: 10px 8px;
            }
        }

        /* Animation for loading */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .results-section {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>
<body>
    <!-- Fixed Header -->
     <div >
         <?php include_once 'menu2.php'; ?>
    </div>

        <!-- Problem ID Info -->
        <div class="info-card">
            <div class="problem-id">Masala ID: 1</div>
        </div>

        <!-- Results Section -->
        <div class="results-section">
            <h3>Yuborilgan natijalar tarixi</h3>
            
          <table class="results-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Status</th>
            <th>Run Time</th>
            <th>Submitted At</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $counter = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $statusClass = $row['status'] === 'Accepted' ? 'status-passed' : 'status-failed';
            echo "<tr>";
            echo "<td>{$counter}</td>";
            echo "<td><span class='{$statusClass}'>{$row['status']}</span></td>";
            echo "<td>{$row['run_time']}s</td>";
            echo "<td>{$row['submitted_at']}</td>";
            echo "</tr>";
            $counter++;
        }
        ?>
    </tbody>
</table>

        </div>
    </div>
</body>
</html>

<?php /*bu umumiy statistika 
include 'db.php'; // Ulanishni chaqiramiz

// Ma'lumotlarni tanlash
$a= $_GET['id'] ?? null;
echo $a.$a.$problem_id;
$query = "SELECT * FROM user_problem_stats WHERE id = '$a' ORDER BY id ASC";

$result = mysqli_query($link, $query);

// Jadval boshlanishi
?>
<h1>statistka malumotlari</h1>
<?php
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr>
        <th>ID</th>
        <th>User ID</th>
        <th>Problem ID</th>
        <th>Attempts</th>
        <th>Last Status</th>
        <th>Last Submitted At</th>
        <th>Run Time</th>
      </tr>";

// Har bir qatordagi ma'lumotni chiqarish
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['user_id']}</td>
            <td>{$row['problem_id']}</td>
            <td>{$row['attempts']}</td>
            <td>{$row['last_status']}</td>
            <td>{$row['last_submitted_at']}</td>
            <td>{$row['run_time']}</td>
          </tr>";
}

echo "</table>";
?>
sadfasfasd
<?php
include 'db.php'; // Ulanishni chaqiramiz

// Ma'lumotlarni tanlash
$query = "SELECT * FROM user_problem_stats ORDER BY id ASC";
$result = mysqli_query($link, $query);

// Jadval boshlanishi
*/
?>




<?php
/*  bu cod foydaluvchi tarixini kursatidi
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr>
        <th>ID</th>
        <th>foydalnuvchi id</th>
        <th>Masala ID</th>
        <th>Status</th>
        <th>Ishlash vaqti</th>
        <th>Oxirgi ishlangan vaqti</th>
        
      </tr>";

// Har bir qatordagi ma'lumotni chiqarish
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['user_id']}</td>
            <td>{$row['problem_id']}</td>
            <td>{$row['last_status']}</td>
            <td>{$row['run_time']}</td>
            <td>{$row['last_submitted_at']}</td>
          
            
          </tr>";
}

echo "</table>";
*/
?>

