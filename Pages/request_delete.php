<?php
include '../Includes/config.php'; // database connection

// Check if an ID was passed via URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare delete query
    $sql = "DELETE FROM service_requests WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            // Redirect to requests list page
            header("Location: request_list.php?msg=deleted");
            exit;
        } else {
            echo "No record found or delete failed.";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing query: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request. No ID provided.";
}

mysqli_close($conn);
?>
