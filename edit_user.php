<?php
session_start();
include "user.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'] ?? 0;
$user = $conn->query("SELECT * FROM users WHERE id=$id AND role='user'")->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, status=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $status, $id);
    $stmt->execute();

    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { font-family: Arial; background: #f0f3f7; padding: 40px; }
        form {
            background: white;
            padding: 30px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 0 10px #ccc;
            border-radius: 10px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 20px;
            background: #004aad;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<form method="POST">
    <h2>Edit User</h2>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
