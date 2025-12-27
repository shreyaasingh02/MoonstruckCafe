<?php include 'includes/header.php'; ?>

<style>
/* 🌙 GENERAL PAGE STYLE */
body {
    font-family: 'Poppins', sans-serif;
    background: #121212;
    color: #f1f1f1;
    margin: 0;
    padding: 0;
}

.menu-page {
    text-align: center;
    padding: 60px 20px;
}

.menu-page h2 {
    font-size: 40px;
    margin-bottom: 30px;
    color: #ff9800;
}

.menu-sec {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 40px;
}

.m1 {
    background: #1e1e1e;
    border-radius: 20px;
    box-shadow: 0 0 15px rgba(255, 152, 0, 0.3);
    padding: 20px;
    width: 280px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.m1:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 25px rgba(255, 152, 0, 0.5);
}

.m1 h2 {
    font-size: 24px;
    color: #ffcc80;
    margin-bottom: 15px;
    border-bottom: 2px solid #ff9800;
    padding-bottom: 5px;
}

.m1 ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.m1 li {
    padding: 10px;
    background: #f5e0a8ff;
    color: #121212;
    border-radius: 10px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: background 0.3s;
}

.m1 li:hover {
    background: #ff9800;
    color: #121212;
    font-weight: bold;
}

/* ✨ POPUP STYLING */
.popup {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.8);
    justify-content: center;
    align-items: center;
    z-index: 999;
}

.popup-content {
    background: #1e1e1e;
    color: #fff;
    padding: 30px;
    border-radius: 20px;
    text-align: center;
    width: 350px;
    box-shadow: 0 0 20px rgba(255, 152, 0, 0.5);
    position: relative;
    animation: fadeIn 0.3s ease;
}

.popup-content img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 15px;
    margin-bottom: 20px;
}

.popup-content h3 {
    color: #ffcc80;
    font-size: 22px;
    margin-bottom: 10px;
}

.popup-content p {
    font-size: 16px;
    margin: 8px 0;
}

.availability {
    font-weight: bold;
    padding: 6px 10px;
    border-radius: 8px;
}

.available {
    background-color: #4caf50;
    color: white;
}

.unavailable {
    background-color: #f44336;
    color: white;
}

.order-btn {
    background-color: #ff9800;
    border: none;
    padding: 10px 20px;
    color: #121212;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 15px;
    transition: 0.3s;
}

.order-btn:hover {
    background-color: #ffa726;
}

.close-btn {
    position: absolute;
    top: 10px;
    right: 15px;
    color: #fff;
    font-size: 20px;
    cursor: pointer;
}

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}
</style>

<div class="menu-page">
    <h2>Our Menu</h2>
    <div class="menu-sec">
        <?php
        // 🍽 MENU DATA (You can later fetch this from database)
        $menuItems = [
            ['name' => 'Garlic Bread', 'price' => '₹120', 'image' => 'https://www.foodandwine.com/thmb/pxx49mdooRZWdYRsBFzygKIU4AE=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/parmesan-garlic-bread-FT-RECIPE0825-2c5ceae59ad34210886c4576e89617cd.jpg', 'available' => true],
            ['name' => 'Veg Spring Rolls', 'price' => '₹190', 'image' => 'https://www.cubesnjuliennes.com/wp-content/uploads/2021/01/Spring-Roll-Recipe.jpg', 'available' => true],
            ['name' => 'Chicken Wings', 'price' => '₹220', 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQTBdUncPulvoTCKgC2nHXuBVGKP_ZTOitNKA&s', 'available' => true],
            ['name' => 'Cheese Nachos', 'price' => '₹150', 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR6ui4fvm7xt0Z30qeSjF9ZnSSxjfgpcMCWew&s', 'available' => true],
            ['name' => 'French Fries', 'price' => '₹100', 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSo-yEQFkBTlySNv8Y-Vr-sdATg1tzy_kO2rg&s', 'available' => true],
            ['name' => 'Paneer Tikka', 'price' => '₹180', 'image' => 'https://spicecravings.com/wp-content/uploads/2020/10/Paneer-Tikka-Featured-1.jpg', 'available' => false],

            ['name' => 'Grilled Chicken with Veggies', 'price' => '₹250', 'image' => 'https://www.eatingwell.com/thmb/7tzN1Jtb8nAFTu3-wLgLGtekkLY=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/7671182-93cb361e4aba4f2c8ba97b31cf1d3732.jpg', 'available' => true],
            ['name' => 'Caesar Salad', 'price' => '₹290', 'image' => 'https://bakerbynature.com/wp-content/uploads/2025/01/Caesar-Salad-9.jpg', 'available' => true],
            ['name' => 'Dal Tadka with Rice', 'price' => '₹320', 'image' => 'https://myheartbeets.com/wp-content/uploads/2020/10/instant-pot-dal-tadka.jpg', 'available' => true],
            ['name' => 'Margherita Pizza', 'price' => '₹220', 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRoD0mNU4MlbDRw_NgpU-q8gw799bMypX73iA&s', 'available' => true],
            ['name' => 'Pasta Alfredo', 'price' => '₹200', 'image' => 'https://www.vanillabeancuisine.com/wp-content/uploads/2024/12/Spaghetti-Alfredo-2nd-Set-7.jpg', 'available' => true],

            ['name' => 'Cappuccino', 'price' => '₹90', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/70/Cappuccino_in_original.jpg/1200px-Cappuccino_in_original.jpg', 'available' => true],
            ['name' => 'Hot Chocolate', 'price' => '₹110', 'image' => 'https://pastrychefonline.com/wp-content/uploads/2015/01/hot-chocolate-with-marshmallows1.jpg', 'available' => true],
            ['name' => 'Mango Smoothie', 'price' => '₹130', 'image' => 'https://www.mydarlingvegan.com/wp-content/uploads/2021/06/Mango-Smoothie3.jpg', 'available' => false],
            ['name' => 'Espresso', 'price' => '₹130', 'image' => 'https://www.sharmispassions.com/wp-content/uploads/2012/07/espresso-coffee-recipe04-500x375.jpg', 'available' => false],
        ];

        $categories = [
            'Starter' => array_slice($menuItems, 0, 6),
            'Lunch' => array_slice($menuItems, 6, 5),
            'Drinks' => array_slice($menuItems, 11, 5) 
        ];

        foreach ($categories as $category => $items) {
            echo "<div class='m1'>";
            echo "<h2>$category</h2><ul>";
            foreach ($items as $item) {
                echo "<li onclick=\"showPopup('{$item['name']}', '{$item['price']}', '{$item['image']}', " . ($item['available'] ? "'Available'" : "'Unavailable'") . ")\">{$item['name']}</li>";
            }
            echo "</ul></div>";
        }
        ?>
    </div>
</div>

<!-- 🍕 POPUP STRUCTURE -->
<div class="popup" id="itemPopup">
    <div class="popup-content">
        <span class="close-btn" onclick="closePopup()">&times;</span>
        <img id="popupImage" src="" alt="Item Image">
        <h3 id="popupName"></h3>
        <p id="popupPrice"></p>
        <p id="popupAvailability"></p>
        <button class="order-btn">Order Now</button>
    </div>
</div>

<script>
function showPopup(name, price, image, availability) {
    document.getElementById('popupName').innerText = name;
    document.getElementById('popupPrice').innerText = "Price: " + price;
    document.getElementById('popupImage').src = image;
    
    const availabilityTag = document.getElementById('popupAvailability');
    availabilityTag.innerText = availability;
    availabilityTag.className = 'availability ' + (availability === 'Available' ? 'available' : 'unavailable');

    document.getElementById('itemPopup').style.display = 'flex';
}

function closePopup() {
    document.getElementById('itemPopup').style.display = 'none';
}
</script>

<?php include 'includes/footer.php'; ?>
