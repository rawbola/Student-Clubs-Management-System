<?php
include "includes/session.php";
include "includes/header.php";
?>

<h2>Logout</h2>

<?php
session_unset();
session_destroy();
echo "<p>You have been logged out successfully.</p>";
echo "<p><a href='login.php'>Login again</a></p>";
?>

<?php include "includes/footer.php"; ?>