<?php
session_start();
require_once "db.php";

$message = '';

// Redirect with success message from register
if (isset($_SESSION['success_message'])) {
    $message = "<span style='color: green;'>" . $_SESSION['success_message'] . "</span>";
    unset($_SESSION['success_message']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "<span style='color: red;'>❌ All fields are required.</span>";
    } else {
        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $username;
                header("Location: vote.php");
                exit;
            } else {
                $message = "<span style='color: red;'>❌ Invalid password.</span>";
            }
        } else {
            $message = "<span style='color: red;'>❌ Your username has not been found in the database.</span>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VoteVibe Login</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="container">
    <div class="login-form">
      <h1>Login</h1>
      <div class="message"><?= $message ?></div>
      <form method="POST" action="login.php" novalidate>
        <input type="text" name="username" placeholder="Username" required autocomplete="username" />
        <input type="password" name="password" placeholder="Password" required autocomplete="current-password" />
        <button type="submit">Login</button>
      </form>
      <div class="register-link">
        Don't have an account? <a href="register.php">Register here</a>
      </div>
    </div>
    <div class="logo">
      <img src="images/Scc.png" alt="School Logo" />
    </div>
  </div>
</body>
</html>
