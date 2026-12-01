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

// 3. Get club ID
$club_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($club_id <= 0) {
    die("Invalid club ID.");
}

// 4. Get club information
$query = "SELECT * FROM clubs WHERE club_id = ?";
$stmt = mysqli_prepare($connection, $query);
mysqli_stmt_bind_param($stmt, "i", $club_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$club = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$club) {
    die("Club not found.");
}

// 5. Update club information
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $club_name = trim($_POST['club_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $activities = trim($_POST['activities'] ?? '');

    if ($club_name === '' || $description === '' || $activities === '') {
        $error = "All fields are required.";
    } else {
        $query = "UPDATE clubs SET club_name = ?, description = ?, activities = ? WHERE club_id = ?";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, "sssi", $club_name, $description, $activities, $club_id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $error = "Error updating club.";
        }
        mysqli_stmt_close($stmt);
    }
}

// 6. Display safe text
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

include "../includes/header.php";
?>

<h1>Edit Club</h1>

<?php if ($error !== '') { ?>
    <p style="color:red;"><?php echo e($error); ?></p>
<?php } ?>

<form method="POST">
    <label>Club Name:</label><br>
    <input type="text" name="club_name" value="<?php echo e($club['club_name']); ?>"><br><br>

    <label>Description:</label><br>
    <textarea name="description"><?php echo e($club['description']); ?></textarea><br><br>

    <label>Activities:</label><br>
    <textarea name="activities"><?php echo e($club['activities']); ?></textarea><br><br>

    <button type="submit" class="btn">Save Changes</button>
</form>

<br>
<a href="index.php">Back to Clubs</a>

<?php include "../includes/footer.php"; ?>
