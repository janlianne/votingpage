<?php
session_start();
require_once "db.php";

$message = '';

try {
    // Connect to DB
    $pdo = new PDO($dsn, $user, $pass, $options);

    // Handle POST (form submission)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        // Server-side validation
        if (empty($username) || empty($password) || empty($confirmPassword)) {
            $message = "<span style='color: red;'>❌ All fields are required.</span>";
        } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
            $message = "<span style='color: red;'>❌ Username must be letters and numbers only.</span>";
        } elseif ($password !== $confirmPassword) {
            $message = "<span style='color: red;'>❌ Passwords do not match.</span>";
        } else {
            // Check if username exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);

            if ($stmt->fetch()) {
                $message = "<span style='color: red;'>❌ Username already taken.</span>";
            } else {
                // Hash and insert user
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt->execute([$username, $hashedPassword]);

                // Set success message and redirect
                $_SESSION['success_message'] = "✅ Registration successful! You can now log in.";
                header("Location: login.php");
                exit;
            }
        }
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $message = "<span style='color: red;'>❌ Technical error. Please try again later.</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VoteVibe Register</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Arial', sans-serif;
      background: url('images/scc.jpg') no-repeat center center fixed;
      background-size: cover;
    }
    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .register-form {
      background: #fff;
      padding: 30px;
      border-top-left-radius: 10px;
      border-bottom-left-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      width: 320px;
    }
    .register-form h1 {
      margin-bottom: 20px;
      font-weight: bold;
      color: maroon;
    }
    .register-form input {
      display: block;
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 20px;
      border: 1px solid #800000;
      font-size: 14px;
    }
    .register-form button {
      width: 105%;
      padding: 10px;
      border-radius: 20px;
      border: none;
      background-color: maroon;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .register-form button:hover {
      background-color: #E8B5B8;
      color: #800000;
      font-weight: bold;
      border: 1px solid #800000;
    }
    .logo {
      background: maroon;
      padding: 30px;
      border-top-right-radius: 10px;
      border-bottom-right-radius: 10px;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .logo img {
      height: 340px;
      object-fit: contain;
    }
    .message {
      margin-bottom: 10px;
      font-size: 14px;
      min-height: 18px;
      text-align: center;
    }
    .error {
      color: red;
    }
    .login-link {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: black;
      font-weight: bold;
    }
    .login-link a {
      color: #800000;
      text-decoration: none;
    }
    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="register-form">
      <h1>Register</h1>
      <div class="message" id="message"><?= $message ?></div>
      <form id="registerForm" method="POST" action="register.php" novalidate>
        <input type="text" name="username" id="username" placeholder="Username" required autocomplete="username" />
        <input type="password" name="password" id="password" placeholder="Password" required autocomplete="new-password" />
        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required autocomplete="new-password" />
        <div id="error" class="error"></div>
        <button type="submit">Register</button>
      </form>
      <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
      </div>
    </div>
    <div class="logo">
      <img src="images/Scc.png" alt="School Logo" />
    </div>
  </div>

  <script>
    document.getElementById('registerForm').addEventListener('submit', function (e) {
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value.trim();
      const confirmPassword = document.getElementById('confirm_password').value.trim();
      const errorDiv = document.getElementById('error');
      const usernamePattern = /^[a-zA-Z0-9]+$/;

      if (!username || !password || !confirmPassword) {
        e.preventDefault();
        errorDiv.textContent = "All fields are required!";
        return;
      }

      if (!usernamePattern.test(username)) {
        e.preventDefault();
        errorDiv.textContent = "Username must be letters and numbers only!";
        return;
      }

      if (password !== confirmPassword) {
        e.preventDefault();
        errorDiv.textContent = "Passwords do not match!";
        return;
      }

      errorDiv.textContent = "";
    });
  </script>
</body>
</html>
