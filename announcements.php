<?php
include "../includes/session.php";
include "../includes/db.php";

if (!has_role('admin')) {
    header("Location: ../login.php");
    exit;
}

$message = "";

if (isset($_POST['add'])) {
    $club_id = (int)($_POST['club_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($club_id <= 0 || $title === "" || $content === "") {
        $message = "Please fill in all fields.";
    } else {
        $stmt = mysqli_prepare($connection, "INSERT INTO announcements (club_id, title, content) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iss", $club_id, $title, $content);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Announcement added successfully.";
        } else {
            $message = "Error adding announcement.";
        }
        mysqli_stmt_close($stmt);
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id > 0) {
        $stmt = mysqli_prepare($connection, "DELETE FROM announcements WHERE announcement_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: announcements.php");
    exit;
}

$clubs = mysqli_query($connection, "SELECT * FROM clubs");
$announcements = mysqli_query($connection, "SELECT announcements.*, clubs.club_name FROM announcements JOIN clubs ON announcements.club_id = clubs.club_id ORDER BY announcements.announcement_id DESC");

include "../includes/header.php";
?>

<h2>Manage Announcements</h2>
<a href="dashboard.php">Back to Dashboard</a>

<?php if ($message !== "") { ?>
    <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
<?php } ?>

<h3>Add Announcement</h3>
<form method="POST">
    <label>Club:</label>
    <select name="club_id">
        <option value="">Select a club</option>
        <?php while ($club = mysqli_fetch_assoc($clubs)) { ?>
            <option value="<?php echo (int)$club['club_id']; ?>"><?php echo htmlspecialchars($club['club_name'], ENT_QUOTES, 'UTF-8'); ?></option>
        <?php } ?>
    </select>
    <br><br>

    <label>Title:</label>
    <input type="text" name="title">
    <br><br>

    <label>Content:</label>
    <textarea name="content"></textarea>
    <br><br>

    <input type="submit" name="add" value="Add" class="btn">
</form>

<h3>All Announcements</h3>
<table border="1" cellpadding="8">
    <tr>
        <th>Club</th>
        <th>Title</th>
        <th>Content</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($announcements)) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['club_name'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($row['content'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><a href="edit_announcement.php?id=<?php echo (int)$row['announcement_id']; ?>">Edit</a></td>
        <td><a href="announcements.php?delete=<?php echo (int)$row['announcement_id']; ?>" onclick="return confirm('Delete this announcement?');">Delete</a></td>
    </tr>
    <?php } ?>
</table>

<?php include "../includes/footer.php"; ?>
