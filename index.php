<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auction System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<section class="hero">
    <div class="hero-content">
        <span class="hero-badge">🔥 Trusted Online Auction Marketplace</span>

        <h1>Bid Smart, Sell Fast</h1>

        <p>
            Buy and sell products through secure online auctions.
            Discover premium deals, place smart manual bids, and turn your products
            into profit with the highest bidder.
        </p>

        <div class="hero-stats">
            <div class="stat-box">
                <h3>10K+</h3>
                <p>Active Buyers</p>
            </div>
            <div class="stat-box">
                <h3>5K+</h3>
                <p>Live Auctions</p>
            </div>
            <div class="stat-box">
                <h3>99%</h3>
                <p>Trusted Sellers</p>
            </div>
        </div>

        <div class="hero-buttons">
            <a href="auth/register.php" class="btn">Start Selling</a>
            <a href="buyer/auctions.php" class="btn btn-outline">Explore Auctions</a>
        </div>
    </div>
</section>

<section class="featured">
    <h2>Featured Auctions</h2>

    <div class="cards">
        <div class="card">
            <img src="https://via.placeholder.com/250" alt="Phone">
            <h3>iPhone 14 Pro</h3>
            <p>Current Bid: ₹55,000</p>
            <a href="#">Bid Now</a>
        </div>

        <div class="card">
            <img src="https://via.placeholder.com/250" alt="Laptop">
            <h3>Gaming Laptop</h3>
            <p>Current Bid: ₹72,000</p>
            <a href="#">Bid Now</a>
        </div>

        <div class="card">
            <img src="https://via.placeholder.com/250" alt="Watch">
            <h3>Luxury Watch</h3>
            <p>Current Bid: ₹18,500</p>
            <a href="#">Bid Now</a>
        </div>
    </div>
</section>

</body>
</html>