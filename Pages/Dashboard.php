<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Local Service System</a>
    <div class="ms-auto">
      <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Dashboard Cards -->
<div class="container mt-5">
  <h2 class="page-title">Dashboard</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="dashboard-card bg-info shadow-sm">
        <h5>Pending Requests</h5>
        <p class="display-6 fw-bold">5</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card bg-warning shadow-sm text-dark">
        <h5>In Progress</h5>
        <p class="display-6 fw-bold">3</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card bg-success shadow-sm">
        <h5>Completed</h5>
        <p class="display-6 fw-bold">10</p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
