<?php
include "db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $dob = $_POST["dob"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    if ($password !== $confirm) {
        $error = "❌ Passwords do not match.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (full_name, dob, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $dob, $email, $hashed);

        if ($stmt->execute()) {
            $txt = fopen("users.txt", "a");
            fwrite($txt, "$name | $dob | $email | $hashed\n");
            fclose($txt);

            $success = "✅ Signup successful! Page will refresh in 3 seconds.";
            echo "<meta http-equiv='refresh' content='3'>";
        } else {
            $error = "❌ Email already exists or database error.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up | AUTOWORLD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* Same CSS from your website */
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
    input[type="text"],
    input[type="date"],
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
    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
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
    <h2>Create Your Account</h2>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="date" name="dob" placeholder="Date of Birth" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" id="password" placeholder="Password" required>
      <input type="password" name="confirm" id="confirm" placeholder="Confirm Password" required>
      <button type="submit">Sign Up</button>
    </form>

    <div class="link">
      Already have an account? <a href="login.php">Login here</a>
    </div>
  </main>
</body>
</html>
