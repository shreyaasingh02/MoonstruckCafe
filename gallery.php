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

/* 🌌 BACKGROUND */
body {
  background: radial-gradient(circle at top, #2b1b10 0%, #121212 100%);
  color: #f5f5f5;
  overflow-x: hidden;
}

/* 🖼️ MAIN CONTAINER */
.gallery-container {
  max-width: 1200px;
  margin: 120px auto;
  padding: 40px;
  text-align: center;
}

/* ✨ HEADING */
.gallery-container h2 {
  font-size: 2.5rem;
  color: #ffcc66;
  margin-bottom: 40px;
  position: relative;
  letter-spacing: 1px;
}
.gallery-container h2::after {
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

/* 🧱 GALLERY GRID */
.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
  justify-items: center;
}

/* 🖼️ GALLERY ITEM */
.gallery-item {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 15px;
  overflow: hidden;
  backdrop-filter: blur(8px);
  transition: all 0.4s ease;
  box-shadow: 0 0 25px rgba(255,179,71,0.1);
  width: 100%;
  max-width: 320px;
}

.gallery-item:hover {
  transform: translateY(-6px) scale(1.03);
  box-shadow: 0 0 40px rgba(255,179,71,0.25);
}

/* 📸 IMAGE */
.gallery-item img {
  width: 100%;
  height: 230px;
  object-fit: cover;
  display: block;
  transition: transform 0.5s ease;
}

.gallery-item:hover img {
  transform: scale(1.1);
}

/* 🏷️ CAPTION */
.gallery-item figcaption {
  background: rgba(0, 0, 0, 0.4);
  color: #ffcc66;
  padding: 12px 10px;
  font-size: 0.95rem;
  text-align: center;
  letter-spacing: 0.5px;
  border-top: 1px solid rgba(255,255,255,0.1);
}

/* 🪄 EMPTY MESSAGE */
.no-images {
  text-align: center;
  color: #ccc;
  font-size: 1.1rem;
  background: rgba(255,255,255,0.05);
  padding: 25px 40px;
  border-radius: 15px;
  border: 1px solid rgba(255,255,255,0.1);
}

/* 📱 RESPONSIVE */
@media (max-width: 600px) {
  .gallery-container {
    padding: 25px;
  }
  .gallery-item img {
    height: 200px;
  }
}
</style>

<div class="gallery-container">
  <h2>Our Gallery</h2>

  <?php
  $images = $pdo->query("SELECT * FROM gallery ORDER BY uploaded_at DESC")->fetchAll(PDO::FETCH_ASSOC);

  if ($images) {
      echo "<div class='gallery-grid'>";
      foreach ($images as $img) {
          $filename = htmlspecialchars($img['filename']);
          $caption = htmlspecialchars($img['caption']);
          echo "
          <figure class='gallery-item'>
            <img src='$filename' alt='$caption'>
            <figcaption>$caption</figcaption>
          </figure>";
      }
      echo "</div>";
  } else {
      echo "<p class='no-images'>No images uploaded yet ☕📸</p>";
  }
  ?>
</div>

<?php include 'includes/footer.php'; ?>
