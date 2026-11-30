<?php include '../config.php'; ?>
<?php include '../includes/navbar.php'; ?>
<?php @include '../cron/send_queue.php'; ?>

<?php

if(isset($_GET['success'])) {

    echo "

    <div style='
        background: #16a34a;
        color: white;
        padding: 12px;
        text-align: center;
        font-weight: bold;
    '>

        Bid placed successfully

    </div>

    ";
}

?>

<?php

$id = $_GET['id'];

// PRODUCT
$query = mysqli_query($conn, "
    SELECT * FROM products
    WHERE id='$id'
");

$row = mysqli_fetch_assoc($query);

// LEADING BIDDER
$lead_query = mysqli_query($conn, "
    SELECT u.name
    FROM bids b
    JOIN users u ON b.buyer_id = u.id
    WHERE b.product_id='$id'
    ORDER BY b.bid_amount DESC
    LIMIT 1
");

$leader = mysqli_fetch_assoc($lead_query);

// AUTO BID CHECK
$user_id = $_SESSION['user_id'];

$check_auto = mysqli_query($conn, "
    SELECT * FROM auto_bids
    WHERE product_id='$id'
    AND user_id='$user_id'
");

// AUCTION STATUS
$auctionEnded = strtotime($row['auction_end_time']) <= time();

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Product Details</title>

<link rel="stylesheet" href="../css/style.css">

<style>

.product-wrapper {

    display: grid;

    grid-template-columns: 1.2fr 0.8fr;

    gap: 40px;

    align-items: start;
}

.product-image-card img {

    width: 100%;

    border-radius: 24px;

    object-fit: cover;
}

.product-info-card {

    padding: 30px;
}

.product-title {

    font-size: 42px;

    font-weight: 700;

    margin-bottom: 10px;
}

.product-category {

    opacity: 0.7;

    margin-bottom: 25px;
}

.info-line {

    margin-bottom: 18px;

    font-size: 18px;
}

.bid-price {

    font-size: 22px;

    font-weight: 700;
}

.divider {

    margin: 28px 0;

    border: none;

    border-top: 1px solid rgba(255,255,255,0.15);
}

.section-title {

    font-size: 20px;

    font-weight: 700;

    margin-bottom: 16px;
}

.bid-input {

    width: 100%;

    margin-bottom: 14px;
}

.auto-badge {

    display: inline-block;

    margin-top: 15px;

    padding: 10px 18px;

    border-radius: 999px;

    background: rgba(16,185,129,0.15);

    border: 1px solid rgba(16,185,129,0.35);

    color: #6ee7b7;

    font-weight: 600;
}

.end-box {

    margin-top: 18px;

    padding: 15px;

    border-radius: 16px;

    background: rgba(239,68,68,0.12);

    border: 1px solid rgba(239,68,68,0.3);

    color: #f87171;

    font-weight: 700;

    text-align: center;
}

/* PLACE BID BUTTON */
.place-bid-btn {

    width: 100%;

    margin-top: 8px;

    padding: 15px;

    border: none;

    border-radius: 16px;

    background:
        linear-gradient(
            135deg,
            #facc15,
            #f59e0b,
            #ea580c
        );

    color: #111;

    font-size: 16px;

    font-weight: 700;

    cursor: pointer;

    transition: 0.3s;
}

.place-bid-btn:hover {

    transform: translateY(-2px);
}

/* AUTO BID BUTTON */
.auto-bid-btn {

    width: 100%;

    margin-top: 8px;

    padding: 15px;

    border: none;

    border-radius: 16px;

    background:
        linear-gradient(
            135deg,
            #38bdf8,
            #0ea5e9,
            #2563eb
        );

    color: white;

    font-size: 16px;

    font-weight: 700;

    cursor: pointer;

    transition: 0.3s;
}

.auto-bid-btn:hover {

    transform: translateY(-2px);
}

@media(max-width:900px) {

    .product-wrapper {

        grid-template-columns: 1fr;
    }

    .product-title {

        font-size: 34px;
    }
}

</style>

</head>

<body>

<div class="container">

    <!-- BACK BUTTON -->
    <a href="auctions.php" class="btn">

        Back to Auctions

    </a>

    <br><br>

    <div class="product-wrapper">

        <!-- LEFT SIDE -->
        <div>

            <!-- IMAGE CARD -->
            <div class="card no-hover product-image-card">

                <!-- MAIN IMAGE -->
                <img id="mainImage"
                     src="../uploads/<?php echo $row['image']; ?>"

                     style="
                        width:100%;
                        border-radius:24px;
                        object-fit:cover;
                        margin-bottom:18px;
                     ">

                <!-- THUMBNAILS -->
                <div style="
                    display:flex;
                    gap:12px;
                    flex-wrap:wrap;
                ">

                    <?php

                    $images_query = mysqli_query($conn, "
                        SELECT * FROM product_images
                        WHERE product_id='$id'
                    ");

                    while($img = mysqli_fetch_assoc($images_query)) {
                    ?>

                        <img
                            src="../uploads/<?php echo $img['image']; ?>"

                            onclick="changeImage(this.src)"

                            style="
                                width:90px;
                                height:90px;

                                object-fit:cover;

                                border-radius:16px;

                                cursor:pointer;

                                border:2px solid rgba(255,255,255,0.1);
                            "
                        >

                    <?php } ?>

                </div>

            </div>


            <!-- PRODUCT DESCRIPTION -->
            <div style="
                margin-top:25px;

                background: rgba(255,255,255,0.05);

                border:1px solid rgba(255,255,255,0.1);

                border-radius:20px;

                padding:25px;

                color:#e5e7eb;

                line-height:1.9;

                font-size:16px;
            ">

                <h2 style="
                    margin-bottom:15px;
                    color:white;
                ">
                    Product Description
                </h2>

                <?php echo nl2br($row['description']); ?>

            </div>

        </div>


        <!-- RIGHT SIDE -->
        <div class="card no-hover product-info-card">

            <h1 class="product-title">
                <?php echo $row['title']; ?>
            </h1>

            <div class="product-category">
                <?php echo $row['category']; ?>
            </div>

            <div class="info-line">

                <strong>Condition:</strong>

                <?php echo $row['product_condition']; ?>

            </div>

            <div class="info-line bid-price">

                💰 ₹<?php echo $row['current_bid']; ?>

            </div>

            <div class="info-line">

                👤 <strong>Leading:</strong>

                <?php echo $leader ? $leader['name'] : "No bids"; ?>

            </div>

            <div class="info-line">

                ⏰ <span id="countdown"></span>

            </div>

            <!-- ENDED -->
            <div id="auction-ended-box"
                 class="end-box"

                 style="<?php echo $auctionEnded ? '' : 'display:none;'; ?>">

                ⛔ Auction Ended

            </div>

            <!-- BID SECTION -->
            <div id="bid-section"
                 style="<?php echo $auctionEnded ? 'display:none;' : ''; ?>">

                <?php if(mysqli_num_rows($check_auto) > 0) { ?>

                    <div class="auto-badge">

                        ⚡ Auto Bid Active

                    </div>

                <?php } ?>

                <hr class="divider">

                <!-- MANUAL BID -->
                <div class="section-title">

                    Place Bid

                </div>

                <form method="POST" action="place_bid.php">

                    <input type="hidden"
                           name="product_id"
                           value="<?php echo $id; ?>">

                    <input type="number"
                           name="bid_amount"
                           placeholder="Enter amount"
                           class="bid-input"
                           required>

                    <button type="submit"
                            name="place_bid"
                            class="place-bid-btn">

                        Place Bid

                    </button>

                </form>

                <hr class="divider">

                <!-- AUTO BID -->
                <div class="section-title">

                    Auto Bid

                </div>

                <form method="POST" action="place_bid.php">

                    <input type="hidden"
                           name="product_id"
                           value="<?php echo $id; ?>">

                    <input type="number"
                           name="max_amount"
                           placeholder="Max amount"
                           class="bid-input"
                           required>

                    <input type="number"
                           name="step_amount"
                           placeholder="Step increment"
                           class="bid-input"
                           required>

                    <button type="submit"
                            name="auto_bid"
                            class="auto-bid-btn">

                        Enable Auto Bid

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script>

function changeImage(src) {

    document.getElementById("mainImage").src = src;
}

const endTime = new Date(
    "<?php echo $row['auction_end_time']; ?>"
).getTime();

const timer = setInterval(function () {

    const now = new Date().getTime();

    const distance = endTime - now;

    // ENDED
    if(distance <= 0) {

        clearInterval(timer);

        document.getElementById("countdown").innerHTML =
            "🔴 Auction Ended";

        document.getElementById("bid-section").style.display =
            "none";

        document.getElementById("auction-ended-box").style.display =
            "block";

        return;
    }

    const days = Math.floor(
        distance / (1000 * 60 * 60 * 24)
    );

    const hours = Math.floor(
        (distance % (1000 * 60 * 60 * 24))
        / (1000 * 60 * 60)
    );

    const minutes = Math.floor(
        (distance % (1000 * 60 * 60))
        / (1000 * 60)
    );

    const seconds = Math.floor(
        (distance % (1000 * 60))
        / 1000
    );

    let timeText = "";

    if(days > 0) {

        timeText += days + "d ";
    }

    timeText +=
        hours + "h " +
        minutes + "m " +
        seconds + "s";

    document.getElementById("countdown").innerHTML =
        timeText;

}, 1000);

</script>

</body>
</html>