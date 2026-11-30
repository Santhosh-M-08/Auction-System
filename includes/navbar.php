<?php

@include '../cron/check_winners.php';

?>

<?php
@include 'cron/send_queue.php'; 
?>

<?php

if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../config.php';

$user_id = $_SESSION['user_id'] ?? 0;

$user = null;

if($user_id) {

    $query = mysqli_query($conn, "
        SELECT * FROM users
        WHERE id='$user_id'
    ");

    $user = mysqli_fetch_assoc($query);
}

?>

<nav style="
    background: #0f172a;
    padding: 18px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
">

    <!-- LOGO -->
    <div>

        <a href="../buyer/auctions.php" style="
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
        ">
            Auction System
        </a>

    </div>


    <!-- NAV LINKS -->
    <div style="
        display: flex;
        gap: 25px;
        align-items: center;
    ">

        <!-- HOME -->
        <a href="../buyer/auctions.php" style="
            color: white;
            text-decoration: none;
            font-size: 16px;
        ">
            Home
        </a>


        <!-- NORMAL USER LINKS -->
        <?php if($user && $user['role'] != 'admin') { ?>

            <a href="../seller/add_product.php" style="
                color: white;
                text-decoration: none;
                font-size: 16px;
            ">
                Post Product
            </a>

            <a href="../buyer/past_listings.php" style="
                color: white;
                text-decoration: none;
                font-size: 16px;
            ">
                Past Listings
            </a>

            <a href="../buyer/notifications.php" style="
                color: white;
                text-decoration: none;
                font-size: 18px;
                font-weight: bold;
            ">
                🔔 Notifications
            </a>

        <?php } ?>


        <!-- ADMIN ONLY -->
        <?php if($user && $user['role'] == 'admin') { ?>

            <a href="../admin/dashboard.php" style="
                color: #38bdf8;
                text-decoration: none;
                font-size: 17px;
                font-weight: bold;
            ">
                📊 Analysis
            </a>

        <?php } ?>


        <!-- PROFILE -->
        <a href="../buyer/profile.php" style="
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
        ">
            My Profile
        </a>


        <!-- LOGOUT -->
        <a href="../auth/logout.php" style="
            color: gold;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
        ">
            Logout
        </a>

    </div>

</nav>