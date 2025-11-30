<?php
session_start();
include_once "ximoya.php";  // Sizning autentifikatsiya/kirish himoyangiz
include_once "db.php";      // DB ulanish faylingiz

// Jadvalni yangilash uchun funksiya
function updateUserProblemStats($link, $user_id, $problem_id, $natija, $run_time = null) {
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
        mysqli_stmt_bind_param($stmt, "issdi", $attempts, $natija, $run_time, $user_id, $problem_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } else {
        mysqli_stmt_close($stmt);
        $attempts = 1;
        $insert = "INSERT INTO user_problem_stats (user_id, problem_id, attempts, last_status, last_submitted_at, run_time) VALUES (?, ?, ?, ?, NOW(), ?)";
        $stmt = mysqli_prepare($link, $insert);
        mysqli_stmt_bind_param($stmt, "iissd", $user_id, $problem_id, $attempts, $natija, $run_time);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    // ✅ Qo‘shimcha jadvalga yozish
    $insertLog = "INSERT INTO user_problem_stats_masala_uchun (user_id, problem_id, status, run_time, submitted_at) VALUES (?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($link, $insertLog);
    mysqli_stmt_bind_param($stmt, "iisd", $user_id, $problem_id, $natija, $run_time);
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
    updateUserProblemStats($link, $user_id, $problem_id, $natija);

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
 
</head>
<body>
    <!-- Fixed Header -->


     <div class="header">
        <div class="header-content">
            <div class="logo">
                <a href="index.php"><img src="css/img7.png" alt="Logo"></a>
            </div>
            <nav class="nav-menu">
                            <a href="index.php">Bosh Sahifa</a>
                <a href="maslalar.php">Masalalar</a>
                <a href="contest.php">Contest</a>
                <a href="natijalar.php">Natijalar</a>
                <a href="loginni_uzgartirish.php">parolni uzgartirish</a>
                <?
                    if(isset($_SESSION['rol'])){
                ?>
                <a href="../logout.php" class="logout-btn">Chiqish</a>
                <?
                    }
                    else{
                        ?>
                <a href="login.php">Kirish</a>
                        <?
                    }
                ?>
            </nav>
        </div>
    </div>
    <!-- Main Content -->
    <div class="main-content">
        <!-- Sub Navigation -->
        <div class="sub-nav">
            <div class="sub-nav-links">
                <a href="masala.php?id=<?= $_GET['id'] ?? '1' ?>">Masala</a>
                <a href="yuborish.php?id=<?= $_GET['id'] ?? '1' ?>">Yuborish</a>
                <a href="statistika.php?id=<?= $_GET['id'] ?? '1' ?>">Statistika</a>
            </div>
        </div>

        <!-- Page Title -->
        <div class="page-title">
            <h1>Test Results</h1>
            <p>Comprehensive analysis of your code execution</p>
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
            <?php if (!$res['passed']) break; ?>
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
           
   