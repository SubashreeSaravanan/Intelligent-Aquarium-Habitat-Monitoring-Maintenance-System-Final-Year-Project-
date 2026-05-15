<?php
include("connection.php");

// Fetch the last row
$sql = "SELECT * FROM `4630` ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$value1 = $row["value1"]; 
$value2 = $row["value2"]; 
$value3 = $row["value3"]; 
$value4 = $row["value4"]; 
$value5 = $row["value5"]; 
$value6 = $row["value6"]; 
$value7 = $row["value7"]; 
$value8 = $row["value8"]; 
$value9 = $row["value9"]; 
$value10 = $row["value10"]; 
$reading_time = $row["reading_time"];

if($value7 == 1) {
    $value7 = "ON";
}else{
    $value7 = "OFF";
}

if($value6 == 1){
    $value6 = "Filter pump ON";
}else{
    $value6 = "Filter pump OFF";
}

if($value5 == 1){
    $value5 = "Valve ON";
}else{
    $value5 = "Valve OFF";
}

if($value8 == 1){
    $value8 = "Heater and Cooler ON";
}else{
    $value8 = "Heater and Cooler OFF";
}

if($value10 == 0){
    $value10 = "Day";
}else{
    $value10 = "Night";
}

if(isset($_POST["day"])){
    $a=array("mode"=>"DAY");
    file_put_contents("light.json", json_encode($a));
}

if(isset($_POST["night"])){
    $a=array("mode"=>"NIGHT");
    file_put_contents("light.json", json_encode($a));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <meta http-equiv="refresh" content="3">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    :root {
      --primary: #6366f1;
      --secondary: #8b5cf6;
      --dark: #1e293b;
      --gray: #64748b;
      --danger: #ef4444;
      --light: #f8fafc;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: var(--dark);
      min-height: 100vh;
      overflow-x: hidden;
    }
    .dashboard-wrapper { min-height: 100vh; padding: 20px; }
    header {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      color: var(--primary);
      padding: 20px 30px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      border: 1px solid rgba(255,255,255,0.2);
    }
    .logo { display: flex; align-items: center; gap: 15px; }
    .logo-icon {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      width: 50px; height: 50px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      color: white; font-size: 1.5rem;
      box-shadow: 0 4px 10px rgba(99,102,241,0.3);
    }
    .logo-text h1 {
      font-weight: 700; font-size: 1.8rem; margin: 0;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .btn-primary-custom {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white; font-weight: 600; border-radius: 12px;
      padding: 12px 24px; border: none;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(99,102,241,0.3);
      display: flex; align-items: center; gap: 8px;
    }
    .btn-primary-custom:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(99,102,241,0.4);
      color:white;
    }
    .metrics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }
    .metric-card {
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      position: relative;
      overflow: hidden;
      border: 1px solid rgba(255,255,255,0.2);
    }
    .metrics-grid6 {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }
    .metric-card6 {
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      position: relative;
      overflow: hidden;
      border: 1px solid rgba(255,255,255,0.2);
    }
    .metric-header { display: flex; align-items: center; margin-bottom: 15px; }
    .metric-icon {
      width: 60px; height: 60px;
      border-radius: 15px; display: flex;
      align-items: center; justify-content: center;
      margin-right: 15px; font-size: 1.8rem;
    }
    .metric-title { font-size: 1rem; font-weight: 600; color: var(--gray); }
    .metric-value { font-size: 1.9rem; font-weight: 800; color: var(--dark); }

    .card-gyro { --card-color: #f59e0b; }
    .card-pulse { --card-color: #ef4444; }
    .card-temp { --card-color: #06b6d4; }
    .card-stress { --card-color: #10b981; }
    .card-eeg { --card-color: #8b5cf6; }
    .card-time { --card-color: #f97316; }

    .graph-container {
      background: rgba(255,255,255,0.9);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    .graph-title {
      font-weight: 700; color: var(--dark); font-size: 1.5rem;
      display: flex; align-items: center; gap: 10px;
    }
    .chart-container { position: relative; height: 400px; width: 100%; }
    .y-axis-label {
      position: absolute; left: 10px; top: 50%;
      transform: translateY(-50%) rotate(-90deg);
      font-weight: bold; color: var(--secondary);
      font-size: 16px; background: rgba(255,255,255,0.8);
      padding: 8px 15px; border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    
.daynight-buttons{
  margin-top:10px;
  display:flex;
  gap:12px;
}

.day-btn{
  background: linear-gradient(135deg,#facc15,#f59e0b);
  color:#000;
  border:none;
  padding: 10px 15px;
  font-size:15px;
  font-weight:600;
  border-radius:10px;
  cursor:pointer;
  box-shadow:0 4px 10px rgba(0,0,0,0.2);
  transition:0.3s;
}

.day-btn:hover{
  transform:translateY(-2px);
  box-shadow:0 6px 14px rgba(0,0,0,0.3);
}

.night-btn{
  background: linear-gradient(135deg,#1e3a8a,#0f172a);
  color:#fff;
  border:none;
  padding:10px 15px;
  font-size:15px;
  font-weight:600;
  border-radius:10px;
  cursor:pointer;
  box-shadow:0 4px 10px rgba(0,0,0,0.2);
  transition:0.3s;
}

.night-btn:hover{
  transform:translateY(-2px);
  box-shadow:0 6px 14px rgba(0,0,0,0.3);
}
  </style>
</head>
<body>
  <div class="dashboard-wrapper">
    <header>
      <div class="logo">
        <div class="logo-text"><h1>Intelligent Aquarium</h1></div>
      </div>
      <a href="history.php" class="btn btn-primary-custom">
        <i class="fas fa-history"></i> View History
      </a>
    </header>

    <div class="metrics-grid">
        
      <div class="metric-card card-gyro">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f59e0b"><i class="fas fa-compass"></i></div>
          <div><div class="metric-title">Temperature</div>
          <div class="metric-value"><?= $value1 ?> &deg;C</div>
          </div>
        </div>
      </div>
      
      <div class="metric-card card-gyro">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f59e0b"><i class="fas fa-compass"></i></div>
          <div><div class="metric-title">Turbidity Status</div>
          <div class="metric-value"><?= $value2 ?></div></div>
        </div>
      </div>
      
      <div class="metric-card card-gyro">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f59e0b"><i class="fas fa-compass"></i></div>
          <div><div class="metric-title">Water Level</div>
          <div class="metric-value"><?= $value3 ?> %</div></div>
        </div>
      </div>
      
      <div class="metric-card card-gyro">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f59e0b"><i class="fas fa-compass"></i></div>
          <div><div class="metric-title">PH Value</div>
          <div class="metric-value"><?= $value4 ?></div></div>
        </div>
      </div>
      
      <div class="metric-card card-gyro">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f59e0b"><i class="fas fa-compass"></i></div>
          <div><div class="metric-title">Water State</div>
          <div class="metric-value"><?= $value5 ?></div></div>
        </div>
      </div>
      
      <div class="metric-card card-gyro">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f59e0b"><i class="fas fa-compass"></i></div>
          <div><div class="metric-title">Filter State</div>
          <div class="metric-value"><?= $value6 ?></div></div>
        </div>
      </div>
      
      <div class="metric-card card-gyro">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f59e0b"><i class="fas fa-compass"></i></div>
          <div><div class="metric-title">PH State</div>
          <div class="metric-value"><?= $value7 ?></div></div>
        </div>
      </div>
      
      <div class="metric-card card-gyro">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f59e0b"><i class="fas fa-compass"></i></div>
          <div><div class="metric-title">Temperature State</div>
          <div class="metric-value"><?= $value8 ?></div></div>
        </div>
      </div>
      
      <div class="metric-card card-gyro">
  <div class="metric-header">
    
    <div class="metric-icon" style="color:#f59e0b">
      <i class="fas fa-sun"></i>
    </div>

    <div>
      <div class="metric-title">Summer / Winter</div>

      <!-- Day Night Buttons -->
      <div class="daynight-buttons" style="margin-top:10px; display:flex; gap:10px;">

        <form method="POST">
          <button type="submit" name="day" class="day-btn">
            Summer
          </button>
        </form>

        <form method="POST">
          <button type="submit" name="night" class="night-btn">
            Winter
          </button>
        </form>

      </div>
      
      

    </div>

  </div>
</div>
        
        <div class="metric-card card-gyro">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f59e0b"><i class="fas fa-compass"></i></div>
          <div><div class="metric-title">Control</div>
          <a href="form.php" class="btn btn-primary-custom">
         Control
      </a>
      </div>
        </div>
      </div>
        
        
      <div class="metric-card card-time">
        <div class="metric-header">
          <div class="metric-icon" style="color:#f97316"><i class="fas fa-clock"></i></div>
          <div>
            <div class="metric-title">Last Reading</div>
            <div class="metric-value">
              <?= date('Y-m-d H:i:s', strtotime($reading_time)) ?>
            </div>
          </div>
        </div>
      </div>
      
    </div>
    
    
    <audio id="alarmSound" src="alarm.mp3" preload="auto" loop></audio>
    
<script>
document.addEventListener("DOMContentLoaded", function() {
    let value4 = <?= $value4 ?>;  

    let alarm = document.getElementById("alarmSound");
    
    if (value4 >= 9 && value4 <= 14) {
        alarm.play();
    } else {
        alarm.pause();
        alarm.currentTime = 0;
    }
});
</script>
   
</body>
</html>
