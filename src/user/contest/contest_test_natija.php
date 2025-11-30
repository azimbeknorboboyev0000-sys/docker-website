<?php 
include_once 'db.php';

// SQL so'rov yuboriladi
$user_jadval = mysqli_query($link, "SELECT * FROM user_problem_stats1");
?>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Problem ID</th>
            <th>Attempts</th>
            <th>Last Status</th>
            <th>Last Submitted</th>
            <th>Run Time</th>
            <th>Run Time</th>
        </tr>
    </thead>
    <tbody>
        <?php
        while ($row = mysqli_fetch_assoc($user_jadval)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['problem_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['attempts']) . "</td>";
            echo "<td>" . htmlspecialchars($row['last_status']) . "</td>";
            echo "<td>" . htmlspecialchars($row['last_submitted_at']) . "</td>";
            echo "<td>" . htmlspecialchars($row['run_time']) . "</td>";
            while ($row = mysqli_fetch_assoc($user_jadval)) {
               if (isset($row['problem_id']) && isset($row['user_id']) && $row['user_id']==$user_id ) {
                  if($row['last_status']== "Accepted" ){
                  $natija_user++ ;
                    
                  } 

               }         
            }  ;
             echo "<td>"  .$natija_user ."dsd" . "</td>";
            echo "</tr>";
        }
echo $a;        ?>
    </tbody>
</table>

