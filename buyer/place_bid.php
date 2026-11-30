<?php include '../config.php'; ?>

<?php

// =========================
// HELPER: QUEUE AN EMAIL (non-blocking)
// =========================
function queueEmail($to, $subject, $message) {

    // strip newlines and the ||| delimiter so the line stays parseable
    $message = str_replace(
        ["\r", "\n", "|||"],
        [" ",  " ",  " "],
        $message
    );

    $subject = str_replace(
        ["\r", "\n", "|||"],
        [" ",  " ",  " "],
        $subject
    );

    $line = $to."|||".$subject."|||".$message."\n";

    // adjust this path to where your mailer.py reads queue.txt
    $queue_file = __DIR__."/../cron/queue.txt";

    file_put_contents(
        $queue_file,
        $line,
        FILE_APPEND | LOCK_EX
    );
}


// =========================
// MANUAL BID
// =========================
if(isset($_POST['place_bid'])) {

    $product_id = $_POST['product_id'];

    $bid_amount = $_POST['bid_amount'];

    $buyer_id = $_SESSION['user_id'];

    // =========================
    // PRODUCT DETAILS
    // =========================
    $product_query = mysqli_query($conn, "
        SELECT * FROM products
        WHERE id='$product_id'
    ");

    $product = mysqli_fetch_assoc($product_query);

    // =========================
    // SELLER CANNOT BID
    // =========================
    if($product['seller_id'] == $buyer_id) {

        echo "<script>
            alert('Seller cannot bid on own product');
            window.location='product_details.php?id=$product_id';
        </script>";

        exit();
    }

    // =========================
    // CHECK AUCTION ENDED
    // =========================
    if(strtotime($product['auction_end_time']) <= time()) {

        echo "<script>
            alert('Auction has already ended');
            window.location='product_details.php?id=$product_id';
        </script>";

        exit();
    }

    // =========================
    // BID MUST BE HIGHER
    // =========================
    if($bid_amount <= $product['current_bid']) {

        echo "<script>
            alert('Bid must be higher than current bid');
            window.history.back();
        </script>";

        exit();
    }

    // =========================
    // PREVIOUS LEADER
    // =========================
    $previous_bid_query = mysqli_query($conn, "
        SELECT * FROM bids
        WHERE product_id='$product_id'
        ORDER BY bid_amount DESC
        LIMIT 1
    ");

    $previous_bid = mysqli_fetch_assoc($previous_bid_query);

    // =========================
    // INSERT MANUAL BID
    // =========================
    mysqli_query($conn, "
        INSERT INTO bids(
            product_id,
            buyer_id,
            bid_amount
        )
        VALUES(
            '$product_id',
            '$buyer_id',
            '$bid_amount'
        )
    ");

    // =========================
    // UPDATE PRODUCT
    // =========================
    mysqli_query($conn, "
        UPDATE products
        SET current_bid='$bid_amount'
        WHERE id='$product_id'
    ");

    // =========================
    // OUTBID NOTIFICATION
    // =========================
    if($previous_bid && $previous_bid['buyer_id'] != $buyer_id) {

        $old_user_id = $previous_bid['buyer_id'];

        $outbid_message =
            '❌ Your bid on '.$product['title'].' has been outbid';

        mysqli_query($conn, "
            INSERT INTO notifications(
                user_id,
                product_id,
                message
            )
            VALUES(
                '$old_user_id',
                '$product_id',
                '$outbid_message'
            )
        ");

        // =========================
        // GET USER EMAIL
        // =========================
        $user_query = mysqli_query($conn, "
            SELECT email
            FROM users
            WHERE id='$old_user_id'
        ");

        $user_data = mysqli_fetch_assoc($user_query);

        $user_email = $user_data['email'];

        // =========================
        // QUEUE EMAIL (instant, no SMTP wait)
        // =========================
        queueEmail(
            $user_email,
            "Outbid Alert",
            "<h2>You Have Been Outbid</h2>"
            ."<p>Another bidder placed a higher bid on: <b>".$product['title']."</b></p>"
            ."<p>Visit the auction system to place a higher bid.</p>"
        );
    }

    // =========================
    // AUTO BID SYSTEM
    // =========================
    $auto_query = mysqli_query($conn, "
        SELECT * FROM auto_bids
        WHERE product_id='$product_id'
        ORDER BY max_amount DESC
    ");

    while($auto = mysqli_fetch_assoc($auto_query)) {

        // SKIP SAME USER
        if($auto['user_id'] == $buyer_id) {
            continue;
        }

        $current_query = mysqli_query($conn, "
            SELECT current_bid
            FROM products
            WHERE id='$product_id'
        ");

        $current_data = mysqli_fetch_assoc($current_query);

        $current_bid = $current_data['current_bid'];

        // NEXT STEP BID
        $next_bid = $current_bid + $auto['step_amount'];

        // LIMIT TO MAX
        if($next_bid > $auto['max_amount']) {
            $next_bid = $auto['max_amount'];
        }

        // VALID AUTO BID
        if($next_bid > $current_bid) {

            // INSERT AUTO BID
            mysqli_query($conn, "
                INSERT INTO bids(
                    product_id,
                    buyer_id,
                    bid_amount
                )
                VALUES(
                    '$product_id',
                    '".$auto['user_id']."',
                    '$next_bid'
                )
            ");

            // UPDATE PRODUCT
            mysqli_query($conn, "
                UPDATE products
                SET current_bid='$next_bid'
                WHERE id='$product_id'
            ");

            // AUTO BID USER NOTIFICATION
            $message =
                '⚡ Your auto bid placed ₹'.$next_bid;

            mysqli_query($conn, "
                INSERT INTO notifications(
                    user_id,
                    product_id,
                    message
                )
                VALUES(
                    '".$auto['user_id']."',
                    '$product_id',
                    '$message'
                )
            ");
        }
    }

    // =========================
    // SELLER NOTIFICATION
    // =========================
    $seller_message =
        '📢 New bid placed on '.$product['title'];

    mysqli_query($conn, "
        INSERT INTO notifications(
            user_id,
            product_id,
            message
        )
        VALUES(
            '".$product['seller_id']."',
            '$product_id',
            '$seller_message'
        )
    ");

    // =========================
    // REDIRECT IMMEDIATELY
    // (mailer.py is already polling queue.txt every 2s)
    // =========================
    echo "<script>
        alert('Bid placed successfully');
        window.location='product_details.php?id=$product_id';
    </script>";
}


// =========================
// ENABLE AUTO BID
// =========================
if(isset($_POST['auto_bid'])) {

    $product_id = $_POST['product_id'];

    $user_id = $_SESSION['user_id'];

    $max_amount = $_POST['max_amount'];

    $step_amount = $_POST['step_amount'];

    // PRODUCT DETAILS
    $product_query = mysqli_query($conn, "
        SELECT * FROM products
        WHERE id='$product_id'
    ");

    $product = mysqli_fetch_assoc($product_query);

    // =========================
    // SELLER CANNOT AUTO BID
    // =========================
    if($product['seller_id'] == $user_id) {

        echo "<script>
            alert('Seller cannot auto bid on own product');
            window.location='product_details.php?id=$product_id';
        </script>";

        exit();
    }

    // =========================
    // CHECK AUCTION ENDED
    // =========================
    if(strtotime($product['auction_end_time']) <= time()) {

        echo "<script>
            alert('Auction has already ended');
            window.location='product_details.php?id=$product_id';
        </script>";

        exit();
    }

    // EXISTING AUTO BID
    $check = mysqli_query($conn, "
        SELECT * FROM auto_bids
        WHERE product_id='$product_id'
        AND user_id='$user_id'
    ");

    if(mysqli_num_rows($check) > 0) {

        mysqli_query($conn, "
            UPDATE auto_bids
            SET
                max_amount='$max_amount',
                step_amount='$step_amount'
            WHERE product_id='$product_id'
            AND user_id='$user_id'
        ");

    } else {

        mysqli_query($conn, "
            INSERT INTO auto_bids(
                product_id,
                user_id,
                max_amount,
                step_amount
            )
            VALUES(
                '$product_id',
                '$user_id',
                '$max_amount',
                '$step_amount'
            )
        ");
    }

    echo "<script>
        alert('Auto bid enabled');
        window.location='product_details.php?id=$product_id';
    </script>";
}

?>
