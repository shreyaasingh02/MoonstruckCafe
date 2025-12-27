<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

<?php include 'includes/header.php'; ?>

<main style="padding-top: 14vh; text-align:center;">
  <h1 style="font-family: Fredoka;">Welcome, <?php echo $_SESSION['admin_name']; ?>!</h1>
  <p style="color:#555;">You are logged in as <strong><?php echo $_SESSION['admin_email']; ?></strong></p>

  <div style="margin-top:30px;">
    <a href="event_admin.php" class="btn-primary" style="padding:10px 18px;">Add Events</a>
    <a href="admin_events_list.php" class="btn">View Events</a>
    <a href="admin_view_reservations.php" class="btn-primary" style="padding:10px 18px;">View Reservations</a>
    <a href="logout.php" class="btn-secondary" style="padding:10px 18px;">Logout</a>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
