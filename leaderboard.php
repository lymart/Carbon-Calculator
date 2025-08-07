<?php
$host = 'localhost';
$db = 'carbon_app';
$user = 'root';
$pass = 'password';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Get top 10 greenest users
  $query = "SELECT users.name, MIN(fr.total_footprint) AS lowest_footprint
            FROM users
            JOIN footprint_results fr ON users.id = fr.user_id
            GROUP BY users.id
            ORDER BY lowest_footprint ASC
            LIMIT 10";

  $stmt = $pdo->query($query);
  $leaders = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Get average footprint of all users
  $avgQuery = "SELECT AVG(total_footprint) AS avg_footprint FROM footprint_results";
  $avgStmt = $pdo->query($avgQuery);
  $avgResult = $avgStmt->fetch(PDO::FETCH_ASSOC);
  $averageFootprint = round($avgResult['avg_footprint'], 2);

} catch (PDOException $e) {
  die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Leaderboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
      <a class="navbar-brand" href="#">My Carbon Footprint</a>
    </div>
  </nav>

  <!-- Leaderboard Content -->
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card shadow-sm p-5">
          <h1 class="mb-4 text-center">🏆 Top 10 Greenest Users</h1>
          
          <!-- Average Footprint Display -->
          <p class="lead text-center mb-4">
            🌍 The average carbon footprint among all users is 
            <strong><?php echo $averageFootprint; ?> kg CO₂/year</strong>.
          </p>

          <!-- Leaderboard Table -->
          <table class="table table-bordered table-hover text-center">
            <thead class="table-success">
              <tr>
                <th>Rank</th>
                <th>Name</th>
                <th>Carbon Footprint<br>(kg CO₂/year)</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($leaders as $index => $leader): ?>
                <tr>
                  <td><?php echo $index + 1; ?></td>
                  <td><?php echo htmlspecialchars($leader['name']); ?></td>
                  <td><?php echo round($leader['lowest_footprint'], 2); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <div class="text-center mt-4">
            <a href="Home.html" class="btn btn-outline-secondary">← Back to Home</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
