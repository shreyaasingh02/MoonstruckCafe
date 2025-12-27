<?php include 'includes/header.php'; ?>

<style>
/* 🌙 DARK THEME OUTLETS PAGE */
body {
  background: radial-gradient(circle at top, #2b1b10 0%, #121212 100%);
  color: #f5f5f5;
  font-family: "Poppins", sans-serif;
  overflow-x: hidden;
  margin: 0;
  padding: 0;
}

/* ✨ SECTION */
.outlets {
  text-align: center;
  padding: 90px 20px;
}

.outlets h2 {
  font-size: 2.8rem;
  color: #ffcc80;
  margin-bottom: 50px;
  letter-spacing: 1px;
  position: relative;
}

.outlets h2::after {
  content: "";
  position: absolute;
  width: 80px;
  height: 3px;
  background: linear-gradient(90deg, #ffb347, #ffcc33);
  left: 50%;
  transform: translateX(-50%);
  bottom: -15px;
  border-radius: 2px;
}

/* ☕ OUTLET CARDS */
.outlet-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 40px;
}

.outlet-card {
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 18px;
  width: 310px;
  overflow: hidden;
  text-align: center;
  backdrop-filter: blur(5px);
  transition: all 0.4s ease;
  box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
}

.outlet-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 0 40px rgba(255, 179, 71, 0.3);
}

.outlet-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.outlet-card h3 {
  color: #ffcc66;
  font-size: 1.3rem;
  margin-top: 15px;
}

.outlet-card p {
  color: #d8d8d8;
  font-size: 0.95rem;
  margin: 10px 20px 20px;
}

.view-btn {
  background: linear-gradient(90deg, #ffb347, #ffcc33);
  color: #000;
  border: none;
  padding: 10px 22px;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  margin-bottom: 20px;
  transition: all 0.3s ease;
}

.view-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 0 20px rgba(255, 179, 71, 0.8);
}

/* 🌒 POPUP MODAL */
.modal {
  display: none;
  position: fixed;
  z-index: 999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.7);
  justify-content: center;
  align-items: center;
  backdrop-filter: blur(6px);
}

.modal-content {
  background: rgba(30, 20, 15, 0.95);
  border-radius: 20px;
  padding: 40px;
  text-align: center;
  width: 90%;
  max-width: 500px;
  position: relative;
  box-shadow: 0 0 25px rgba(255,179,71,0.4);
  animation: fadeIn 0.3s ease;
}

.modal-content h3 {
  color: #ffcc66;
  font-size: 1.6rem;
  margin-bottom: 15px;
}

.modal-content p {
  color: #ddd;
  font-size: 1rem;
  margin-bottom: 25px;
  line-height: 1.5;
}

.modal-content img {
  width: 40px;
  height: 40px;
  cursor: pointer;
}

.close-btn {
  position: absolute;
  top: 15px;
  right: 20px;
  font-size: 1.4rem;
  color: #fff;
  cursor: pointer;
}

@keyframes fadeIn {
  from {opacity: 0; transform: scale(0.9);}
  to {opacity: 1; transform: scale(1);}
}

/* 📱 RESPONSIVE */
@media (max-width: 768px) {
  .outlet-container {flex-direction: column; align-items: center;}
}
</style>

<div class="outlets">
  <h2>Our Outlets</h2>
  <div class="outlet-container">
    <!-- OUTLET CARD 1 -->
    <div class="outlet-card">
      <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24" alt="Outlet 1">
      <h3>Mumbai Branch</h3>
      <p>A cozy urban outlet serving rich aroma coffees and treats.</p>
      <button class="view-btn" onclick="openModal('Mumbai Branch', 'Located in the heart of Mumbai. Perfect for quick meets or calm evenings.', 'https://cdn-icons-png.flaticon.com/512/684/684908.png')">View Details</button>
    </div>

    <!-- OUTLET CARD 2 -->
    <div class="outlet-card">
      <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5" alt="Outlet 2">
      <h3>Delhi Branch</h3>
      <p>Warm interiors with the best desserts and seasonal specials.</p>
      <button class="view-btn" onclick="openModal('Delhi Branch', 'Experience an elegant dining experience in Delhi with our signature menu.', 'https://cdn-icons-png.flaticon.com/512/684/684908.png')">View Details</button>
    </div>

    <!-- OUTLET CARD 3 -->
    <div class="outlet-card">
      <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836" alt="Outlet 3">
      <h3>Bangalore Branch</h3>
      <p>Modern vibes, cozy corners, and refreshing mocktails.</p>
      <button class="view-btn" onclick="openModal('Bangalore Branch', 'Our Bangalore cafe combines creativity, taste, and calm ambience.', 'https://cdn-icons-png.flaticon.com/512/684/684908.png')">View Details</button>
    </div>
  </div>
</div>

<!-- 🌕 POPUP MODAL STRUCTURE -->
<div id="outletModal" class="modal">
  <div class="modal-content">
    <span class="close-btn" onclick="closeModal()">&times;</span>
    <h3 id="modalTitle"></h3>
    <p id="modalDescription"></p>
    <img id="mapIcon" src="" alt="Map Icon">
    <iframe 
      id="modalMap"
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8354345093647!2d144.95565131531693!3d-37.81732397975171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzfCsDQ5JzAyLjQiUyAxNDTCsDU3JzI2LjQiRQ!5e0!3m2!1sen!2sin!4v1234567890"
      width="100%"
      height="300"
      style="border:0; border-radius:10px; margin-top:10px;"
      allowfullscreen=""
      loading="lazy">
    </iframe>
  </div>
</div>

<script>
function openModal(title, desc, iconSrc) {
  document.getElementById("modalTitle").innerText = title;
  document.getElementById("modalDescription").innerText = desc;
  document.getElementById("mapIcon").src = iconSrc; // You’ll add your map icon src later
  // document.getElementById("modalMap").src = mapUrl;
  document.getElementById("outletModal").style.display = "flex";
}

// openModal(
//   "Outlet 1",
//   "Near City Center Mall",
//   "images/map-icon.png",
//   "https://www.google.com/maps/embed?pb=YOUR_LONG_URL"
// );

function closeModal() {
  document.getElementById("outletModal").style.display = "none";
}
</script>

<?php include 'includes/footer.php'; ?>
