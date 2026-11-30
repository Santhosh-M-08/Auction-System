<?php include '../config.php'; ?>
<?php include '../includes/navbar.php'; ?>

<?php

$user_id = $_SESSION['user_id'];

$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

$product_query = mysqli_query($conn, "
    SELECT * FROM products 
    WHERE seller_id='$user_id'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="container">

    <h1>My Profile</h1>

    <br>

    <!-- USER INFO -->
    <div class="card">

        <h2><?php echo $user['name']; ?></h2>

        <br>

        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>

        <p><strong>Role:</strong> <?php echo $user['role']; ?></p>

        <p><strong>Joined:</strong> 
            <?php echo date("d-m-Y", strtotime($user['created_at'])); ?>
        </p>

    </div>

    <br><br>

    <h2>My Posted Products</h2>

    <br>

    <?php

    if(mysqli_num_rows($product_query) > 0) {

        echo "<div style='
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(260px,1fr));
            gap:25px;
        '>";

        while($row = mysqli_fetch_assoc($product_query)) {
    ?>

        <div class="card">

            <img src="../uploads/<?php echo $row['image']; ?>" alt="Product">

            <h3><?php echo $row['title']; ?></h3>

            <p>💰 Current Bid: ₹<?php echo $row['current_bid']; ?></p>

            <p style="font-size:14px;">
                Ends On:
                <?php echo date("d M Y, h:i A", strtotime($row['auction_end_time'])); ?>
            </p>

        </div>

    <?php
        }

        echo "</div>";

    } else {

        echo "
        <div class='card' style='text-align:center; padding:30px;'>
            <h3>No products posted yet</h3>
            <p style='opacity:0.7;'>Start selling to see your listings here</p>
        </div>
        ";

    }

    ?>

</div>

</body>
</html>