<?php
include "../includes/session.php";
include "../includes/db.php";

if (!has_role('admin')) {
    header("Location: ../login.php");
    exit;
}

$result = mysqli_query($connection, "SELECT COUNT(*) AS total FROM clubs");
$row = mysqli_fetch_assoc($result);
$clubs_count = $row['total'];

$result = mysqli_query($connection, "SELECT COUNT(*) AS total FROM users WHERE role = 'student'");
$row = mysqli_fetch_assoc($result);
$students_count = $row['total'];

$result = mysqli_query($connection, "SELECT COUNT(*) AS total FROM memberships WHERE status = 'Pending'");
$row = mysqli_fetch_assoc($result);
$pending_count = $row['total'];

$result = mysqli_query($connection, "SELECT COUNT(*) AS total FROM memberships WHERE status = 'Approved'");
$row = mysqli_fetch_assoc($result);
$members_count = $row['total'];

$result = mysqli_query($connection, "SELECT COUNT(*) AS total FROM announcements");
$row = mysqli_fetch_assoc($result);
$announcements_count = $row['total'];

include "../includes/header.php";
?>

<h2>Admin Dashboard</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Total Clubs</th>
        <td><?php echo (int)$clubs_count; ?></td>
    </tr>
    <tr>
        <th>Total Students</th>
        <td><?php echo (int)$students_count; ?></td>
    </tr>
    <tr>
        <th>Pending Requests</th>
        <td><?php echo (int)$pending_count; ?></td>
    </tr>
    <tr>
        <th>Approved Members</th>
        <td><?php echo (int)$members_count; ?></td>
    </tr>
    <tr>
        <th>Total Announcements</th>
        <td><?php echo (int)$announcements_count; ?></td>
    </tr>
</table>

<h3>Management</h3>
<ul>
    <li><a href="index.php">Manage Clubs</a></li>
    <li><a href="requests.php">Membership Requests</a></li>
    <li><a href="announcements.php">Manage Announcements</a></li>
    <li><a href="../logout.php">Logout</a></li>
</ul>

<?php include "../includes/footer.php"; ?>
