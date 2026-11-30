<?php include '../config.php'; ?>
<?php include '../includes/navbar.php'; ?>

<?php
/*
Winner / Loser / Seller Notifications
Runs when this page loads
*/

$ended_products = mysqli_query($conn, "
    SELECT * FROM products
    WHERE status='approved'
    AND auction_end_time <= NOW()
");

while($product = mysqli_fetch_assoc($ended_products)) {

    $product_id = $product['id'];
    $seller_id = $product['seller_id'];
    $product_title = $product['title'];
    $final_price = $product['current_bid'];

    // Winner
    $winner_query = mysqli_query($conn, "
        SELECT buyer_id, bid_amount
        FROM bids
        WHERE product_id='$product_id'
        ORDER BY bid_amount DESC
        LIMIT 1
    ");

    if(mysqli_num_rows($winner_query) > 0) {

        $winner = mysqli_fetch_assoc($winner_query);
        $winner_id = $winner['buyer_id'];

        // Winner notification
        $winner_message = mysqli_real_escape_string(
            $conn,
            "🎉 You won $product_title for ₹$final_price"
        );

        mysqli_query($conn, "
            INSERT INTO notifications (user_id, product_id, message)
            SELECT '$winner_id', '$product_id', '$winner_message'
            WHERE NOT EXISTS (
                SELECT 1 FROM notifications
                WHERE user_id='$winner_id'
                AND product_id='$product_id'
                AND message='$winner_message'
            )
        ");

        // Losers
        $loser_query = mysqli_query($conn, "
            SELECT DISTINCT buyer_id
            FROM bids
            WHERE product_id='$product_id'
            AND buyer_id != '$winner_id'
        ");

        while($loser = mysqli_fetch_assoc($loser_query)) {

            $loser_id = $loser['buyer_id'];

            $loser_message = mysqli_real_escape_string(
                $conn,
                "❌ You lost $product_title. Final price ₹$final_price"
            );

            mysqli_query($conn, "
                INSERT INTO notifications (user_id, product_id, message)
                SELECT '$loser_id', '$product_id', '$loser_message'
                WHERE NOT EXISTS (
                    SELECT 1 FROM notifications
                    WHERE user_id='$loser_id'
                    AND product_id='$product_id'
                    AND message='$loser_message'
                )
            ");
        }

        // Seller notification
        $winner_user_query = mysqli_query($conn, "
            SELECT name FROM users WHERE id='$winner_id'
        ");

        $winner_user = mysqli_fetch_assoc($winner_user_query);
        $winner_name = $winner_user['name'];

        $seller_message = mysqli_real_escape_string(
            $conn,
            "📦 $product_title sold to $winner_name for ₹$final_price"
        );

        mysqli_query($conn, "
            INSERT INTO notifications (user_id, product_id, message)
            SELECT '$seller_id', '$product_id', '$seller_message'
            WHERE NOT EXISTS (
                SELECT 1 FROM notifications
                WHERE user_id='$seller_id'
                AND product_id='$product_id'
                AND message='$seller_message'
            )
        ");
    }
}

/*
Past Listings Display
*/

$query = mysqli_query($conn, "
    SELECT p.*,
    (
        SELECT u.name
        FROM bids b
        JOIN users u ON b.buyer_id = u.id
        WHERE b.product_id = p.id
        ORDER BY b.bid_amount DESC
        LIMIT 1
    ) AS winner_name

    FROM products p
    WHERE p.status='approved'
    AND p.auction_end_time <= NOW()
    ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Past Listings</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
        <h1>Past Listings</h1>

        <a href="auctions.php" class="btn">
            Back to Live Auctions
        </a>
    </div>

    <?php

    if(mysqli_num_rows($query) > 0) {

        echo "<div style='
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        '>";

        while($row = mysqli_fetch_assoc($query)) {
    ?>

        <div class="card">

            <img src="../uploads/<?php echo $row['image']; ?>">

            <h3><?php echo $row['title']; ?></h3>

            <p>💰 Final Price: ₹<?php echo $row['current_bid']; ?></p>

            <p>
                🏆 Winner:
                <?php echo $row['winner_name'] ? $row['winner_name'] : "No Bids"; ?>
            </p>

            <p style="font-size:14px;">
                Ended:
                <?php echo date("d M Y, h:i A", strtotime($row['auction_end_time'])); ?>
            </p>

        </div>

    <?php
        }

        echo "</div>";

    } else {
        echo "<h3>No past listings found.</h3>";
    }

    ?>

</div>

</body>
</html>