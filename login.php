<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Fetch user from database
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_name"] = $user["full_name"];
            header("Location: welcome.php");
            exit();
        } else {
            $error = "❌ Incorrect password.";
        }
    } else {
        $error = "❌ Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | AUTOWORLD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f0f3f7;
      color: #333;
    }
    header {
      background-color: #004aad;
      color: white;
      padding: 30px;
      text-align: center;
    }
    nav {
      background-color: #003c8f;
      padding: 15px;
      text-align: center;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
      font-size: 16px;
    }
    nav a:hover {
      color: #ffcc00;
    }
    main {
      max-width: 600px;
      margin: 30px auto;
      padding: 30px;
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      font-size: 26px;
      color: #003c8f;
      margin-bottom: 20px;
      text-align: center;
    }
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }
    button {
      background-color: #004aad;
      color: white;
      border: none;
      padding: 12px 20px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
    }
    button:hover {
      background-color: #003c8f;
    }
    .alert {
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 15px;
      font-size: 14px;
    }
    .alert-error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
    .link {
      text-align: center;
      margin-top: 15px;
    }
    .link a {
      color: #004aad;
      text-decoration: none;
    }
    .link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <header>
    <h1>Welcome to AUTOWORLD</h1>
    <p>Find Your Perfect Ride – All the Details You Need in One Place</p>
  </header>

  <nav>
    <a href="page1.php">Home</a>
    <a href="Page02.php">All Cars</a>
    <a href="page03.php">Car Detail</a>
    <a href="page04.php">By Brand</a>
    <a href="page05.php">By Type</a>
    <a href="page06.php">Compare</a>
    <a href="page07.php">Reviews</a>
    <a href="page08.php">Buying Guide</a>
    <a href="page09.php">Upcoming</a>
    <a href="page10.php">Contact</a>
    <a href="faq.php">FAQs</a>
    <a href="signup.php">Sign Up</a>
    <a href="login.php">Login</a>
  </nav>

  <main>
    <h2>Login to Your Account</h2>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>

    <div class="link">
      Don’t have an account? <a href="signup.php">Create one</a>
    </div>
  </main>
</body>
</html>
