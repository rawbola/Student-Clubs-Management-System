<?php
// admin/requests.php - العضو 4: عرض طلبات العضوية للأدمن مع موافقة/رفض
include "../includes/session.php";
include "../includes/db.php";

if (!has_role('admin')) {
    header("Location: ../login.php");
    exit;
}

// رسالة نجاح/خطأ من process_request.php
$flash = "";
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// فلتر الحالة (اختياري)
$allowed = array('Pending', 'Approved', 'Rejected');
$filter  = (isset($_GET['status']) && in_array($_GET['status'], $allowed, true)) ? $_GET['status'] : "";

$sql = "SELECT m.membership_id, u.full_name, u.email, c.club_name, m.status
        FROM memberships m
        JOIN users u ON u.user_id = m.user_id
        JOIN clubs c ON c.club_id = m.club_id";

if ($filter !== "") {
    $stmt = mysqli_prepare($connection, $sql . " WHERE m.status = ? ORDER BY m.membership_id DESC");
    mysqli_stmt_bind_param($stmt, "s", $filter);
} else {
    $stmt = mysqli_prepare($connection, $sql . " ORDER BY m.membership_id DESC");
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (file_exists("../includes/header.php")) { include "../includes/header.php"; }
?>

<h2>Membership Requests</h2>

<?php if ($flash !== ""): ?>
    <p class="success"><?php echo htmlspecialchars($flash); ?></p>
<?php endif; ?>

<p>
    Filter:
    <a href="requests.php">All</a> |
    <a href="requests.php?status=Pending">Pending</a> |
    <a href="requests.php?status=Approved">Approved</a> |
    <a href="requests.php?status=Rejected">Rejected</a>
</p>

<?php if (mysqli_num_rows($result) === 0): ?>
    <p>No requests found.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>#</th>
            <th>Student</th>
            <th>Email</th>
            <th>Club</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['club_name']); ?></td>
                <td>
                    <span class="badge <?php echo strtolower(htmlspecialchars($row['status'])); ?>">
                        <?php echo htmlspecialchars($row['status']); ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['status'] === 'Pending'): ?>
                        <form action="process_request.php" method="post" style="display:inline;">
                            <input type="hidden" name="membership_id" value="<?php echo (int) $row['membership_id']; ?>">
                            <button type="submit" name="action" value="approve">Approve</button>
                            <button type="submit" name="action" value="reject">Reject</button>
                        </form>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<?php
mysqli_stmt_close($stmt);
if (file_exists("../includes/footer.php")) { include "../includes/footer.php"; }
?>
