<?php
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Cancel button
    if (isset($_POST["cancel"])) {
        $data = ["robot" => "0"];
        file_put_contents("light1.json", json_encode($data));
    } 
    else if (isset($_POST["value"])) {
        $value = trim($_POST["value"]);
        $data = ["robot" => $value];
        file_put_contents("light1.json", json_encode($data));
    }

}

if (isset($_GET['reset']) && $_GET['reset'] == '1') {
    $data = ["robot" => "0"];
    file_put_contents("light1.json", json_encode($data));
    exit(); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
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
  .form-container {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    margin-top: 3rem;
}

.form-label {
    font-weight: 600;
    color: var(--dark);
}

.form-control {
    border-radius: 8px;
    border: 1px solid #ccc;
}

.btn-submit {
    background: var(--primary);
    color: white;
    border-radius: 8px;
    padding: 0.7rem 1.5rem;
    font-weight: 600;
    border: none;
}

.btn-submit:hover {
    background: var(--primary);
}
  </style>
</head>
<body>
  <div class="dashboard-wrapper">
    <header>
      <div class="logo">
        <div class="logo-text"><h1>Intelligent Aquarium</h1></div>
      </div>
      <a href="index.php" class="btn btn-primary-custom">
         Back to Dashboard
      </a>
    </header>
    
    <div class="container">
    <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="form-container">

        <h4 class="mb-4 text-center">
           Set
        </h4>

        <form method="POST">
          <label class="form-label">Type</label>

          <div class="input-group mb-3">
            <input type="number" 
                   id="value"
                   name="value"
                   class="form-control"
                   placeholder="Type Here...">
          </div>

          <button type="submit" class="btn btn-submit w-100 mb-2">
            Sent Intruction
          </button>

          <!--<button type="submit" name="cancel" class="btn btn-secondary w-100 mb-2">-->
          <!--  Stop-->
          <!--</button>-->

        </form>

        <p id="status" class="text-center mt-3 text-muted"></p>

      </div>
    </div>
  </div>
</div>

    
   </div>
   
   
   
   <script>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["value"])): ?>
        
        let statusPara = document.getElementById('status');
        statusPara.innerText = "Value";


        setTimeout(function() {
            fetch('?reset=1')
            .then(response => {
                statusPara.innerText = "Value";
                statusPara.classList.replace('text-success', 'text-muted');
            })
            .catch(err => console.log('Error resetting value'));
        }, 5000);

    <?php endif; ?>
  </script>
</body>
</html>
