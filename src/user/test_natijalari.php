<?php
include_once 'db.php';


// 2. SQL so‘rovi – foydalanuvchi va accepted count
$sql = "
    SELECT 
        user_id,
        COUNT(*) AS accepted_count
    FROM 
        user_problem_stats1
    WHERE 
        last_status = 'Accepted'
    GROUP BY 
        user_id
    ORDER BY 
        accepted_count DESC
";

$result = $link->query($sql);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Musobaqa Jadvali</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .header h1 {
            color: white;
            font-size: 2.5em;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
        }

        .header::after {
            content: '🏆';
            position: absolute;
            top: 50%;
            right: 30px;
            transform: translateY(-50%);
            font-size: 3em;
            opacity: 0.3;
        }

        .table-container {
            padding: 30px;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            color: white;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: 1.8em;
            margin-bottom: 5px;
        }

        .stat-card p {
            opacity: 0.9;
            font-size: 0.9em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 1.1em;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        th:first-child {
            text-align: center;
            width: 80px;
        }

        th:last-child {
            text-align: center;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.3s ease;
        }

        tr:hover td {
            background-color: #f8f9ff;
        }

        tr:nth-child(even) {
            background-color: #fafbff;
        }

        .rank {
            text-align: center;
            font-weight: bold;
            font-size: 1.2em;
            color: #667eea;
        }

        .rank-1 {
            color: #ffd700;
            font-size: 1.4em;
        }

        .rank-2 {
            color: #c0c0c0;
            font-size: 1.3em;
        }

        .rank-3 {
            color: #cd7f32;
            font-size: 1.25em;
        }

        .rank-1::before { content: '🥇 '; }
        .rank-2::before { content: '🥈 '; }
        .rank-3::before { content: '🥉 '; }

        .user-id {
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.1em;
        }

        .accepted-count {
            text-align: center;
            font-weight: bold;
            font-size: 1.3em;
            color: #27ae60;
            background: linear-gradient(45deg, #c3ec52 0%, #52c234 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-size: 1.2em;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            margin-left: 10px;
        }

        .badge-top {
            background: linear-gradient(45deg, #ffd700, #ffed4a);
            color: #8b5a00;
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #667eea;
            font-size: 1.2em;
        }

        .loading::after {
            content: '';
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #667eea;
            border-top: 3px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .header h1 {
                font-size: 2em;
            }
            
            .table-container {
                padding: 20px;
            }
            
            th, td {
                padding: 12px 8px;
                font-size: 0.9em;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Musobaqa Jadvali</h1>
        </div>
        <!--
        <div class="table-container">
            <div class="stats-cards">
                <div class="stat-card">
                    <h3 id="totalUsers">150</h3>
                    <p>Jami ishtirokchilar</p>
                </div>
                <div class="stat-card">
                    <h3 id="totalSolutions">1,247</h3>
                    <p>Jami yechimlar</p>
                </div>
                <div class="stat-card">
                    <h3 id="avgSolutions">8.3</h3>
                    <p>O'rtacha yechimlar</p>
                </div>
            </div> -->
             <div class="table-container"></div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foydalanuvchi ID</th>
                        <th>To'g'ri yechimlar soni</th>
                    </tr>
                </thead>
                <tbody>
                 
                  
                    <?php
                    $rank = 1;
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $rankClass = '';
                            if ($rank == 1) $rankClass = 'rank-1';
                            elseif ($rank == 2) $rankClass = 'rank-2';
                            elseif ($rank == 3) $rankClass = 'rank-3';
                            
                            echo "<tr>";
                            echo "<td class='rank " . $rankClass . "'>" . $rank++ . "</td>";
                            echo "<td class='user-id'>" . htmlspecialchars($row['user_id']);
                            if ($rank <= 4) echo " <span class='badge badge-top'>TOP</span>";
                            echo "</td>";
                            echo "<td class='accepted-count'>" . htmlspecialchars($row['accepted_count']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' class='no-data'>Hech qanday ma'lumot topilmadi</td></tr>";
                    }
                    ?>
                   
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
