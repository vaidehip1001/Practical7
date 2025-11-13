<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

$login_error = "";

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = htmlspecialchars(trim($_POST['password']));

    // Sample credentials (can come from a DB)
    $valid_user = "student";
    $valid_pass = "12345";

    if ($username === $valid_user && $password === $valid_pass) {
        $_SESSION['username'] = $username;

        // Remember me feature
        if (isset($_POST['remember'])) {
            setcookie("rememberUser", $username, time() + (86400 * 7)); // 7 days
        }

        header("Location: dashboard.php");
        exit;
    } else {
        $login_error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login System</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            width: 320px;
        }
        h2 { text-align: center; color: #333; }
        input[type=text], input[type=password] {
            width: 100%; padding: 8px; margin: 8px 0;
            border: 1px solid #ccc; border-radius: 5px;
        }
        input[type=submit] {
            width: 100%; padding: 10px;
            background-color: #007BFF; border: none;
            border-radius: 5px; color: white;
            cursor: pointer; font-weight: bold;
        }
        input[type=submit]:hover { background-color: #0056b3; }
        .error { color: red; text-align: center; }
        label { font-size: 14px; }
    </style>
</head>
<body>
    <form action="" method="POST">
        <h2>Login</h2>
        <?php if ($login_error) echo "<p class='error'>$login_error</p>"; ?>
        <label>Username:</label>
        <input type="text" name="username" required value="<?php echo $_COOKIE['rememberUser'] ?? ''; ?>">
        
        <label>Password:</label>
        <input type="password" name="password" required>
        
        <label><input type="checkbox" name="remember"> Remember Me</label><br><br>
        
        <input type="submit" value="Login">
    </form>
</body>
</html>