<?php
session_start();
session_destroy();
header("Location: pages/login.php");
echo "<div class='alert alert-danger text-center mt-5'>Request deleted successfully!</div>";

exit;
?>
