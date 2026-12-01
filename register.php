<?php
include "includes/session.php";
include "includes/db.php";

$full_name = $email = $password = "";
$full_nameERR = $emailERR = $passwordERR = "";
$statusMsg = "";

function clean($input) {
    return trim($input);
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register"])) {
    $full_name = clean($_POST["full_name"] ?? "");
    $email     = clean($_POST["email"] ?? "");
    $password  = $_POST["password"] ?? "";

    if ($full_name === "") {
        $full_nameERR = "Full name is required.";
    }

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
    } elseif (strlen($password) < 6) {
        $passwordERR = "Password must be at least 6 characters.";
    }

    $clear = ($full_nameERR === "" &&
              $emailERR === "" &&
              $passwordERR === "");

    if ($clear) {
        $safe_email = mysqli_real_escape_string($connection, $email);
        $check_query = "SELECT user_id FROM users WHERE email = '$safe_email'";
        $check_result = mysqli_query($connection, $check_query);

        if (!$check_result) {
            $statusMsg = "Database error: " . mysqli_error($connection);
        } elseif (mysqli_num_rows($check_result) > 0) {
            $emailERR = "This email is already registered.";
        } else {
            $safe_name = mysqli_real_escape_string($connection, $full_name);
            $safe_pass = mysqli_real_escape_string($connection, $password);

            $query = "INSERT INTO users (full_name, email, password) VALUES ('$safe_name', '$safe_email', '$safe_pass')";
            $result = mysqli_query($connection, $query);

            if ($result) {
                $statusMsg = "Registered successfully. You can log in now.";
                $full_name = $email = $password = "";
            } else {
                $statusMsg = "Registration failed: " . mysqli_error($connection);
            }
        }
    }
}

include "includes/header.php";
?>

<h2>Register</h2>

<?php if ($statusMsg !== "") { ?>
    <p><?php echo $statusMsg; ?></p>
<?php } ?>

<form method="POST" action="<?php echo e($_SERVER["PHP_SELF"]); ?>">
    <p>Full Name:
        <input type="text" name="full_name" value="<?php echo e($full_name); ?>">
        <span style="color: red;"><?php echo e($full_nameERR); ?></span>
    </p>

    <p>Email:
        <input type="text" name="email" value="<?php echo e($email); ?>">
        <span style="color: red;"><?php echo e($emailERR); ?></span>
    </p>

    <p>Password:
        <input type="password" name="password" value="<?php echo e($password); ?>">
        <span style="color: red;"><?php echo e($passwordERR); ?></span>
    </p>

    <input type="submit" name="register" value="Register">
</form>

<?php
include "includes/footer.php";
?>