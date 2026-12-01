<?php
include "includes/session.php";
include "includes/db.php";

$email = $password = "";
$emailERR = $passwordERR = "";
$statusMsg = "";

function clean($input) {
    return trim($input);
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login"])) {
    $email    = clean($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "") {
        $emailERR = "Email is required.";
    } else {
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailERR = "Please enter a valid email.";
        }
    }

    if ($password === "") {
        $passwordERR = "Password is required.";
    }

    $clear = ($emailERR === "" &&
              $passwordERR === "");

    if ($clear) {
        $safe_email = mysqli_real_escape_string($connection, $email);
        $safe_pass  = mysqli_real_escape_string($connection, $password);

        $query = "SELECT * FROM users WHERE email = '$safe_email' AND password = '$safe_pass'";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            $statusMsg = "Database error: " . mysqli_error($connection);
        } elseif (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            $_SESSION["user_id"]   = $user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"]     = $user["email"];
            $_SESSION["role"]      = $user["role"];

            $statusMsg = "Welcome, " . e($user["full_name"]) . "!";
        } else {
            $statusMsg = "Invalid email or password.";
        }
    }
}

include "includes/header.php";
?>

<h2>Login</h2>

<?php if ($statusMsg !== "") { ?>
    <p><?php echo $statusMsg; ?></p>
<?php } ?>

<form method="POST" action="<?php echo e($_SERVER["PHP_SELF"]); ?>">
    <p>Email:
        <input type="text" name="email" value="<?php echo e($email); ?>">
        <span style="color: red;"><?php echo e($emailERR); ?></span>
    </p>

    <p>Password:
        <input type="password" name="password" value="<?php echo e($password); ?>">
        <span style="color: red;"><?php echo e($passwordERR); ?></span>
    </p>

    <input type="submit" name="login" value="Login">
</form>

<?php
include "includes/footer.php";
?>