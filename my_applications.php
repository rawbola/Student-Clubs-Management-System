<?php
// my_applications.php - العضو 4: صفحة حالة الطلبات للطالبة
include "includes/session.php";
include "includes/db.php";

if (!has_role('student')) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// رسالة نجاح من apply.php (تظهر مرة وحدة)
$flash = "";
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// نجيب كل طلبات الطالبة مع اسم النادي
$stmt = mysqli_prepare($connection,
    "SELECT m.membership_id, c.club_name, m.status
     FROM memberships m
     JOIN clubs c ON c.club_id = m.club_id
     WHERE m.user_id = ?
     ORDER BY m.membership_id DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (file_exists("includes/header.php")) { include "includes/header.php"; }
?>

<h2>My Applications</h2>

<?php if ($flash !== ""): ?>
    <p class="success"><?php echo htmlspecialchars($flash); ?></p>
<?php endif; ?>

<?php if (mysqli_num_rows($result) === 0): ?>
    <p>You have not applied to any club yet.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>#</th>
            <th>Club</th>
            <th>Status</th>
        </tr>
        <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($row['club_name']); ?></td>
                <td>
                    <span class="badge <?php echo strtolower(htmlspecialchars($row['status'])); ?>">
                        <?php echo htmlspecialchars($row['status']); ?>
                    </span>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<?php
mysqli_stmt_close($stmt);
if (file_exists("includes/footer.php")) { include "includes/footer.php"; }
?>
