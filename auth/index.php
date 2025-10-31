<?php
session_start();
require_once 'conniction.php';

$login_error = '';
$login_message = '';

// If user is already logged in, you can redirect them to a welcome page
if (isset($_SESSION['user_id'])) {
    // For example: header("Location: home.php");
    // exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['login_username']);
    $password = trim($_POST['login_password']);

    if (empty($username) || empty($password)) {
        $login_error = "Please enter both username and password.";
    } else {
        $stmt = $coon->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $username, $hashed_password);
            $stmt->fetch();

            if ($password === $hashed_password) { // Plaintext comparison for simulation
                // Password is correct, start a new session
                session_regenerate_id();
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                
                header("Location: /malwer/html/index.php");
                exit();

            } else {
                $login_error = "Invalid username or password.";
            }
        } else {
            $login_error = "Invalid username or password.";
        }
        $stmt->close();
    }
    $coon->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f0f2f5; }
        .container { background-color: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); width: 400px; }
        h2 { text-align: center; margin-bottom: 1.5rem; }
        form { display: flex; flex-direction: column; }
        input { padding: 0.75rem; margin-bottom: 1rem; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 0.75rem; background-color: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        button:hover { background-color: #0056b3; }
        .message { text-align: center; margin-top: 1rem; }
        .error { color: red; }
        .success { color: green; }
        .switch-form { text-align: center; margin-top: 1rem; }
    </style>
</head>
<body>

    <div class="container">
        <div id="login-form">
            <h2>Login</h2>
            <?php if (!empty($login_message)): ?>
                <p class="message success"><?php echo $login_message; ?></p>
                <p class="switch-form"><a href="/malwer/auth/logout.php">Logout</a></p>
            <?php else: ?>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <input type="text" name="login_username" placeholder="Username" required>
                    <input type="password" name="login_password" placeholder="Password" required>
                    <button type="submit" name="login">Login</button>
                </form>
                <?php if (!empty($login_error)): ?>
                    <p class="message error"><?php echo $login_error; ?></p>
                <?php endif; ?>
                <p class="switch-form">Don't have an account? <a href="/malwer/auth/register.php">Register here</a></p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>