<?php 
    include_once 'ximoya.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masalalar</title>
    <link rel="stylesheet" type="text/css" href="css/problems-style.css">
<body>
    <?php include_once 'menu3.php'?>
    <div class="main-content">
        <h1 class="page-title">Musobaqa masalari</h1>
        
        <div class="table-container">
            <?php
            // So'rov yuborish
            $boglanish = mysqli_query($link, "SELECT * FROM contest_test");
            ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Masala Nomi</th>
                        <th>Xotira Hajmi</th>
                        <th>Ball</th>
                        <th>Harakat</th>
                        <th>Natija</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($result = mysqli_fetch_assoc($boglanish)) {
                        echo "<tr>";
                        echo "<td class='contest-id'>" . htmlspecialchars($result['id']) . "</td>";
                        echo "<td class='contest-name'>" . htmlspecialchars($result['nomi']) . "</td>";
                        echo "<td class='contest-time'>" . htmlspecialchars($result['xotira_hajmi']) . "</td>";
                        echo "<td class='contest-duration'>" . htmlspecialchars($result['ball']) . "</td>";
                        echo "<td>" ."<button onclick='showConfirm(" . $result['id'] . ")' class='action-btn'>Yechish</button>" . "</td>";
                       
                             
                            $holat=htmlspecialchars( "Amalni ko'rish");
                           
                        
                         echo  "<td>"  ?>
                         <form action="kurish.php" method="get" style="margin: 0;">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars($result['id']) ?>">
                                            <button type="submit" class="view-btn">
                                                <i class="fas fa-eye"></i>
                                                <?php echo $holat ; ?>
                                            </button>
                                        </form></td><?php
                        ;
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
        window.location.href = "masala.php?id="+id;    
    }
  </script>
</body>
</html>