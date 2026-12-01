<?php
include "../includes/session.php";
include "../includes/db.php";

if (!has_role('admin')) {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: announcements.php");
    exit;
}

$error = "";

if (isset($_POST['save'])) {
    $club_id = (int)($_POST['club_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($club_id <= 0 || $title === "" || $content === "") {
        $error = "Please fill in all fields.";
    } else {
        $stmt = mysqli_prepare($connection, "UPDATE announcements SET club_id = ?, title = ?, content = ? WHERE announcement_id = ?");
        mysqli_stmt_bind_param($stmt, "issi", $club_id, $title, $content, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: announcements.php");
        exit;
    }
}

$stmt = mysqli_prepare($connection, "SELECT * FROM announcements WHERE announcement_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$announcement = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$announcement) {
    header("Location: announcements.php");
    exit;
}

$clubs = mysqli_query($connection, "SELECT * FROM clubs");

include "../includes/header.php";
?>

<h2>Edit Announcement</h2>
<a href="announcements.php">Back to Announcements</a>

<?php if ($error !== "") { ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php } ?>

<form method="POST">
    <label>Club:</label>
    <select name="club_id">
        <?php while ($club = mysqli_fetch_assoc($clubs)) { ?>
            <option value="<?php echo (int)$club['club_id']; ?>" <?php if ($club['club_id'] == $announcement['club_id']) { echo "selected"; } ?>>
                <?php echo htmlspecialchars($club['club_name'], ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Title:</label>
    <input type="text" name="title" value="<?php echo htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8'); ?>">
    <br><br>

    <label>Content:</label>
    <textarea name="content"><?php echo htmlspecialchars($announcement['content'], ENT_QUOTES, 'UTF-8'); ?></textarea>
    <br><br>

    <input type="submit" name="save" value="Save" class="btn">
</form>

<?php include "../includes/footer.php"; ?>
