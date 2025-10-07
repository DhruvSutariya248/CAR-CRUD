<?php
include "event_management.php";

$message = "";

// INSERT
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['event_date'];
    $status = $_POST['status'];
    $venue = $_POST['venue'];

    $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, status, venue) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $desc, $date, $status, $venue);
    $stmt->execute();
    $message = "✅ Event added successfully!";
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['event_date'];
    $status = $_POST['status'];
    $venue = $_POST['venue'];

    $stmt = $conn->prepare("UPDATE events SET title=?, description=?, event_date=?, status=?, venue=? WHERE id=?");
    $stmt->bind_param("sssssi", $title, $desc, $date, $status, $venue, $id);
    $stmt->execute();
    $message = "✅ Event updated!";
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM events WHERE id=$id");
    $message = "🗑️ Event deleted.";
}

// GET event for edit
$edit_event = null;
if (isset($_GET['edit'])) {
    $eid = $_GET['edit'];
    $res = $conn->query("SELECT * FROM events WHERE id=$eid");
    $edit_event = $res->fetch_assoc();
}

// SEARCH
$search = $_GET['search'] ?? '';
if (!empty($search)) {
    $stmt = $conn->prepare("SELECT * FROM events WHERE title LIKE ? OR venue LIKE ? OR status LIKE ? ORDER BY event_date DESC");
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $events = $stmt->get_result();
} else {
    $events = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Manager</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        h2 { color: #004aad; }
        form { background: #fff; padding: 15px; margin-bottom: 30px; border-radius: 6px; }
        input, textarea, select { padding: 8px; margin: 5px 0; width: 100%; }
        button { padding: 10px 15px; background: #004aad; color: white; border: none; cursor: pointer; margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #004aad; color: white; }
        .msg { background: #d4edda; padding: 10px; color: #155724; margin-bottom: 20px; border-radius: 5px; }
        .delete { background: #dc3545; }
        .edit { background: #ffc107; color: black; }
        .search-box { margin: 20px 0; }
    </style>
</head>
<body>

<h2>📅 Event Management System</h2>

<?php if ($message): ?>
    <div class="msg"><?= $message ?></div>
<?php endif; ?>

<!-- 🔍 Search Form -->
<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search by title, venue, or status..." value="<?= htmlspecialchars($search) ?>" style="padding:8px; width: 60%;">
    <button type="submit" style="padding:8px 12px;">Search</button>
</form>

<!-- ➕ Event Form -->
<form method="POST">
    <input type="hidden" name="id" value="<?= $edit_event['id'] ?? '' ?>">
    
    <label>Title:</label>
    <input type="text" name="title" required value="<?= $edit_event['title'] ?? '' ?>">

    <label>Description:</label>
    <textarea name="description"><?= $edit_event['description'] ?? '' ?></textarea>

    <label>Date:</label>
    <input type="date" name="event_date" required value="<?= $edit_event['event_date'] ?? '' ?>">

    <label>Status:</label>
    <select name="status">
        <option <?= (isset($edit_event) && $edit_event['status'] == 'Open') ? 'selected' : '' ?>>Open</option>
        <option <?= (isset($edit_event) && $edit_event['status'] == 'Closed') ? 'selected' : '' ?>>Closed</option>
    </select>

    <label>Venue:</label>
    <input type="text" name="venue" value="<?= $edit_event['venue'] ?? '' ?>">

    <button type="submit" name="<?= isset($edit_event) ? 'update' : 'add' ?>">
        <?= isset($edit_event) ? 'Update Event' : 'Add Event' ?>
    </button>
</form>

<!-- 📋 Event Table -->
<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Date</th>
        <th>Status</th>
        <th>Venue</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $events->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td><?= $row['event_date'] ?></td>
        <td><?= $row['status'] ?></td>
        <td><?= htmlspecialchars($row['venue']) ?></td>
        <td>
            <a href="?edit=<?= $row['id'] ?>"><button class="edit">Edit</button></a>
            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this event?')">
                <button class="delete">Delete</button>
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
