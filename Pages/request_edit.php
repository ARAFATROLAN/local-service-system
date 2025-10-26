<?php
include '../includes/config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if an ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch existing data
    $result = mysqli_query($conn, "SELECT * FROM requests WHERE request_id = $id");
    $request = mysqli_fetch_assoc($result);

    if (!$request) {
        die("Request not found!");
    }
}

// Update record when form is submitted
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $service_type = $_POST['service_type'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $sql = "UPDATE requests 
            SET service_type='$service_type', description='$description', status='$status'
            WHERE request_id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: request_list.php?msg=updated");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Service Request</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-container">

<div class="card shadow request-card">
    <h3 class="text-center mb-4">Edit Service Request</h3>
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo $request['request_id']; ?>">

        <div class="mb-3">
            <label class="form-label">Service Type</label>
            <input type="text" name="service_type" class="form-control" value="<?php echo $request['service_type']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?php echo $request['description']; ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="Pending" <?php if($request['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                <option value="In Progress" <?php if($request['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                <option value="Completed" <?php if($request['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-primary w-100 btn-hover">Update Request</button>
        <a href="request_list.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
