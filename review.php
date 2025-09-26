<?php
session_start();
require_once "db.php";

$message = '';

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}



$message = '';

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    // Positions list
    $positions = ["president", "vp", "secretary", "auditor", "media"];
    $votes = [];

    // Collect votes from POST safely
    foreach ($positions as $pos) {
        $votes[$pos . "_name"] = $_POST[$pos . "_name"] ?? null;
        $votes[$pos . "_party"] = $_POST[$pos . "_party"] ?? null;
    }

    // Check if user already voted
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM votes WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $alreadyVoted = $stmt->fetchColumn();

    if ($alreadyVoted) {
        $message = "❌ You have already submitted your vote.";
    } else {
        // Insert votes into DB
        $stmt = $pdo->prepare("INSERT INTO votes 
            (username, president_name, president_party, vp_name, vp_party, secretary_name, secretary_party, auditor_name, auditor_party, media_name, media_party)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $_SESSION['username'],
            $votes['president_name'], $votes['president_party'],
            $votes['vp_name'], $votes['vp_party'],
            $votes['secretary_name'], $votes['secretary_party'],
            $votes['auditor_name'], $votes['auditor_party'],
            $votes['media_name'], $votes['media_party'],
        ]);

        $message = "✅ Your vote has been successfully submitted.";
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    $message = "❌ Technical error. Please try again later.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Review Your Vote</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #b33;
      margin: 0;
      padding: 20px;
      color: #333;
    }
    .container {
      max-width: 600px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      text-align: center;
    }
    h2 {
      color: #b00;
      margin-bottom: 20px;
    }
    .review {
      text-align: left;
      margin-bottom: 20px;
    }
    .review h3 {
      color: #900;
      margin-bottom: 5px;
    }
    .review p {
      margin: 0 0 15px;
    }
    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 25px;
      background: #b00;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      text-decoration: none;
      cursor: pointer;
    }
    .btn:hover {
      background: #900;
    }
    .message {
      margin: 15px 0;
      font-weight: bold;
      color: <?= strpos($message, '❌') !== false ? 'red' : 'green' ?>;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Review Your Vote</h2>

    <div class="review">
      <?php
        foreach ($positions as $key) {
          $label = ucfirst($key);
          if ($key === "vp") $label = "Vice President";
          if ($key === "media") $label = "Mass Media";

          $name = htmlspecialchars($_POST[$key . "_name"] ?? "Not selected");
          $party = htmlspecialchars($_POST[$key . "_party"] ?? "");

          echo "<h3>$label:</h3>";
          echo "<p><strong>$name</strong> ($party)</p>";
        }
      ?>
    </div>

    <hr>

    <div class="message"><?= htmlspecialchars($message) ?></div>

    <?php if (strpos($message, 'successfully') !== false): ?>
      <h2>Thank you for voting!</h2>
      <p>Your vote has been successfully submitted.<br>
      Check your email or spam folder for confirmation.</p>
      <a href="index.php" class="btn">Back to Home</a>
    <?php else: ?>
      <a href="vote.php" class="btn">Back to Voting</a>
    <?php endif; ?>
  </div>
</body>
</html>
