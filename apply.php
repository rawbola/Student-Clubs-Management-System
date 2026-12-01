<?php
// apply.php - العضو 4: تقديم طلب عضوية في نادي
include "includes/session.php";
include "includes/db.php";

// 1) لازم تكون طالبة ومسجلة دخول
if (!has_role('student')) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$error   = "";

// 2) نقرأ رقم النادي (من الرابط أو من الفورم) ونتحقق إنه رقم صحيح
$club_id = 0;
if (isset($_POST['club_id'])) {
    $club_id = (int) $_POST['club_id'];
} elseif (isset($_GET['club_id'])) {
    $club_id = (int) $_GET['club_id'];
}

if ($club_id <= 0) {
    $error = "Invalid club.";
} else {
    // 3) نتأكد إن النادي موجود
    $stmt = mysqli_prepare($connection, "SELECT club_name FROM clubs WHERE club_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $club_id);
    mysqli_stmt_execute($stmt);
    $club = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$club) {
        $error = "This club does not exist.";
    }
}

// 4) عند الضغط على زر التقديم
if ($error === "" && isset($_POST['apply'])) {

    // هل عندها طلب سابق لنفس النادي؟ (منع التكرار)
    $stmt = mysqli_prepare($connection,
        "SELECT membership_id, status FROM memberships WHERE user_id = ? AND club_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $club_id);
    mysqli_stmt_execute($stmt);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($existing && $existing['status'] === 'Pending') {
        $error = "You already have a pending application for this club.";
    } elseif ($existing && $existing['status'] === 'Approved') {
        $error = "You are already a member of this club.";
    } elseif ($existing && $existing['status'] === 'Rejected') {
        // الطلب السابق انرفض: نسمح لها تقدم من جديد (نرجع الحالة Pending)
        $stmt = mysqli_prepare($connection,
            "UPDATE memberships SET status = 'Pending' WHERE membership_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $existing['membership_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $_SESSION['flash'] = "Your application was submitted again.";
        header("Location: my_applications.php");
        exit;
    } else {
        // طلب جديد
        $stmt = mysqli_prepare($connection,
            "INSERT INTO memberships (user_id, club_id, status) VALUES (?, ?, 'Pending')");
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $club_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $_SESSION['flash'] = "Your application was submitted successfully.";
        header("Location: my_applications.php");
        exit;
    }
}

// ---- من هنا يبدأ العرض (HTML) ----
if (file_exists("includes/header.php")) { include "includes/header.php"; }
?>

<h2>Apply for Membership</h2>

<?php if ($error !== ""): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <p><a href="my_applications.php">View my applications</a></p>
<?php else: ?>
    <p>Do you want to apply to join <strong><?php echo htmlspecialchars($club['club_name']); ?></strong>?</p>

    <form action="apply.php" method="post">
        <input type="hidden" name="club_id" value="<?php echo $club_id; ?>">
        <button type="submit" name="apply">Submit Application</button>
    </form>
<?php endif; ?>

<?php if (file_exists("includes/footer.php")) { include "includes/footer.php"; } ?>
