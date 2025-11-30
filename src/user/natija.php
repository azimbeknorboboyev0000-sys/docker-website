<?php
session_start();
include_once "ximoya.php";  // Sizning autentifikatsiya/kirish himoyangiz

// Jadvalni yangilash uchun funksiya
function updateUserProblemStats($link, $user_id, $problem_id, $natija, $cod = '', $language_version = '', $runTime = null)
 {
    $query = "SELECT attempts FROM user_problem_stats WHERE user_id = ? AND problem_id = ?";
    $stmt = mysqli_prepare($link, $query);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $problem_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_bind_result($stmt, $attempts);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        $attempts++;

        $update = "UPDATE user_problem_stats SET attempts = ?, last_status = ?, last_submitted_at = NOW(), run_time = ? WHERE user_id = ? AND problem_id = ?";
        $stmt = mysqli_prepare($link, $update);
        mysqli_stmt_bind_param($stmt, "issdi", $attempts, $natija,   $runTime, $user_id, $problem_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } else {
        mysqli_stmt_close($stmt);
        $attempts = 1;
        $insert = "INSERT INTO user_problem_stats (user_id, problem_id, attempts, last_status, last_submitted_at, run_time) VALUES (?, ?, ?, ?, NOW(), ?)";
        $stmt = mysqli_prepare($link, $insert);
        mysqli_stmt_bind_param($stmt, "iissd", $user_id, $problem_id, $attempts, $natija, $runTime);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    $insertLog = "INSERT INTO user_problem_stats_masala_uchun (user_id, problem_id, status, run_time, submitted_at) VALUES (?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($link, $insertLog);
    mysqli_stmt_bind_param($stmt, "iisd", $user_id, $problem_id, $natija, $runTime);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

      $insertLog = "INSERT INTO foydalanuvchi_tarixi (user_id, code, send_time, holadi, metod, ishlash_vaqti, masala_id) VALUES (?, ?, NOW(), ?, ?, ?, ?)";
$stmt = mysqli_prepare($link, $insertLog);
mysqli_stmt_bind_param($stmt, "isssdi", $user_id, $cod, $natija, $language_version, $runTime, $problem_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'] ?? '';
    $language_version = $_POST['language_version'] ?? '';
    $problem_id = $_POST['problem_id'] ?? 0;
    $user_id = $_SESSION['id'] ?? null;

    if (!$code || !$language_version || !$problem_id || !$user_id) {
        die("Kod, til, masala ID yoki foydalanuvchi ID yetishmayapti.");
    }

    list($language, $version) = explode('|', $language_version);

    // Testlarni olish
    $query = "SELECT input, output FROM problem_tests WHERE problem_id = ?";
    $stmt = mysqli_prepare($link, $query);
    mysqli_stmt_bind_param($stmt, "i", $problem_id);
    mysqli_stmt_execute($stmt);
    $result_set = mysqli_stmt_get_result($stmt);

    $results = [];
    $all_passed = true;

    while ($row = mysqli_fetch_assoc($result_set)) {
        $test_input = $row['input'];
        $expected_output = trim($row['output']);

        $data = [
            "language" => $language,
            "version" => $version,
            "files" => [["content" => $code]],
            "stdin" => $test_input
        ];

        $ch = curl_init('http://api.sampc.uz/api/v2/execute');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        curl_close($ch);

        $api_result = json_decode($response, true);
        $actual_output = trim($api_result['run']['stdout'] ?? '');
        $stderr = $api_result['run']['stderr'] ?? '';
        $runTime = $api_result['runTime'] ?? null;

        $passed = ($expected_output === $actual_output);

        $results[] = [
            'input' => $test_input,
            'expected' => $expected_output,
            'actual' => $actual_output,
            'error' => $stderr,
            'passed' => $passed,
            'runTime' => $runTime
        ];


        if (!$passed) {
            $all_passed = false;
            break; // Birinchi muvaffaqiyatsiz testda to‘xtash
        }
    }

    mysqli_stmt_close($stmt);

    // Statistika jadvalini yangilash
        $natija = $all_passed ? 'Accepted' : 'Wrong Answer';
       updateUserProblemStats($link, $user_id, $problem_id, $natija, $code, $language_version, $runTime);


} else {
    die("Noto‘g‘ri so‘rov usuli.");
}
$all_passed = array_reduce($results, function($carry, $item) {
    return $carry && $item['passed'];
}, true);


?>



<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeSniper - Test Results</title>
    <style>
        /* Reset and Base Styles */

/* Results Table */
.results-table {
    width: 100%;
    border-collapse: collapse;
    margin: 25px 0;
    font-size: 15px;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
}

.results-table thead tr {
    background: linear-gradient(135deg, #495057 0%, #343a40 100%);
    color: white;
}

.results-table th {
    padding: 18px 15px;
    text-align: left;
    font-weight: 600;
    font-size: 16px;
    border: none;
}

.results-table td {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.results-table tbody tr:nth-child(odd) {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
}

.results-table tbody tr:nth-child(even) {
    background: linear-gradient(135deg, #ffffff 0%, #f1f3f4 100%);
}

.results-table tbody tr:hover {
    background: linear-gradient(135deg, #e3f2fd 0%, #f0f8ff 100%);
    transform: scale(1.01);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.results-table pre {
    background: linear-gradient(135deg, #f1f3f4 0%, #e9ecef 100%);
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 13px;
    border: 1px solid #dee2e6;
    max-width: 200px;
    overflow-x: auto;
}

/* Final Result Section */
.final-result {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 25px;
    border-radius: 12px;
    margin: 25px 0;
    border-left: 5px solid #28a745;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.final-result.success {
    border-left-color: #28a745;
    background: linear-gradient(135deg, #d4edda 0%, #f8f9fa 100%);
}

.final-result.error {
    border-left-color: #dc3545;
    background: linear-gradient(135deg, #f8d7da 0%, #f8f9fa 100%);
}

.final-result p {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #343a40;
}

.final-result small {
    color: #6c757d;
    font-size: 14px;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 35px;
    flex-wrap: wrap;
}

.btn {
    padding: 14px 28px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    color: white;
    font-size: 15px;
    position: relative;
    overflow: hidden;
    text-align: center;
    min-width: 140px;
}

/* Alternating Button Colors */
.action-buttons .btn:nth-child(odd) {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.action-buttons .btn:nth-child(even) {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.btn:active {
    transform: translateY(-1px);
}

/* Loading Animation */
.loading {
    display: inline-block;
    width: 12px;
    height: 12px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 1s ease-in-out infinite;
    margin-right: 8px;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Status Colors */
.status-passed {
    color: #28a745 !important;
    font-weight: 600;
}

.status-failed {
    color: #dc3545 !important;
    font-weight: 600;
}

/* Error Messages */
.error-message {
    color: #dc3545;
    font-weight: bold;
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    padding: 15px;
    border-radius: 8px;
    margin: 15px 0;
    border: 1px solid #f5c6cb;
}

/* Success Messages */
.success-message {
    color: #155724;
    font-weight: bold;
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    padding: 15px;
    border-radius: 8px;
    margin: 15px 0;
    border: 1px solid #c3e6cb;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .main-content {
        max-width: 95%;
        padding: 20px;
    }
    
    .header-content {
        max-width: 95%;
    }
}

@media (max-width: 768px) {
    body {
        padding-top: 120px;
    }
    
    .header-content {
        flex-direction: column;
        gap: 15px;
        padding: 15px;
    }
    
    .nav-menu {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .nav-menu a {
        padding: 10px 16px;
        font-size: 13px;
    }
    
    .sub-nav-links {
        flex-direction: column;
        align-items: center;
    }
    
    .sub-nav-links a {
        width: 200px;
        text-align: center;
    }
    
    .page-title h1 {
        font-size: 28px;
    }
    
    .results-container {
        padding: 20px;
    }
    
    .results-table {
        font-size: 13px;
    }
    
    .results-table th,
    .results-table td {
        padding: 10px 8px;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        max-width: 250px;
    }
}

@media (max-width: 480px) {
    .main-content {
        padding: 15px;
    }
    
    .page-title {
        padding: 25px 15px;
    }
    
    .page-title h1 {
        font-size: 24px;
    }
    
    .results-container {
        padding: 15px;
    }
    
    .results-table {
        font-size: 12px;
    }
    
    .results-table th,
    .results-table td {
        padding: 8px 5px;
    }
    
    .nav-menu a {
        padding: 8px 12px;
        font-size: 12px;
    }
    
    .sub-nav-links a {
        padding: 12px 20px;
        font-size: 14px;
    }
}


::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #28a745, #007bff);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #20c997, #0056b3);
}

/* Fade-in Animation */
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

.results-container,
.page-title,
.sub-nav {
    animation: fadeIn 0.6s ease-out;
}

/* Hover Effects for Interactive Elements */
.results-table tbody tr {
    cursor: pointer;
}

.final-result {
    transition: transform 0.3s ease;
}

.final-result:hover {
    transform: translateY(-2px);
}

/* Focus States for Accessibility */
.btn:focus,
.nav-menu a:focus,
.sub-nav-links a:focus {
    outline: 3px solid rgba(0, 123, 255, 0.3);
    outline-offset: 2px;
}

/* Print Styles */
@media print {
    .header,
    .sub-nav,
    .action-buttons {
        display: none;
    }
    
    body {
        padding-top: 0;
        background: white;
    }
    
    .results-container {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
    </style>
</head>
<body>
    <!-- Fixed Header -->
        

    <div >
         <?php include_once 'menu2.php'; ?>
    </div>
    <!-- Main Content -->
    <div class="main-content">
        <!-- Sub Navigation -->
     

        <!-- Page Title -->
        <div class="page-title">
            <h1>Test Natijalari</h1>
            <p></p>
        </div>
            <?php if (!empty($results)): ?>
        <!-- Test Results -->
        <div class="results-container">
                                <?php
                    $failedIndex = -1;

                    foreach ($results as $i => $res) {
                        // Agar test muvaffaqiyatsiz bo‘lsa, to‘xtatamiz
                        if (!$res['passed']) {
                            $failedIndex = $i + 1; // 1-dan boshlab ko‘rsatish uchun
                            break;
                        }
                    }
                    ?>

          <table class="results-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Status</th>
            <th>Execution Time</th>
        </tr>
    </thead>
    <tbody>
        <?php for ($j = 0; $j < count($results); $j++): 
            $res = $results[$j]; ?>
            <tr>
              <td><p><?= $j + 1 ?>-sinov</p></td>
              <!--   <td><pre><?= htmlspecialchars($res['input']) ?></pre></td>
                <td><pre><?= htmlspecialchars($res['expected']) ?></pre></td>
                <td><pre><?= htmlspecialchars($res['actual']) ?></pre></td>-->
                <td style="color: <?= $res['passed'] ? 'green' : 'red' ?>;">
                    <?= $res['passed'] ? 'Passed' : 'Failed' ?>
                </td>
                <td><pre><?= htmlspecialchars($res['runTime']) ?></pre></td>
            </tr>
            <?php
              $runT= $res['runTime'] ;
              
              
            if (!$res['passed']) break; ?>
        <?php endfor; ?>
    </tbody>
</table>

            <?php if ($failedIndex > 0): ?>
    <p style="color: red; font-weight: bold;">
        ❌ Test #<?= $failedIndex ?> muvaffaqiyatsiz yakunlandi. Yechim to‘xtatildi.
    </p>
<?php endif; ?>


            
            
            <!-- Final Result -->
            <div class="final-result success">
                 <p><strong>Umumiy natija:</strong> <?= $all_passed ? 'BARCHA testlardan o‘tdi ✅' : 'Baʼzi testlar xato ❌' ?></p>
    <?php else: ?>
        <p>Test natijalari topilmadi yoki so‘rov yuborilmadi.</p>
    <?php endif; ?>
                <br>
                <small>Execution time: 0.09s | Memory usage: 2.4MB</small>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="masala.php?id=<?= $_GET['id'] ?? '1' ?>" class="btn">View Problem</a>
                <a href="yuborish.php?id=<?= $_GET['id'] ?? '1' ?>" class="btn">Submit Again</a>
            </div>
        </div>
    </div>

    <script>
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add loading animation for buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (this.href) {
                    this.innerHTML = '<span class="loading"></span> Loading...';
                }
            });
        });

        // Add hover effects for table rows
        document.querySelectorAll('.results-table tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.02)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Mobile menu toggle functionality
        function toggleMobileMenu() {
            const navLinks = document.querySelector('.nav-links');
            navLinks.classList.toggle('mobile-active');
        }

        // Add scroll effect to header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 50) {
                header.style.background = 'linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(241,243,244,0.95) 100%)';
            } else {
                header.style.background = 'linear-gradient(135deg, #ffffff 0%, #f1f3f4 100%)';
            }
        });
    </script>
</body>
</html>
           
   