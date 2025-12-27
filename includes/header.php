<style>
  /* ===== 🌙 Elegant Hanging Header ===== */
.navbar {
  position: fixed;
  top: 25px;
  left: 50%;
  transform: translateX(-50%);
  width: 50%;
  background: rgba(44, 31, 19, 0.95);
  backdrop-filter: blur(10px);
  box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
  border-radius: 50px;
  z-index: 1000;
  transition: all 0.3s ease;
}

.navbar.scrolled {
  top: 0;
  width: 100%;
  border-radius: 0;
  background: rgba(255, 255, 255, 0.95);
  box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
}

.navbar .container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 30px;
}

/* ===== BRAND LOGO ===== */
.brand img {
  height: 55px;
  width: auto;
  border-radius: 50%;
  transition: transform 0.3s ease;
}

.brand img:hover {
  transform: scale(1.05);
}

/* ===== NAV LINKS ===== */
nav a {
  margin: 0 12px;
  text-decoration: none;
  color: #c8babaff;
  font-weight: 500;
  font-size: 1rem;
  transition: color 0.3s ease, transform 0.2s ease;
  position: relative;
}

nav a::after {
  content: "";
  position: absolute;
  bottom: -5px;
  left: 0;
  width: 0;
  height: 2px;
  background-color: #d49a6a;
  transition: width 0.3s ease;
}

nav a:hover {
  color: #b97b4f;
  transform: translateY(-1px);
}

nav a:hover::after {
  width: 100%;
}

/* ===== RESPONSIVE NAV ===== */
@media (max-width: 768px) {
  .navbar {
    width: 95%;
  }

  nav {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
  }

  nav a {
    margin: 6px 10px;
  }

  .brand img {
    height: 45px;
  }
}

</style>
<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MoonStruck Cafe</title>

  <!-- Link to your CSS file -->
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="navbar">
    <div class="container">
      <h1 class="brand">
        <a href="index.php">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQ12XrBydEns_Pr4Amg8IpIxkM3rPBg6WsGw&s" alt="MoonStruck Cafe Logo">
        </a>
      </h1>
      <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="outlets.php">Outlets</a>
        <a href="tables.php">Reserve</a>
        <a href="event.php">Events</a>
        <a href="gallery.php">Gallery</a>
        <a href="about.php">About</a>

        <?php if (!empty($_SESSION['user'])): ?>
          <a href="logout.php">Logout</a>
          <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="admin/event_admin.php">Admin</a>
          <?php endif; ?>
        <?php else: ?>
          <a href="login.php">Login</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="container">
