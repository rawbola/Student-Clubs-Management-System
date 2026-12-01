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

// 3. Prepare variables
$error = "";
$club_name = "";
$description = "";
$activities = "";

// 4. Add new club
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $club_name = trim($_POST['club_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $activities = trim($_POST['activities'] ?? '');

    if ($club_name === '' || $description === '' || $activities === '') {
        $error = "All fields are required.";
    } else {
        $query = "INSERT INTO clubs (club_name, description, activities) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, "sss", $club_name, $description, $activities);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $error = "Error adding club.";
        }
        mysqli_stmt_close($stmt);
    }
}

include "../includes/header.php";
?>

<h1>Add New Club</h1>

<?php if ($error !== '') { ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php } ?>

<form method="POST">
    <label>Club Name:</label><br>
    <input type="text" name="club_name" value="<?php echo htmlspecialchars($club_name, ENT_QUOTES, 'UTF-8'); ?>"><br><br>

    <label>Description:</label><br>
    <textarea name="description"><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></textarea><br><br>

    <label>Activities:</label><br>
    <textarea name="activities"><?php echo htmlspecialchars($activities, ENT_QUOTES, 'UTF-8'); ?></textarea><br><br>

    <button type="submit" class="btn">Add Club</button>
</form>

<br>
<a href="index.php">Back to Clubs</a>

<?php include "../includes/footer.php"; ?>
