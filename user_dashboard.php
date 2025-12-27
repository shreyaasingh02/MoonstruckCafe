<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

include('db.php');
$user_email = $_SESSION['email'];
?>

<h2>Your Reservations</h2>

<table border="1" cellpadding="8" cellspacing="0">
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
    $query = "SELECT * FROM reservations WHERE email='$user_email' ORDER BY date DESC, time DESC";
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
        echo "<tr><td colspan='8'>You have no reservations yet.</td></tr>";
    }
    ?>
</table>

<button onclick="location.href='tables.php'">Make a Reservation</button>
<button onclick="location.href='logout.php'">Logout</button>
