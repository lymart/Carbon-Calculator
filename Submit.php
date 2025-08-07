<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

// Collect form data
$recycle = $_POST['recycle'];
$car = $_POST['car'];
$daily_miles = (float)$_POST['daily_miles'];
$occupants = (int)$_POST['Occupants'];
$kwh = (float)$_POST['electricity_usage'];
$bus = $_POST['bus_frequency'];
$train = $_POST['train_frequency'];
$meat = $_POST['meat_consumption'];

// Emission Factors (in kg CO₂)
$emissions = [
  'car' => ['gas' => 0.411, 'hybrid' => 0.281, 'electric' => 0.150],
  'bus' => ['Daily' => 0.18, 'Weekly' => 0.025, 'Rarely' => 0.013, 'Never' => 0],
  'train' => ['Daily' => 0.077, 'Weekly' => 0.011, 'Rarely' => 0.0055, 'Never' => 0],
  'meat' => ['Daily' => 7.19, 'Several times a week' => 5.61, 'Rarely' => 4.67, 'Never' => 2.89],
  'recycle' => ['Always' => -2.25, 'Sometimes' => -1.125, 'Never' => 0]
];

// Calculations
$annual_car = $daily_miles * 365 * ($emissions['car'][$car] ?? 0);
$annual_electricity = 365*(($kwh * 0.03)*1.12) + (($kwh * 0.41)*.403)+(($kwh * 0.18)*.751)+(($kwh * 0.14)*0.0051)+(($kwh * 0.05)*0.006)+(($kwh * 0.12)*0.023)+(($kwh * 0.02)*0.06)+(($kwh * 0.01)*0.012) / $occupants;
$annual_bus = 365 * ($emissions['bus'][$bus] ?? 0);
$annual_train = 365 * ($emissions['train'][$train] ?? 0);
$annual_meat = 365 * ($emissions['meat'][$meat] ?? 0);
$recycling_offset = 365 * ($emissions['recycle'][$recycle] ?? 0);

$total_footprint = $annual_car + $annual_electricity + $annual_bus + $annual_train + $annual_meat + $recycling_offset;
$total_footprint = round($total_footprint, 2);
$daily_footprint = $total_footprint/365;

// Store in database
$host = 'localhost';
$db = 'carbon_app';
$user = 'root';
$pass = 'password';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $stmt = $pdo->prepare("INSERT INTO footprint_results 
    (user_id, total_footprint, recycle, car, daily_miles, occupants, kwh, bus_frequency, train_frequency, meat_consumption) 
    VALUES 
    (:user_id, :total_footprint, :recycle, :car, :daily_miles, :occupants, :kwh, :bus, :train, :meat)");

  $stmt->execute([
    ':user_id' => $_SESSION['user_id'],
    ':total_footprint' => $total_footprint,
    ':recycle' => $recycle,
    ':car' => $car,
    ':daily_miles' => $daily_miles,
    ':occupants' => $occupants,
    ':kwh' => $kwh,
    ':bus' => $bus,
    ':train' => $train,
    ':meat' => $meat
  ]);

} catch (PDOException $e) {
  die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Carbon Footprint Result</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
      <a class="navbar-brand" href="#">My Carbon Footprint</a>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="leaderboard.php">Leaderboard</a></li>
</ul>
    </div>
  </nav>

  <!-- Result -->
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm text-center p-5">
          <h1 class="mb-4">Your Estimated Annual Carbon Footprint</h1>
          <h2 class="display-4 text-success"><?php echo $total_footprint; ?> kg CO₂</h2>
          <h1 class="mb-4">Your Estimated Daily Carbon Footprint</h1>
          <h2 class="display-4 text-success"><?php echo $daily_footprint; ?> kg CO₂</h2>
          <p class="lead mt-3">Thank you for taking the first step toward a greener lifestyle!</p>
          <a href="calculator.html" class="btn btn-outline-secondary mt-4">Redo?</a>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
