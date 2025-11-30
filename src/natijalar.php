<?php
    include_once 'checking.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Natijalar - Results</title>
    <link rel="stylesheet" type="text/css" href="css/natijalar-style.css">
</head>
<body>
    <!-- Fixed Header Navigation -->
    <div class="header">
        <div class="logo-section">
            <a href="index.php"><img src="css/img7.png" alt="Logo" onerror="this.style.display='none'"></a>            
        </div>
        <div class="nav-links">
            <?php include_once 'menu.php'; ?>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Natijalar</h1>
            <p>Foydalanuvchilar natijalari va reytinglari</p>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stat-card">
                <h3>156</h3>
                <p>Jami Foydalanuvchilar</p>
            </div>
            <div class="stat-card">
                <h3>89</h3>
                <p>Faol Ishtirokchilar</p>
            </div>
            <div class="stat-card">
                <h3>12</h3>
                <p>O'quv Joylari</p>
            </div>
            <div class="stat-card">
                <h3>78%</h3>
                <p>Muvaffaqiyat Darajasi</p>
            </div>
        </div>

        <!-- Results Table -->
        <div class="table-container">
            <table>
                  <?php
                    // So‘rov yuborish
                    $boglanish = mysqli_query($link, "SELECT * FROM natija");
                ?>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foydalanuvchi</th>
                        <th>O'qish Joyi</th>
                        <th>Qabul Qilinganlar</th>
                        <th>Reyting</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Sample data - replace with your PHP loop -->
                    <tr align="center">
                        <td colspan="5">Sahifa qayta ishlanmoqda</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Add smooth scrolling and interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to table rows
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px)';
                });
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });

            // Add click effects to rating badges
            const ratings = document.querySelectorAll('.rating');
            ratings.forEach(rating => {
                rating.addEventListener('click', function() {
                    this.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);
                });
            });

            // Add active state to navigation
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-links a');
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.style.transform = 'translateY(-2px)';
                    link.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
                }
            });
        });
    </script>
</body>
</html>