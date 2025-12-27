<?php
session_start();
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check admin
    $query_admin = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
    $result_admin = mysqli_query($conn, $query_admin);

    if (mysqli_num_rows($result_admin) == 1) {
        $admin = mysqli_fetch_assoc($result_admin);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];

        header("Location: admin_dashboard.php");
        exit;
    }

    // Check user
    $query_user = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result_user = mysqli_query($conn, $query_user);

    if (mysqli_num_rows($result_user) == 1) {
        $user = mysqli_fetch_assoc($result_user);
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['email'] = $user['email'];

        header("Location: user_dashboard.php");
        exit;
    }

    // Invalid login
    echo "<script>alert('Invalid email or password!'); window.location.href='login.php';</script>";
}
?>
