<?php
    include_once 'ximoya.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masalalar - Programming Challenges</title>
    <link rel="stylesheet" type="text/css" href="css/problems-style.css">
</head>
<body>
    <!-- Fixed Header Navigation -->
    <?php include_once 'menu3.php'?>
    <!-- Main Content -->
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Masalalar</h1>
            <p>Masalarni yechish uchun ulardan birini tanlang</p>
        </div>
        <!-- Problems Table -->
        <div class="table-container">
            <table>
                <?php
                    // So‘rov yuborish
                    $boglanish = mysqli_query($link, "SELECT * FROM masala");
                ?>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Masala Nomi</th>
                        <th>Ball</th>
                        <th>Qabul Qilinganlar</th>
                        <th>Harakat</th>
                    </tr>
                </thead>
                <tbody>                    
                    <tr>
                        <td>
                            <?php
                                while ($result = mysqli_fetch_assoc($boglanish)) {
                                    echo "<tr>";
                                    echo "<td>" . $result['id'] . "</td>";
                                    echo "<td>" . $result['nomi'] . "</td>";
                                    echo "<td>" . $result['ball'] . "</td>";
                                    echo "<td>" . $result['qabulqilinganlar'] . "</td>";
                                    echo "<td>" ."<button onclick='showConfirm(" . $result['id'] . ")' class='action-btn'>Yechish</button>" . "</td>";
                                    echo "</tr>";
                                }
                            ?>
                        </td>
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

            // Add click effects to buttons
            const buttons = document.querySelectorAll('.action-btn');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    this.innerHTML = '<span class="loading"></span> Loading...';
                    setTimeout(() => {
                        this.innerHTML = 'Yechish';
                        
                    }, 2000);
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
     <script>
    function showConfirm(id) {
        window.location.href = "masala.php?id="+id;    
    }
  </script>
</body>
</html>