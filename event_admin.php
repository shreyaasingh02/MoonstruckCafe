<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php';

// Restrict access to logged-in admin only
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = trim($_POST['event_date']);
    $created_at = date('Y-m-d H:i:s'); // ✅ auto timestamp
    $image = trim($_POST['image']);

    if ($title && $description && $event_date) {
        $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, image, created_at)
        VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $event_date, $image, $created_at]);
        $message = "✅ Event added successfully!";
    } else {
        $message = "⚠ Please fill all fields.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<main style="padding-top: 14vh; display: flex; justify-content: center; align-items: center; min-height: 70vh; background-color: #fff8f0; font-family: 'Fredoka', sans-serif;">
    <div style="background-color: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); padding: 30px; width: 90%; max-width: 550px;">
        <h2 style="text-align:center; color:#6f4e37; margin-bottom:20px;">Add New Event</h2>

        <?php if ($message): ?>
            <p style="text-align:center; color:<?php echo (strpos($message, '✅') !== false) ? 'green' : 'red'; ?>; font-weight:bold; margin-bottom:20px;">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="event_admin.php" style="display:flex; flex-direction:column; gap:15px;">
            <label style="font-weight:600; color:#4e342e;">Image URL:</label>
            <input type="text" name="image" placeholder="https://example.com/photo.jpg" required style="padding:10px; border:1px solid #d2b48c; border-radius:8px; background-color:#fffaf5; font-size:15px;">
             
            <label style="font-weight:600; color:#4e342e;">Event Title:</label>
            <input type="text" name="title" required 
                style="padding:10px; border:1px solid #d2b48c; border-radius:8px; background-color:#fffaf5; font-size:15px;">

            <label style="font-weight:600; color:#4e342e;">Description:</label>
            <textarea name="description" rows="4" required 
                style="padding:10px; border:1px solid #d2b48c; border-radius:8px; background-color:#fffaf5; resize:none; font-size:15px;"></textarea>

            <label style="font-weight:600; color:#4e342e;">Event Date:</label>
            <input type="date" name="event_date" required 
                style="padding:10px; border:1px solid #d2b48c; border-radius:8px; background-color:#fffaf5; font-size:15px;">

            <button type="submit" 
                style="padding:12px; background-color:#6f4e37; color:white; border:none; border-radius:8px; font-size:16px; font-weight:bold; cursor:pointer; transition:0.3s;">
                Add Event
            </button>
        </form>

    </div>
</main>

<div style="text-align:center;">
    <a href="admin_dashboard.php" class="btn-primary" style="color:#6f4e37; text-decoration:none; font-weight:600;">Back to Dashboard</a>
</div>

<?php include 'includes/footer.php'; ?>
