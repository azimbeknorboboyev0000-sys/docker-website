<?php
    include_once 'ximoya.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masalani Ishlash - Natijalar</title>
    
</head>
<body>
    <!-- Fixed Header -->
    <div >
         <?php include_once 'menu3.php'; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Title -->
        

        <!-- Results Table -->
        <div class="table-container">
            <?php
                // So‘rov yuborish
                $id = htmlspecialchars($_GET['id']);
                $sql = mysqli_query($link, "SELECT * FROM contest_test");
            ?>
            <?php
                $result = mysqli_fetch_assoc($sql);
                if($result['id']>0){
                    ?>
                    <table>
                        <tr>
                            <th>Masala Sharti</th>
                            <th><?=$result['masala sharti']?></th>
                        </tr>
                        <tr>
                            <th>ID</th>
                            <th><?=$result['id']?></th>
                        </tr>
                        <tr>
                            <th>Masala nomi</th>
                            <th><?=$result['nomi']?></th>
                        </tr>
                        <tr>
                            <th>Time Limit</th>
                            <th><?=$result['xotira_hajmi']?></th>
                        </tr>
                        <tr>
                            <th>Ball</th>
                            <th><?=$result['ball']?></th>
                        </tr>
                    </table>
                  
                    <?
                }
                else{
                    ?>
                    <h1 style="color: red;">Masala topilmadi!</h1>
                    <?
                }
            ?>
        </div>
       <div class="sub-nav" >
            <div class="nav-links" >
                <a href="yuborish.php?id=<?= $_GET['id'] ?? '1' ?>">Yuborish</a>
               
                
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