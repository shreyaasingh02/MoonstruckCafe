<?php
require 'db.php';
?>

<?php include 'includes/header.php'; ?>

<style>
/* 🌙 RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

/* 🌌 PAGE BACKGROUND */
body {
  background: radial-gradient(circle at top, #2b1b10 0%, #121212 100%);
  color: #f5f5f5;
  overflow-x: hidden;
}

/* 🎉 MAIN CONTAINER */
.events-container {
  max-width: 1000px;
  margin: 120px auto;
  padding: 40px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* ✨ HEADING */
.events-container h2 {
  font-size: 2.5rem;
  color: #ffcc66;
  margin-bottom: 30px;
  position: relative;
  text-align: center;
  letter-spacing: 1px;
}
.events-container h2::after {
  content: "";
  position: absolute;
  width: 80px;
  height: 3px;
  background: linear-gradient(90deg, #ffb347, #ffcc33);
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  border-radius: 2px;
}

/* 🪩 EVENT CARD */
.event-item {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 20px;
  backdrop-filter: blur(8px);
  box-shadow: 0 0 30px rgba(255,179,71,0.1);
  overflow: hidden;
  display: flex;
  flex-direction: row;
  align-items: stretch;
  margin-bottom: 30px;
  transition: all 0.3s ease;
}

.event-item:hover {
  transform: translateY(-6px);
  box-shadow: 0 0 40px rgba(255,179,71,0.25);
}

/* 🖼️ EVENT IMAGE */
.event-img {
  width: 40%;
  min-height: 220px;
  object-fit: cover;
  border-right: 1px solid rgba(255,255,255,0.1);
}

/* 📝 EVENT DETAILS */
.event-content {
  padding: 25px 30px;
  width: 60%;
}

.event-content h3 {
  color: #ffcc66;
  font-size: 1.5rem;
  margin-bottom: 10px;
}

.event-content p {
  font-size: 0.95rem;
  line-height: 1.6;
  color: #ddd;
  margin-bottom: 15px;
}

.event-content small {
  color: #bbb;
  font-size: 0.85rem;
  letter-spacing: 0.5px;
}

/* 🪄 EMPTY MESSAGE */
.no-events {
  text-align: center;
  color: #ccc;
  font-size: 1.1rem;
  background: rgba(255,255,255,0.05);
  padding: 20px 40px;
  border-radius: 15px;
  border: 1px solid rgba(255,255,255,0.1);
}

/* 📱 RESPONSIVE */
@media (max-width: 768px) {
  .event-item {
    flex-direction: column;
  }
  .event-img {
    width: 100%;
    border-right: none;
    border-bottom: 1px solid rgba(255,255,255,0.1);
  }
  .event-content {
    width: 100%;
  }
}
</style>

<div class="events-container">
  <h2>Upcoming Events</h2>

  <?php
  $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");
  $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

  if ($events) {
      foreach ($events as $e) {
          // Placeholder image if event doesn’t have one
          $image = !empty($e['image']) ? $e['image'] : 'assets/img/default-event.jpg';
          
          echo "
          <div class='event-item'>
            <img src='$image' alt='Event Image' class='event-img'>
            <div class='event-content'>
              <h3>{$e['title']}</h3>
              <p>{$e['description']}</p>
              <small>📅 Date: " . date('F j, Y', strtotime($e['event_date'])) . "</small>
            </div>
          </div>";
      }
  } else {
      echo "<p class='no-events'>No events added yet. Stay tuned for our next gathering ☕✨</p>";
  }
  ?>
</div>

<?php include 'includes/footer.php'; ?>
