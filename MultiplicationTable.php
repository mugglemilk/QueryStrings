<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>MultiplicationTable</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f8f9fa;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: #fdf0f5;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            min-width: 350px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            margin-top: 20px;
        }
        th, td {
            padding: 12px 16px;
            border: 1px solid #ffb6c1;
        }
        th {
            background: green;
            color: white;
        }
        tr:nth-child(even) {
            background: #fdf0f5;
        }
        tr:hover {
            background: #dfe7fd;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        $selected = isset($_GET['num']) ? (int)$_GET['num'] : 7;
        echo "<h2>ตารางสูตรคูณแม่ $selected</h2>";
        echo "<table>";
        echo "<tr><th>n</th><th>$selected × n</th><th>ผลลัพธ์</th></tr>";
        for ($i = 1; $i <= 12; $i++) {
            echo "<tr>";
            echo "<td>$i</td>";
            echo "<td>$selected × $i</td>";
            echo "<td>" . ($selected * $i) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        ?>
    </div>
</body>
</html>
