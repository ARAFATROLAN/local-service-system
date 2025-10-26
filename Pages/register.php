<?php include '../includes/config.php'; session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-container">

<div class="register-card shadow">
  <h3 class="text-center mb-4">Create Your Account</h3>
  <form action="" method="POST">
    <div class="mb-3">
      <input type="text" name="username" class="form-control" placeholder="Username" required>
    </div>
    <div class="mb-3">
      <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>
    <div class="mb-3">
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <button type="submit" name="register" class="btn btn-primary w-100 btn-hover">Register</button>
  </form>
  <p class="text-center mt-3 text-register">
    Already have an account? 
    <a href="login.php" class="text-decoration-none text-primary">Login here</a>
  </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


<?php
if (isset($_POST['register'])) {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
  if (mysqli_query($conn, $query)) {
      echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
  } else {
      echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
  }
}
?>
