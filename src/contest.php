<?php 
    include_once 'checking.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masalalar</title>
    <link rel="stylesheet" type="text/css" href="css/contest-style.css">
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <a href="index.php"><img src="css/img7.png" alt="Logo"></a>
            </div>
            <nav class="nav-menu">
                <?php include_once 'menu.php'; ?>
            </nav>
        </div>
    </div>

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
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>