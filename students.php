<?php
include "connection.php";

// Insert student
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $course = $_POST['course'];

    $stmt = $conn->prepare("INSERT INTO students (name, email, age, course) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $name, $email, $age, $course);
    $stmt->execute();
}

// Delete student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id = $id");
}

// Search
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM students WHERE name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM students";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student DB</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            background: #f7f9fc;
        }
        h2 {
            color: #004aad;
        }
        form {
            margin-bottom: 30px;
            padding: 15px;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        input[type="text"], input[type="number"], input[type="email"] {
            padding: 8px;
            width: 200px;
            margin: 5px;
        }
        button {
            padding: 8px 12px;
            background: #004aad;
            color: white;
            border: none;
            cursor: pointer;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }
        th {
            background: #004aad;
            color: white;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 4px 8px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>📘 Student Management System</h2>

<!-- Insert Form -->
<form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="number" name="age" placeholder="Age">
    <input type="text" name="course" placeholder="Course">
    <button type="submit" name="add">Add Student</button>
</form>

<!-- Search Form -->
<form method="GET">
    <input type="text" name="search" placeholder="Search by name" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<!-- Student Table -->
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Course</th>
        <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row["id"] ?></td>
            <td><?= htmlspecialchars($row["name"]) ?></td>
            <td><?= htmlspecialchars($row["email"]) ?></td>
            <td><?= $row["age"] ?></td>
            <td><?= htmlspecialchars($row["course"]) ?></td>
            <td>
                <a href="?delete=<?= $row["id"] ?>" onclick="return confirm('Delete this student?');">
                    <button class="delete-btn">Delete</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="6">No students found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
