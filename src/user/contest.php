<?php 
    include_once 'ximoya.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masalalar</title>
<body>
    <?php include_once 'menu3.php'?>
    <div class="main-content">
        <h1 class="page-title">Musobaqalar</h1>
        
        <div class="table-container">
            <?php
            // So'rov yuborish
            $boglanish = mysqli_query($link, "SELECT * FROM contest");
            ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Musobaqa Nomi</th>
                        <th>Boshlash Vaqti</th>
                        <th>Davomiyligi</th>
                        <th>Kerish</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($result = mysqli_fetch_assoc($boglanish)) {
                        echo "<tr>";
                        echo "<td class='contest-id'>" . htmlspecialchars($result['id']) . "</td>";
                        echo "<td class='contest-name'>" . htmlspecialchars($result['nomi']) . "</td>";
                        echo "<td class='contest-time'>" . htmlspecialchars($result['vaqti']) . "</td>";
                        echo "<td class='contest-duration'>" . htmlspecialchars($result['davomiyligi']) . "</td>";
                         echo "<td>" ."<button onclick='showConfirm(" . $result['id'] . ")' class='action-btn'>Yechish</button>" . "</td>";
                        echo "</tr>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
     <script>
        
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
    function showConfirm(id) {
       // window.location.href = "contest/contest_test.php?id="+id;    
        window.location.href = "contest/contest_test.php";    
    }
  </script>
</body>
</html>