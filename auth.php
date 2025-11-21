<?php
session_start();

/* --------------------------------------------
   DATABASE CONNECTION
-------------------------------------------- */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "login_system";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Database Connection Failed!");
}

/* --------------------------------------------
   USER REGISTRATION
-------------------------------------------- */
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['reg_username']);
    $password = password_hash($_POST['reg_password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $reg_error = "Username already exists!";
    } else {
        $sql = "INSERT INTO users(username, password) VALUES('$username', '$password')";
        if (mysqli_query($conn, $sql)) {
            $reg_success = "Registration successful! You can now login.";
        } else {
            $reg_error = "Error occurred!";
        }
    }
}

/* --------------------------------------------
   USER LOGIN
-------------------------------------------- */
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['log_username']);
    $password = $_POST['log_password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['username'];
            header("Location: auth.php");
            exit;
        } else {
            $login_error = "Incorrect Password!";
        }
    } else {
        $login_error = "User not found!";
    }
}

/* --------------------------------------------
   USER LOGOUT
-------------------------------------------- */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: auth.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login & Registration System</title>
    <style>
        body { font-family: Arial; background:#f0f2f5; padding:40px; }
        .box { background:#fff; padding:20px; width:350px; margin:auto; border-radius:10px; box-shadow: 0 0 10px #ccc; }
        input { width:95%; padding:10px; margin:8px 0; }
        button { padding:10px; width:100%; background:#4CAF50; color:white; border:none; }
        .msg { padding:10px; margin:10px 0; background:#eee; }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['user'])) { ?>

<div class="box">
    <h2>Login</h2>

    <?php if (isset($login_error)) echo "<p class='msg' style='color:red;'>$login_error</p>"; ?>

    <form method="POST">
        <input type="text" name="log_username" placeholder="Enter Username" required>
        <input type="password" name="log_password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

<br>

<div class="box">
    <h2>Register</h2>

    <?php
    if (isset($reg_error)) echo "<p class='msg' style='color:red;'>$reg_error</p>";
    if (isset($reg_success)) echo "<p class='msg' style='color:green;'>$reg_success</p>";
    ?>

    <form method="POST">
        <input type="text" name="reg_username" placeholder="Choose Username" required>
        <input type="password" name="reg_password" placeholder="Choose Password" required>
        <button type="submit" name="register">Register</button>
    </form>
</div>

<?php } else { ?>

<!-- After Login -->
<div class="box" style="text-align:center;">
    <h2>Welcome, <?php echo $_SESSION['user']; ?> 👋</h2>

    <p>You have successfully logged in!</p>

    <a href="auth.php?logout=1">
        <button style="background:#e74c3c;">Logout</button>
    </a>
</div>

<?php } ?>

</body>
</html>
