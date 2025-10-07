<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION["user_name"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome | AUTOWORLD</title>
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
      max-width: 800px;
      margin: 30px auto;
      padding: 30px;
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    h2 {
      font-size: 28px;
      color: #004aad;
    }
    p {
      font-size: 18px;
      margin-top: 10px;
    }
    a.logout-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 25px;
      background-color: #dc3545;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
    a.logout-btn:hover {
      background-color: #c82333;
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
    <a href="logout.php">Logout</a>
  </nav>

  <main>
    <h2>Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!</h2>
    <p>You have successfully logged in to AUTOWORLD.</p>
    <a class="logout-btn" href="logout.php">Logout</a>
  </main>
</body>
</html>
