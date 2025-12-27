<?php include 'includes/header.php'; ?>

<style>
/* 🌙 RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

/* 🌌 BODY STYLE */
body {
    margin-top: 100px;
    background: radial-gradient(circle at top, #1a0f0a 0%, #121212 100%);
    color: #f5f5f5;
    overflow-x: hidden;
}

/* ☕ HERO SECTION */
.hero {
    position: relative;
    background: url('https://i.pinimg.com/1200x/4b/31/35/4b313584c7a0d9df756d63503fe81726.jpg') center/cover no-repeat;
    height: 65vh;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    border-radius: 20px;
    margin: 40px auto;
    width: 85%;
    overflow: hidden;
}

.hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(3px);
}

.hero .container {
    position: relative;
    z-index: 2;
}

.hero h2 {
    font-size: 3rem;
    color: #ffb347;
    margin-bottom: 10px;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
}

.hero p {
    font-size: 1.2rem;
    color: #f0e6d2;
    margin-bottom: 25px;
}

.hero .btn {
    background: linear-gradient(90deg, #ffb347, #ffcc33);
    color: #000;
    font-weight: 600;
    padding: 12px 30px;
    border-radius: 30px;
    text-decoration: none;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 0 15px rgba(255,179,71,0.4);
}

.hero .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 25px rgba(255,179,71,0.8);
}

/* 🍽 FEATURED SECTION */
.featured {
    width: 80%;
    margin: 60px auto;
    text-align: center;
}

.featured h2 {
    font-size: 2.4rem;
    color: #ffcc80;
    margin-bottom: 40px;
    position: relative;
}

.featured h2::after {
    content: "";
    position: absolute;
    width: 80px;
    height: 3px;
    background: linear-gradient(90deg, #ffb347, #ffcc33);
    left: 50%;
    transform: translateX(-50%);
    bottom: -10px;
}

/* 🪶 FEATURED CARDS */
.cards {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 35px;
}

.card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 20px;
    width: 280px;
    transition: all 0.3s ease;
    text-align: center;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
}

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 15px;
    margin-bottom: 15px;
}

.card h3 {
    color: #ffcc66;
    font-size: 1.3rem;
    margin-top: 10px;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 0 25px rgba(255,179,71,0.4);
}

/* 🧡 MID CARD SECTION */
.info-section {
    width: 80%;
    max-width: 900px;
    margin: 70px auto;
    background: rgba(255,255,255,0.04);
    border-right: 5px solid #ffb347;
    border-radius: 20px;
    text-align: center;
    padding: 40px 30px;
    box-shadow: 0 0 30px rgba(255,179,71,0.15);
}

.info-section img {
    width: 80%;
    max-height: 300px;
    object-fit: cover;
    border-radius: 15px;
    margin-bottom: 20px;
}

.info-section h2 {
    color: #ffcc80;
    font-size: 2rem;
    margin-bottom: 10px;
}

.info-section p {
    color: #d4d4d4;
    font-size: 1rem;
    line-height: 1.6;
}

/* 🎉 EVENTS SECTION */
.events {
    width: 80%;
    max-width: 900px;
    margin: 70px auto;
    background: rgba(255,255,255,0.04);
    border-left: 5px solid #ffb347;
    border-radius: 15px;
    padding: 30px 40px;
    box-shadow: 0 0 25px rgba(255,179,71,0.2);
}

.events h3 {
    text-align: center;
    color: #ffcc66;
    font-size: 1.6rem;
    margin-bottom: 25px;
}

.events img {
    width: 100%;
    max-height: 250px;
    border-radius: 12px;
    object-fit: cover;
    margin-bottom: 20px;
}

.events p {
    margin: 10px 0;
    color: #eee;
}

.events p strong {
    color: #ffb347;
}

/* 📱 RESPONSIVE */
@media (max-width: 768px) {
    .hero { height: 55vh; width: 90%; }
    .hero h2 { font-size: 2rem; }
    .hero p { font-size: 1rem; }
    .cards { flex-direction: column; align-items: center; }
}
</style>

<main>
    <section class="hero">
        <div class="container">
            <h2>Welcome to Moonstruck Café</h2>
            <p>Where every sip feels like a warm hug ☕</p>
            <a href="menu.php" class="btn">Explore Menu</a>
        </div>
    </section>

    <section class="featured">
        <h2>Our Specials</h2>
        <div class="cards">
            <div class="card">
                <img src="https://cookaifood.com/media/cache/thumb_600/bundles/project/images/recipes/4405_1_1721232093.png" alt="Pasta Delight">
                <h3>Pasta Delight</h3>
            </div>
            <div class="card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRn1WRYQw_mj36yxvkFv76i8DTOqg8JZB3dbw&s" alt="Grilled Sandwich">
                <h3>Grilled Sandwich</h3>
            </div>
            <div class="card">
                <img src="https://sugargeekshow.com/wp-content/uploads/2023/10/easy_chocolate_cake_slice.jpg" alt="Chocolate Cake">
                <h3>Chocolate Cake</h3>
            </div>
        </div>
    </section>

    <section class="info-section">
        <img src="https://thenoosacollection.com/wp-content/uploads/2022/06/dine-in-noosa-moonstruc-coffee-gin.jpg" alt="Cafe interior">
        <h2>Your Cozy Corner</h2>
        <p>From sunrise coffee to moonlight desserts — MoonStruck Café is your go-to spot for comfort, flavors, and friendship. ✨</p>
    </section>

    <section class="events">
        <h3>Upcoming Events</h3>
        <img src="https://i.pinimg.com/1200x/15/ee/27/15ee27c3e16afb244d5ed474128b6dec.jpg" alt="Events Image">
        <?php
        require 'db.php';
        $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 3");
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($events) {
            foreach ($events as $e) {
                echo "<p><strong>".htmlspecialchars($e['title'])."</strong> — ".htmlspecialchars($e['event_date'])."</p>";
            }
        } else {
            echo "<p><b>So are you all ready for the <strong>BIGGEST</strong> Event of this <strong>MONTH</strong> ? <br> <strong>Login</strong> if you want to know further details of the Event.</b></p>";
        }
        ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
