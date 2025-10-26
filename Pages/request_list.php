<?php
include '../includes/config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role == 'admin') {
    $query = "SELECT requests.*, users.username FROM requests 
              JOIN users ON requests.user_id = users.user_id 
              ORDER BY date_submitted DESC";
} else {
    $query = "SELECT * FROM requests WHERE user_id='$user_id' ORDER BY date_submitted DESC";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Local Service System</a>
    <div class="ms-auto">
      <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="page-title">Service Requests</h2>

    <table class="table table-striped table-hover shadow-sm bg-white rounded">
        <thead class="table-primary">
            <tr>
                <?php if($role=='admin'){ echo "<th>User</th>"; } ?>
                <th>Service Type</th>
                <th>Description</th>
                <th>Status</th>
                <th>Date Submitted</th>
                <?php if($role=='admin'){ echo "<th>Actions</th>"; } ?>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <?php if($role=='admin'){ echo "<td>".$row['username']."</td>"; } ?>
                <td><?php echo $row['service_type']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td>
                    <?php
                        $status = $row['status'];
                        if($status=='Pending') echo '<span class="badge badge-pending">'.$status.'</span>';
                        elseif($status=='In Progress') echo '<span class="badge badge-progress">'.$status.'</span>';
                        else echo '<span class="badge badge-completed">'.$status.'</span>';
                    ?>
                </td>
                <td><?php echo $row['date_submitted']; ?></td>
                <?php if($role=='admin'){ ?>
                    <td>
                        <a href="request_edit.php?id=<?php echo $row['request_id']; ?>" class="btn btn-sm btn-warning btn-hover">Edit</a>
                        <a href="request_delete.php?id=<?php echo $row['request_id']; ?>" class="btn btn-sm btn-danger btn-hover"
                           onclick="return confirm('Are you sure you want to delete this request?');">Delete</a>
                    </td>
                <?php } ?>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
