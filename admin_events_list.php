<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// ---------------------- DELETE EVENT ----------------------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $del = $pdo->prepare("DELETE FROM events WHERE id=?");
    $del->execute([$id]);

    $message = "🗑 Event deleted successfully!";
}

// ---------------------- LOAD EVENT FOR EDIT ----------------------
$editEvent = null;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    $stmt = $pdo->prepare("SELECT * FROM events WHERE id=?");
    $stmt->execute([$id]);
    $editEvent = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ---------------------- UPDATE EVENT ----------------------
if (isset($_POST['update_event'])) {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = trim($_POST['event_date']);
    $image = trim($_POST['image']);

    $up = $pdo->prepare("UPDATE events SET title=?, description=?, event_date=?, image=? WHERE id=?");
    $up->execute([$title, $description, $event_date, $image, $id]);

    $message = "✅ Event updated successfully!";
    $editEvent = null; // Hide form after update
}

// ---------------------- GET ALL EVENTS ----------------------
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>

<main style="padding-top:14vh; width:90%; margin:auto; font-family:Fredoka;">

    <h2 style="text-align:center; color:#6f4e37;">Manage Events</h2>

    <?php if ($message): ?>
        <p style="text-align:center; color:green; font-weight:bold;"><?= $message; ?></p>
    <?php endif; ?>

    <div style="margin:20px 0;">
        <a href="event_admin.php" style="padding:10px 20px; background:#6f4e37; color:white; border-radius:8px; text-decoration:none;">+ Add New Event</a>
    </div>

    <!-- EDIT FORM (only shown when edit is clicked) -->
    <?php if ($editEvent): ?>
        <div style="background:white; padding:25px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); margin-bottom:30px;">
            <h3 style="text-align:center; color:#6f4e37;">Edit Event</h3>

            <form method="POST" style="display:flex; flex-direction:column; gap:15px;">

                <input type="hidden" name="id" value="<?= $editEvent['id']; ?>">

                <label>Image URL:</label>
                <input type="text" name="image" value="<?= $editEvent['image']; ?>" required>

                <label>Event Title:</label>
                <input type="text" name="title" value="<?= htmlspecialchars($editEvent['title']); ?>" required>

                <label>Description:</label>
                <textarea name="description" rows="3" required><?= htmlspecialchars($editEvent['description']); ?></textarea>

                <label>Event Date:</label>
                <input type="date" name="event_date" value="<?= $editEvent['event_date']; ?>" required>

                <button type="submit" name="update_event"
                        style="padding:12px; background:#6f4e37; color:white; border:none; border-radius:8px;">
                    Update Event
                </button>
            </form>
        </div>
    <?php endif; ?>

    <!-- EVENTS TABLE -->
    <table style="width:100%; border-collapse:collapse; margin-top:20px;">
        <tr style="background:#f2e4d9;">
            <th style="padding:10px;">Image</th>
            <th style="padding:10px;">Title</th>
            <th style="padding:10px;">Date</th>
            <th style="padding:10px;">Description</th>
            <th style="padding:10px;">Actions</th>
        </tr>

        <?php foreach ($events as $e): ?>
            <tr style="border-bottom:1px solid #ccc;">
                <td style="padding:10px;">
                    <img src="<?= $e['image']; ?>" style="width:80px; height:60px; object-fit:cover; border-radius:6px;">
                </td>

                <td style="padding:10px;"><?= htmlspecialchars($e['title']); ?></td>

                <td style="padding:10px;"><?= date("F j, Y", strtotime($e['event_date'])); ?></td>

                <td style="padding:10px;"><?= substr($e['description'], 0, 60) . "…"; ?></td>

                <td style="padding:10px;">
                    <a href="admin_events_list.php?edit=<?= $e['id']; ?>"
                       style="padding:6px 10px; background:#4a7bd0; color:white; border-radius:5px; text-decoration:none; margin-right:5px;">
                        Edit
                    </a>

                    <a href="admin_events_list.php?delete=<?= $e['id']; ?>"
                       onclick="return confirm('Delete this event?');"
                       style="padding:6px 10px; background:#d9534f; color:white; border-radius:5px; text-decoration:none;">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</main>

<?php include 'includes/footer.php'; ?>
