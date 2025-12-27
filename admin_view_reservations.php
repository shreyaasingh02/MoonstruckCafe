<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}
include('db.php');
?>

<?php include 'includes/header.php'; ?>

<main style="padding-top: 14vh;">
  <h2 style="text-align:center;">All Reservations</h2>

  <table border="1" cellpadding="8" cellspacing="0" style="margin:20px auto; border-collapse:collapse; width:90%; text-align:center;">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Party Size</th>
        <th>Date</th>
        <th>Time</th>
        <th>Note</th>
    </tr>
    <?php
    $query = "SELECT * FROM reservations ORDER BY date DESC, time DESC";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".htmlspecialchars($row['id'])."</td>
                    <td>".htmlspecialchars($row['name'])."</td>
                    <td>".htmlspecialchars($row['email'])."</td>
                    <td>".htmlspecialchars($row['phone'])."</td>
                    <td>".htmlspecialchars($row['party_size'])."</td>
                    <td>".htmlspecialchars($row['date'])."</td>
                    <td>".htmlspecialchars($row['time'])."</td>
                    <td>".htmlspecialchars($row['note'])."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No reservations found.</td></tr>";
    }
    ?>
  </table>

  <div style="text-align:center;">
    <a href="admin_dashboard.php" class="btn-primary" style="padding:10px 18px;">Back to Dashboard</a>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
