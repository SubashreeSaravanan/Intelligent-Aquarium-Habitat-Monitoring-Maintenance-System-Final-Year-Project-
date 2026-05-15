<?php
include("connection.php");

// Fetch all records from the database
$sql = "SELECT * FROM `4630` ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>History</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Premium Glass Design */
    :root {
        --bg-gradient: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        --card-glass: rgba(255, 255, 255, 0.65);
        --border-glass: rgba(255, 255, 255, 0.4);
        --primary: #0072ff;
        --secondary: #00c6ff;
        --text-dark: #222;
        --row-hover: rgba(0, 114, 255, 0.08);
    }

    body {
        background: var(--bg-gradient);
        font-family: 'Poppins', sans-serif;
        color: var(--text-dark);
        min-height: 100vh;
    }

    /* Header */
    header {
        background: #fff;
        padding: 18px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid var(--border-glass);
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    header h3 {
        margin: 0;
        font-weight: 700;
        background: linear-gradient(90deg,var(--primary),var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    header .btn {
        background: var(--primary);
        color: #fff;
        border-radius: 25px;
        padding: 8px 18px;
        font-weight: 600;
        border: none;
        transition: 0.3s;
    }

    header .btn:hover {
        background: var(--secondary);
        transform: scale(1.05);
    }

    h2 {
        text-align: center;
        margin: 25px 0 15px 0;
        font-weight: 600;
        color: var(--primary);
    }

    /* Table container */
    .table-container {
        background: var(--card-glass);
        border: 1px solid var(--border-glass);
        padding: 20px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        margin: 20px auto;
        backdrop-filter: blur(10px);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    thead th {
        background: var(--primary);
        color: #fff;
        text-align: center;
        padding: 12px;
        font-weight: 600;
        border-radius: 10px;
    }

    tbody td {
        text-align: center;
        padding: 14px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    tbody tr:hover td {
        background: var(--row-hover);
        transition: 0.2s ease-in-out;
        transform: translateY(-2px);
    }

    /* Icon Colors */
    .gyro-icon { color: var(--secondary); }
    .heart-rate-icon { color: #ff1744; }
    .temp-icon { color: #ff9100; }
    .gsr-icon { color: #43a047; }
    .eeg-icon { color: #8e24aa; }
    .time-icon { color: #0072ff; }
    .spo2-icon { color: #00bfa5; }
    .status-icon { color: #ff6f00; }

    /* Status badges */
    .status-badge {
        font-weight: 600;
        border-radius: 12px;
        padding: 5px 12px;
    }

    .status-normal {
        background-color: #d1f7c4;
        color: #2e7d32;
    }

    .status-alert {
        background-color: #ffe0b2;
        color: #e65100;
    }

    .status-critical {
        background-color: #ffcdd2;
        color: #b71c1c;
    }
</style>
</head>
<body>
<header>
    <h3><i class="fas fa-shield-heart"></i> Intelligent  Aquarium</h3>
    <a href="index.php" class="btn"><i class="fas fa-arrow-left"></i> Back</a>
</header>

<h2><i class="fas fa-database"></i> History Records</h2>
<div class="container table-container">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th><i class="fas fa-gyroscope gyro-icon"></i> Temperature</th>
                <th><i class="fas fa-gyroscope gyro-icon"></i> Turbidity Status</th>
                <th><i class="fas fa-gyroscope gyro-icon"></i> Water Level</th>
                <th><i class="fas fa-gyroscope gyro-icon"></i> PH Value</th>
                <!--<th><i class="fas fa-gyroscope gyro-icon"></i> Servo Angle</th>-->
                <th><i class="fas fa-gyroscope gyro-icon"></i> Water State</th>
                <th><i class="fas fa-gyroscope gyro-icon"></i> Filter State</th>
                <th><i class="fas fa-gyroscope gyro-icon"></i> PH State</th>
                <th><i class="fas fa-gyroscope gyro-icon"></i> Temperature State</th>
                <th><i class="fas fa-clock time-icon"></i> Time</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($result) > 0){
                $i = 1;
                while($row = mysqli_fetch_assoc($result)){ 
                   
            ?>
                    <tr>
                        <td><?= $i ?></td>
                        <td><?= $row['value1'] ?></td>
                        <td><?= $row['value2'] ?></td>
                        <td><?= $row['value3'] ?></td>
                        <td><?= $row['value4'] ?></td>
                        <!--<td><?= $row['value5'] ?></td>-->
                        <td><?= $row['value6'] ?></td>
                        <td><?= $row['value7'] ?></td>
                        <td><?= $row['value8'] ?></td>
                        <td><?= $row['value9'] ?></td>
                        <td><?= $row['reading_time'] ?></td>
                    </tr>
            <?php $i++; } } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
