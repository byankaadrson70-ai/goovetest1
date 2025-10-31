<?php
session_start();
require_once 'conniction.php'; // Using require_once to include the connection

$registration_error = '';
$registration_success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $registration_error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registration_error = "Invalid email format.";
    } else {
        // Check if username or email already exists
        $stmt = $coon->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        if ($stmt === false) {
            die("Prepare failed: (" . $coon->errno . ") " . $coon->error);
        }
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $registration_error = "Username or email already taken.";
            $stmt->close(); // Close statement here
            $coon->close(); // Close connection here
        } else {
            // Close the first statement before preparing a new one
            $stmt->close();

            // Store the password in plaintext for the simulation
            $plaintext_password = $password;

            // Insert new user
            $stmt_insert = $coon->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            if ($stmt_insert === false) {
                die("Insert Prepare failed: (" . $coon->errno . ") " . $coon->error);
            }
            $stmt_insert->bind_param("sss", $username, $email, $plaintext_password);

            if ($stmt_insert->execute()) {
                $registration_success = "Registration successful! You can now <a href='/malwer/auth/index.php'>login</a>.";
            } else {
                $registration_error = "Something went wrong. Please try again later.";
            }
            $stmt_insert->close();
            $coon->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f0f2f5; }
        .container { background-color: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); width: 400px; }
        h2 { text-align: center; margin-bottom: 1.5rem; }
        form { display: flex; flex-direction: column; }
        input { padding: 0.75rem; margin-bottom: 1rem; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 0.75rem; background-color: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        button:hover { background-color: #218838; }
        .message { text-align: center; margin-top: 1rem; }
        .error { color: red; }
        .success { color: green; }
        .login-link { text-align: center; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <?php if (!empty($registration_error)): ?>
            <p class="message error"><?php echo $registration_error; ?></p>
        <?php endif; ?>
        <?php if (!empty($registration_success)): ?>
            <p class="message success"><?php echo $registration_success; ?></p>
        <?php else: ?>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
            </form>
            <p class="login-link">Already have an account? <a href="/malwer/auth/index.php">Login here</a></p>
        <?php endif; ?>
    </div>
</body>
</html>