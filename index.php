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
    die("Access denied. Only administrators can manage clubs.");
}

// 3. Get all clubs
$query = "SELECT * FROM clubs ORDER BY club_id DESC";
$result = mysqli_query($connection, $query);

if (!$result) {
    die("Error: " . mysqli_error($connection));
}

// 4. Protect displayed text
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

include "../includes/header.php";
?>

<h1>Student Clubs Management</h1>
<p>Welcome, <?php echo e($_SESSION['full_name'] ?? 'Admin'); ?></p>
<a href="add.php" class="btn">Add New Club</a>
<a href="dashboard.php" class="btn">Back to Dashboard</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>Club ID</th>
        <th>Club Name</th>
        <th>Description</th>
        <th>Activities</th>
        <th>Actions</th>
    </tr>
    <?php while ($club = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo e($club['club_id']); ?></td>
            <td><?php echo e($club['club_name']); ?></td>
            <td><?php echo e($club['description']); ?></td>
            <td><?php echo e($club['activities']); ?></td>
            <td>
                <a href="edit.php?id=<?php echo (int)$club['club_id']; ?>">Edit</a>
                |
                <form method="POST" action="delete.php" style="display:inline;">
                    <input type="hidden" name="club_id" value="<?php echo (int)$club['club_id']; ?>">
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this club?');">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include "../includes/footer.php"; ?>
