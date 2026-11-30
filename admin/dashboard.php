<?php include '../config.php'; ?>
<?php include '../includes/navbar.php'; ?>

<?php

// =========================
// ADMIN CHECK
// =========================
if(!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$user_query = mysqli_query($conn, "
    SELECT * FROM users
    WHERE id='$user_id'
");

$user = mysqli_fetch_assoc($user_query);

// ONLY ADMIN ACCESS
if($user['role'] != 'admin') {

    echo "
    <script>
        alert('Access Denied');
        window.location='../buyer/auction.php';
    </script>
    ";

    exit();
}


// =========================
// ANALYTICS QUERIES
// =========================

$total_users = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM users"
))['total'];

$total_products = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM products"
))['total'];

$total_bids = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM bids"
))['total'];

$total_auto_bids = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM auto_bids"
))['total'];

$live_auctions = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM products
     WHERE auction_end_time > NOW()"
))['total'];

$ended_auctions = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM products
     WHERE auction_end_time <= NOW()"
))['total'];

$highest_bid = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT MAX(current_bid) AS highest FROM products"
))['highest'];

$latest_bids = mysqli_query($conn, "
    SELECT bids.*, users.name, products.title
    FROM bids
    JOIN users ON bids.buyer_id = users.id
    JOIN products ON bids.product_id = products.id
    ORDER BY bids.id DESC
    LIMIT 10
");

?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        .admin-container {
            padding: 40px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-top: 30px;
        }

        .stat-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .stat-card h2 {
            font-size: 38px;
            color: #ffd369;
            margin-bottom: 10px;
        }

        .stat-card p {
            font-size: 16px;
            color: #ccc;
        }

        .table-container {
            margin-top: 50px;
            background: rgba(255,255,255,0.06);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #ffb347;
            color: black;
            padding: 14px;
            text-align: left;
        }

        table td {
            padding: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            color: white;
        }

        .dashboard-title {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .dashboard-subtitle {
            color: #bbb;
            margin-bottom: 30px;
        }

        @media(max-width: 1000px) {

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>
<body>

<div class="admin-container">

    <h1 class="dashboard-title">
        📊 Admin Analytics Dashboard
    </h1>

    <p class="dashboard-subtitle">
        Monitor users, auctions, bids and system activity.
    </p>


    <!-- STATS -->

    <div class="stats-grid">

        <div class="stat-card">
            <h2><?php echo $total_users; ?></h2>
            <p>Total Users</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $total_products; ?></h2>
            <p>Total Products</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $total_bids; ?></h2>
            <p>Total Bids</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $total_auto_bids; ?></h2>
            <p>Auto Bids</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $live_auctions; ?></h2>
            <p>Live Auctions</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $ended_auctions; ?></h2>
            <p>Ended Auctions</p>
        </div>

        <div class="stat-card">
            <h2>₹<?php echo $highest_bid ? $highest_bid : 0; ?></h2>
            <p>Highest Bid</p>
        </div>

        <div class="stat-card">
            <h2><?php echo date('d'); ?></h2>
            <p>Today's Date</p>
        </div>

    </div>


    <!-- RECENT BIDS -->

    <div class="table-container">

        <h2 style="margin-bottom:20px;">
            🔥 Latest Bids
        </h2>

        <table>

            <tr>
                <th>Bidder</th>
                <th>Product</th>
                <th>Amount</th>
                <th>Time</th>
            </tr>

            <?php while($bid = mysqli_fetch_assoc($latest_bids)) { ?>

                <tr>
                    <td><?php echo $bid['name']; ?></td>
                    <td><?php echo $bid['title']; ?></td>
                    <td>₹<?php echo $bid['bid_amount']; ?></td>
                    <td>
                        <?php
                        echo date(
                            "d M Y h:i A",
                            strtotime($bid['created_at'])
                        );
                        ?>
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>