<?php
// admin/process_request.php - العضو 4: تنفيذ الموافقة أو الرفض (ما فيه عرض HTML)
include "../includes/session.php";
include "../includes/db.php";

// 1) أدمن فقط
if (!has_role('admin')) {
    header("Location: ../login.php");
    exit;
}

// 2) لازم يجي من فورم (POST) وليس من الرابط
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: requests.php");
    exit;
}

$membership_id = isset($_POST['membership_id']) ? (int) $_POST['membership_id'] : 0;
$action        = isset($_POST['action']) ? $_POST['action'] : "";

// 3) تحقق من المدخلات
if ($membership_id <= 0 || ($action !== 'approve' && $action !== 'reject')) {
    $_SESSION['flash'] = "Invalid request.";
    header("Location: requests.php");
    exit;
}

$new_status = ($action === 'approve') ? 'Approved' : 'Rejected';

// 4) نحدّث فقط الطلبات اللي لسا Pending
$stmt = mysqli_prepare($connection,
    "UPDATE memberships SET status = ? WHERE membership_id = ? AND status = 'Pending'");
mysqli_stmt_bind_param($stmt, "si", $new_status, $membership_id);
mysqli_stmt_execute($stmt);
$changed = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($changed > 0) {
    $_SESSION['flash'] = "Request " . strtolower($new_status) . " successfully.";
} else {
    $_SESSION['flash'] = "Request not found or already processed.";
}

header("Location: requests.php");
exit;
