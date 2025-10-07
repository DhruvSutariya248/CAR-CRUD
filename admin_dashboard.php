<?php
session_start();
include "user.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Delete
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM users WHERE id={$_GET['delete']} AND role='user'");
}

// Toggle status
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $res = $conn->query("SELECT status FROM users WHERE id=$id");
    $user = $res->fetch_assoc();
    $newStatus = ($user['status'] == 'Active') ? 'Inactive' : 'Active';
    $conn->query("UPDATE users SET status='$newStatus' WHERE id=$id");
}

// Search
$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE role='user' AND (name LIKE ? OR email LIKE ?)");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $users = $stmt->get_result();
} else {
    $users = $conn->query("SELECT * FROM users WHERE role='user'");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f0f3f7; }
        h2 { color: #004aad; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
            box-shadow: 0 0 10px #ccc;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #004aad;
            color: white;
        }
        input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ccc;
            margin-right: 10px;
        }
        button {
            padding: 7px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .delete { background: #e74c3c; color: white; }
        .edit { background: #ffc107; color: black; }
        .toggle { background: #3498db; color: white; }
        .logout { float: right; background: #004aad; color: white; }
    </style>
</head>
<body>
<a href="add_user.php"><button style="margin-top: 20px;">Add New User</button></a>

<h2>Admin Dashboard</h2>
<a href="admin_logout.php"><button class="logout">Logout</button></a>

<form method="GET">
    <input type="text" name="search" placeholder="Search user by name/email" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Status</th>
        <th>Toggle</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>
    <?php while ($row = $users->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td><?= htmlspecialchars($row['email']); ?></td>
        <td><?= $row['status']; ?></td>
        <td><a href="?toggle=<?= $row['id']; ?>"><button class="toggle"><?= $row['status'] == 'Active' ? 'Deactivate' : 'Activate' ?></button></a></td>
        <td><a href="edit_user.php?id=<?= $row['id']; ?>"><button class="edit">Edit</button></a></td>
        <td><a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure?')"><button class="delete">Delete</button></a></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
