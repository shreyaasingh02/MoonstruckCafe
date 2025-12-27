<style>
  body {
  background: radial-gradient(circle at top, #2b1b10 0%, #121212 100%);
  }
  /* 🌙 About Us Page Styling */
.about-container {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 60px 20px;
  background: radial-gradient(circle at top, #2b1b10 0%, #121212 100%);
  color: #f1f1f1;
  min-height: 80vh;
}

.about-card {
  background: rgba(255, 255, 255, 0.07);
  backdrop-filter: blur(12px);
  border-radius: 16px;
  padding: 40px;
  max-width: 900px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
  text-align: center;
  animation: fadeIn 1s ease-in-out;
}

.about-title {
  font-size: 2rem;
  font-weight: bold;
  color: #ffce7a;
  margin-bottom: 20px;
  letter-spacing: 1px;
}

.about-text {
  font-size: 1.1rem;
  line-height: 1.8;
  color: #e6e6e6;
  margin-bottom: 20px;
}

.about-image {
  margin-top: 30px;
}

.about-image img {
  width: 100%;
  max-width: 700px;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(255, 255, 255, 0.1);
  transition: transform 0.4s ease;
}

.about-image img:hover {
  transform: scale(1.05);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}

</style>
<?php include 'includes/header.php'; ?>

<div class="about-container">
  <div class="about-card">
    <h2 class="about-title">☕ About MoonStruck Cafe 🌙</h2>
    <p class="about-text">
      At <strong>MoonStruck Cafe</strong>, every cup is brewed with care, passion, and a touch of magic.
      We believe coffee is more than a drink — it’s an experience shared between friends,
      laughter, and late-night dreams.
    </p>
    <p class="about-text">
      Our cozy ambiance, handcrafted brews, and freshly baked treats make us the perfect spot to unwind,
      work, or just sip and smile. Whether you’re a latte lover or a cappuccino connoisseur,
      you’ll always find something special here.
    </p>
    <div class="about-image">
      <img src="https://images.jdmagicbox.com/v2/comp/chennai/q6/044pxx44.xx44.240808140918.b8q6/catalogue/manana-cafe-chennai-coffee-shops-jsejphof2l.jpg" alt="MoonStruck Cafe Interior">
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
