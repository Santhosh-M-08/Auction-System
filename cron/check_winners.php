<?php

include '../config.php';


// =========================
// QUEUE EMAIL FUNCTION
// =========================
function queueEmail($to, $subject, $message) {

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

    $queue_file = __DIR__."/queue.txt";

    file_put_contents(
        $queue_file,
        $line,
        FILE_APPEND | LOCK_EX
    );
}


// =========================
// GET ENDED PRODUCTS
// =========================
$products = mysqli_query($conn, "

    SELECT *

    FROM products

    WHERE auction_end_time <= NOW()

    AND winner_declared = 0

");

while($product = mysqli_fetch_assoc($products)) {

    $product_id = $product['id'];

    // =========================
    // GET HIGHEST BIDDER
    // =========================
    $winner_query = mysqli_query($conn, "

        SELECT bids.*, users.email, users.name

        FROM bids

        JOIN users
        ON bids.buyer_id = users.id

        WHERE bids.product_id='$product_id'

        ORDER BY bids.bid_amount DESC

        LIMIT 1

    ");

    $winner = mysqli_fetch_assoc($winner_query);

    // NO BIDS
    if(!$winner) {

        mysqli_query($conn, "

            UPDATE products

            SET winner_declared = 1

            WHERE id='$product_id'

        ");

        continue;
    }

    $winner_id = $winner['buyer_id'];

    // =========================
    // WINNER NOTIFICATION
    // =========================
    $winner_message =
        '🏆 Congratulations! You won the auction for '
        .$product['title'];

    mysqli_query($conn, "

        INSERT INTO notifications(
            user_id,
            product_id,
            message
        )

        VALUES(
            '$winner_id',
            '$product_id',
            '$winner_message'
        )

    ");

    // WINNER EMAIL
    queueEmail(

        $winner['email'],

        'Auction Winner',

        'Congratulations! You won the auction for '
        .$product['title']

    );


    // =========================
    // LOSERS
    // =========================
    $losers_query = mysqli_query($conn, "

        SELECT DISTINCT users.*

        FROM bids

        JOIN users
        ON bids.buyer_id = users.id

        WHERE bids.product_id='$product_id'

        AND bids.buyer_id != '$winner_id'

    ");

    while($loser = mysqli_fetch_assoc($losers_query)) {

        // LOSER NOTIFICATION
        $loser_message =
            '😔 You lost the auction for '
            .$product['title'];

        mysqli_query($conn, "

            INSERT INTO notifications(
                user_id,
                product_id,
                message
            )

            VALUES(
                '".$loser['id']."',
                '$product_id',
                '$loser_message'
            )

        ");

        // LOSER EMAIL
        queueEmail(

            $loser['email'],

            'Auction Result',

            'You lost the auction for '
            .$product['title']

        );
    }


    // =========================
    // SELLER NOTIFICATION
    // =========================
    $seller_message =
        '🏆 Auction ended for '.$product['title'].
        '. Winner: '.$winner['name'];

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
    // MARK COMPLETED
    // =========================
    mysqli_query($conn, "

        UPDATE products

        SET winner_declared = 1

        WHERE id='$product_id'

    ");
}

?>