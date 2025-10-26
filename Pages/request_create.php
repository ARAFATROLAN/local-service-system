<?php
include '../includes/config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit_request'])) {
    $user_id = $_SESSION['user_id'];
    $service_type = $_POST['service_type'];
    $description = $_POST['description'];

    $query = "INSERT INTO requests (user_id, service_type, description) 
              VALUES ('$user_id', '$service_type', '$description')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Request submitted successfully!'); window.location='request_list.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Service Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-container">

<div class="card shadow request-card">
    <h3 class="text-center mb-4">Submit a Service Request</h3>
    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Service Type</label>
            <input type="text" name="service_type" class="form-control" placeholder="Enter service type" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" placeholder="Enter details" required></textarea>
        </div>
        <button type="submit" name="submit_request" class="btn btn-success w-100 btn-hover">Submit Request</button>
    </form>
    <p class="text-center mt-3">
        <a href="request_list.php" class="text-decoration-none text-primary">Back to Request List</a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
