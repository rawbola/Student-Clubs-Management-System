<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$islogin = isset($_SESSION['user_id']);
$type = $_SESSION['role'] ?? '';
$in_admin = (basename(dirname($_SERVER['PHP_SELF'])) === 'admin');
$prefix = $in_admin ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Clubs System</title>
    <link rel="stylesheet" href="<?php echo $prefix; ?>includes/style.css">
</head>
<body>
<header class="header">
    <div class="navbar">
        <a href="<?php echo $prefix; ?>index.php" class="logo">Student Clubs</a>
        <nav>
            <a href="<?php echo $prefix; ?>index.php">Home</a>
            <a href="<?php echo $prefix; ?>clubs.php">Clubs</a>
            <a href="<?php echo $prefix; ?>announcements.php">Announcements</a>

            <?php if ($islogin && $type === 'student') { ?>
                <a href="<?php echo $prefix; ?>my_applications.php">My Applications</a>
            <?php } ?>

            <?php if ($islogin && $type === 'admin') { ?>
                <a href="<?php echo $prefix; ?>admin/dashboard.php">Admin Dashboard</a>
            <?php } ?>

            <?php if ($islogin) { ?>
                <span class="welcome">Hello <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User', ENT_QUOTES, 'UTF-8'); ?></span>
                <a href="<?php echo $prefix; ?>logout.php" class="nav-button">Logout</a>
            <?php } else { ?>
                <a href="<?php echo $prefix; ?>login.php">Login</a>
                <a href="<?php echo $prefix; ?>register.php" class="nav-button">Register</a>
            <?php } ?>
        </nav>
    </div>
</header>
<main class="container page-cont">
