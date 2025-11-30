<?php
    include_once 'checking.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masalani Ishlash - Natijalar</title>
    <link rel="stylesheet" href="css/statistika.css">
</head>
<body>
    <!-- Fixed Header -->
    <div class="header">
        <div class="header-content">
            <div class="logo-section">
                <img src="css/img7.png" alt="Logo" onerror="this.style.display='none'">
                <div class="logo-text">CodeSniper</div>
            </div>
            <div class="nav-links">
                <a href="index.php">Bosh Sahifa</a>
                <a href="maslalar.php">Masalalar</a>
                <a href="contest.php">Contest</a>
                <a href="natijalar.php">Natijalar</a>
                <a href="logout.php" class="logout-btn">Chiqish</a>
            </div>
        </div>
    </div>

 
    <div class="main-content">
    
        <h1 class="page-title">Masalani Ishlashingiz Mumkin</h1>

  
        <div class="sub-nav">
            <div class="sub-nav-links">
                <a href="masala.php">Masala</a>
                <a href="yuborish.php">Yuborish</a>
                <a href="statistika.php">Statistika</a>
            </div>
        </div>

        
        <div class="table-container">
            <h2 class="table-title">Natijalar Jadvali</h2>
            <table class="results-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Yuborilgan vaqtii</th>
                        <th>Foydalanuvchi</th>
                        <th>Masala</th>
                        <th>	Til</th>
                        <th>Holati</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    
                    <tr>
                        <td><strong>001</strong></td>
                        <td>Matematik Masala</td>
                        <td><span class="score">95</span></td>
                        <td><span class="status-badge status-accepted">Qabul</span></td>
                        <td>3 marta</td>
                        <td>
                            <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                Berilgan sonlarning yig'indisini toping...
                            </div>
                        </td>
                        <td>
                            <a href="#" class="action-btn btn-view">Ko'rish</a>
                            <a href="#" class="action-btn btn-edit">Tahrirlash</a>
                        </td>
                    </tr>
                    

                  
                    <?php
                    $boglanish = mysqli_query($link, "SELECT * FROM statistika ");
                    while($result = mysqli_fetch_assoc($boglanish)) {
                        echo "<tr>";
                        echo "<td><strong>" . htmlspecialchars($result['id']) . "</strong></td>";
                        echo "<td>" . htmlspecialchars($result['vaqt']) . "</td>";
                        echo "<td><span class='score'>" . htmlspecialchars($result['foydalanuvchi']) . "</span></td>";
                        echo "<td><span class='status-badge status-accepted'>" . htmlspecialchars($result['masala']) . "</span></td>";
                        echo "<td>" . htmlspecialchars($result['til']) . "</td>";
                        echo "<td><div style='max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;'>" . htmlspecialchars($result['masala_sharti']) . "</div></td>";
                        echo "<td><a href='#' class='action-btn btn-view'>Ko'rish</a><a href='#' class='action-btn btn-edit'>Tahrirlash</a></td>";
                        echo "</tr>";
                    }
                    ?>
                     
                   
                </tbody>
            </table>

            <!-- Empty State (show when no data) -->
            <!--
            <div class="empty-state" style="display: none;">
                <div class="empty-icon">📊</div>
                <h3>Hech qanday natija topilmadi</h3>
                <p>Hali hech qanday masala yechilmagan yoki natijalar yuklanmagan.</p>
            </div>
            -->
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add loading state to action buttons
            document.querySelectorAll('.action-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const originalText = this.textContent;
                    this.innerHTML = '<span class="loading"></span>';
                    this.style.pointerEvents = 'none';
                    
                    // Simulate loading (remove this in production)
                    setTimeout(() => {
                        this.textContent = originalText;
                        this.style.pointerEvents = 'auto';
                    }, 1500);
                });
            });

            // Add ripple effect to buttons
            document.querySelectorAll('.action-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.style.position = 'absolute';
                    ripple.style.borderRadius = '50%';
                    ripple.style.background = 'rgba(255, 255, 255, 0.6)';
                    ripple.style.transform = 'scale(0)';
                    ripple.style.animation = 'ripple-animation 0.6s linear';
                    ripple.style.pointerEvents = 'none';
                    
                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Table row hover effect enhancement
            const tableRows = document.querySelectorAll('.results-table tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>

    <style>
        /* Additional ripple animation */
        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* Smooth transitions for all interactive elements */
        * {
            transition: all 0.3s ease;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #2563eb, #059669);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #1d4ed8, #047857);
        }
    </style>
</body>
</html>