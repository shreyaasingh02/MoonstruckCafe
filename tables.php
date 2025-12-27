<?php include 'includes/header.php'; ?> <!-- header.php has <html>, <head>, <body> -->

<style>
/* 🌙 RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}
body {
  background: radial-gradient(circle at top, #2b1b10 0%, #121212 100%);
  color: #f5f5f5;
  display: flex;
  justify-content: center;   /* centers horizontally */
  align-items: center;       /* centers vertically */
  min-height: 100vh;         /* full viewport height */
  margin-top: 30px;
  overflow-x: hidden;
}
/* 🌌 CENTERING WRAPPER */
.main-content {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: calc(100vh - 120px); /* adjust if your header/footer has height */
  background: radial-gradient(circle at top, #2b1b10 0%, #121212 100%);
  color: #f5f5f5;
  padding: 40px 0;
}

/* ☕ RESERVATION BOX */
.reserve-container {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(8px);
  border-radius: 20px;
  padding: 50px 60px;
  width: 600px;
  text-align: center;
  box-shadow: 0 0 40px rgba(255, 179, 71, 0.15);
  animation: fadeIn 1.2s ease;
  transition: 0.3s ease;
}

.reserve-container:hover {
  transform: translateY(-4px);
  box-shadow: 0 0 60px rgba(255, 179, 71, 0.25);
}

.reserve-container h2 {
  font-size: 2rem;
  color: #ffcc66;
  margin-bottom: 25px;
  letter-spacing: 1px;
  position: relative;
}

.reserve-container h2::after {
  content: "";
  position: absolute;
  width: 70px;
  height: 3px;
  background: linear-gradient(90deg, #ffb347, #ffcc33);
  left: 50%;
  transform: translateX(-50%);
  bottom: -10px;
  border-radius: 2px;
}

/* 🌿 FORM STYLE */
form {
  display: flex;
  flex-direction: column;
  gap: 18px;
  margin-top: 25px;
}

input,
textarea {
  background: rgba(255, 255, 255, 0.08);
  border: none;
  padding: 14px 18px;
  border-radius: 10px;
  color: #fff;
  font-size: 15px;
  transition: all 0.3s ease;
}

input:focus,
textarea:focus {
  background: rgba(255, 255, 255, 0.15);
  outline: 1px solid #ffcc70;
}

textarea {
  resize: none;
  height: 100px;
}

button {
  background: linear-gradient(90deg, #ffb347, #ffcc33);
  border: none;
  color: #121212;
  padding: 14px;
  border-radius: 10px;
  font-weight: 600;
  font-size: 15px;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 0 15px rgba(255,179,71,0.4);
}

button:hover {
  transform: scale(1.05);
  box-shadow: 0 0 30px rgba(255,179,71,0.7);
}

/* ✅ SUCCESS MESSAGE */
.success-message {
  background: rgba(0, 255, 100, 0.1);
  color: #90ee90;
  border: 1px solid rgba(0, 255, 100, 0.4);
  padding: 12px;
  border-radius: 10px;
  margin-bottom: 20px;
  font-weight: 500;
  animation: fadeInUp 0.8s ease;
  box-shadow: 0 0 10px rgba(0,255,100,0.2);
}

/* ✨ ANIMATIONS */
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(40px);}
  to {opacity: 1; transform: translateY(0);}
}

@keyframes fadeInUp {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}

/* 📱 RESPONSIVE */
@media (max-width: 600px) {
  .reserve-container {
    width: 90%;
    padding: 35px 25px;
  }
}
</style>

<div class="main-content">
  <div class="reserve-container">
    <h2>Reserve a Table</h2>

    <?php
    require 'db.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $pdo->prepare("INSERT INTO reservations (name,email,phone,party_size,date,time,note) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([
            $_POST['name'], $_POST['email'], $_POST['phone'],
            $_POST['party_size'], $_POST['date'], $_POST['time'], $_POST['note']
        ]);
        echo "<div class='success-message'>🎉 Reservation saved successfully! We'll confirm shortly.</div>";
    }
    ?>

    <form method="post">
      <input name="name" placeholder="Full Name" required>
      <input name="email" type="email" placeholder="Email Address" required>
      <input name="phone" placeholder="Phone Number" required>
      <input name="party_size" type="number" placeholder="Number of Guests" required>
      <input name="date" type="date" required>
      <input name="time" type="time" required>
      <textarea name="note" placeholder="Special Requests (optional)"></textarea>
      <button type="submit">Reserve Now</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?> <!-- footer.php closes </body> and </html> -->
