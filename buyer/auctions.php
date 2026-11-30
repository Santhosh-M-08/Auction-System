<?php include '../includes/navbar.php'; ?>
<?php include '../config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Auctions</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div style="
        display:flex;
        justify-content:flex-start;
        align-items:center;
        margin-bottom:30px;
    ">
        <h1>Live Auctions</h1>
    </div>

    <?php

    $query = mysqli_query($conn, "
        SELECT * FROM products
        WHERE status='approved'
        AND auction_end_time > NOW()
        ORDER BY id DESC
    ");

    if(mysqli_num_rows($query) > 0) {

        echo "<div class='auction-grid'>";

        while($row = mysqli_fetch_assoc($query)) {
    ?>

        <div class="card">

            <img src="../uploads/<?php echo $row['image']; ?>">

            <h3><?php echo $row['title']; ?></h3>

            <p>💰 ₹<?php echo $row['current_bid']; ?></p>

            <p style="font-size:14px;">
                Ends:
                <?php echo date("d M Y, h:i A", strtotime($row['auction_end_time'])); ?>
            </p>

            <a href="product_details.php?id=<?php echo $row['id']; ?>" 
               class="btn" 
               style="margin-top:10px; width:100%;">
                View Details
            </a>

        </div>

    <?php
        }

        echo "</div>";

    } else {

        echo "
        <div class='card' style='text-align:center; padding:40px;'>
            <h3>No live auctions available</h3>
            <p style='opacity:0.7;'>Check back later</p>
        </div>
        ";

    }

    ?>

</div>

</body>
</html>