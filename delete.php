<?php
// 1. Load session and database
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';

// 2. Check login and admin permission
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    die("Access denied.");
}

// 3. Check POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// 4. Get club ID
$club_id = isset($_POST['club_id']) ? (int)$_POST['club_id'] : 0;

if ($club_id <= 0) {
    die("Invalid club ID.");
}

// 5. Delete club
$query = "DELETE FROM clubs WHERE club_id = ?";
$stmt = mysqli_prepare($connection, $query);
mysqli_stmt_bind_param($stmt, "i", $club_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
} else {
    mysqli_stmt_close($stmt);
    die("Error deleting club: " . mysqli_error($connection));
}
?>
