<?php include '../config.php'; ?>
<?php include '../includes/navbar.php'; ?>

<?php

if(isset($_POST['add_product'])) {

    $seller_id = $_SESSION['user_id'];

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = $_POST['category'];
    $starting_price = $_POST['starting_price'];
    $condition = $_POST['product_condition'];
    $auction_end_time = $_POST['auction_end_time'];

    // FIRST IMAGE
    $first_image = $_FILES['images']['name'][0];
    $temp_first = $_FILES['images']['tmp_name'][0];

    move_uploaded_file($temp_first, "../uploads/$first_image");

    // INSERT PRODUCT
    $query = mysqli_query($conn, "
        INSERT INTO products 
        (
            seller_id,
            title,
            description,
            category,
            starting_price,
            current_bid,
            auction_end_time,
            product_condition,
            image,
            status
        )
        VALUES 
        (
            '$seller_id',
            '$title',
            '$description',
            '$category',
            '$starting_price',
            '$starting_price',
            '$auction_end_time',
            '$condition',
            '$first_image',
            'approved'
        )
    ");

    if($query) {

        $product_id = mysqli_insert_id($conn);

        // SAVE ALL IMAGES
        foreach($_FILES['images']['name'] as $key => $image_name) {

            $tmp_name = $_FILES['images']['tmp_name'][$key];

            move_uploaded_file(
                $tmp_name,
                "../uploads/$image_name"
            );

            mysqli_query($conn, "
                INSERT INTO product_images(product_id, image)
                VALUES('$product_id', '$image_name')
            ");
        }

        echo "<script>
            alert('Product posted successfully!');
            window.location='../buyer/auctions.php';
        </script>";

    } else {

        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Product</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        textarea {
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.06);
            color: white;
            resize: none;
            outline: none;
            margin-bottom: 15px;
            backdrop-filter: blur(10px);
        }

        textarea::placeholder {
            color: rgba(255,255,255,0.5);
        }

        /* PREMIUM POST BUTTON */
        .post-btn {

            width: 100%;
            margin-top: 10px;

            padding: 15px;

            border: none;
            border-radius: 16px;

            background:
                linear-gradient(
                    135deg,
                    #4ade80,
                    #22c55e,
                    #16a34a
                );

            color: white;
            font-size: 16px;
            font-weight: 700;

            cursor: pointer;

            box-shadow:
                0 10px 30px rgba(34,197,94,0.45),
                inset 0 1px 0 rgba(255,255,255,0.35);

            transition: all 0.35s ease;
        }

        .post-btn:hover {

            transform: translateY(-3px) scale(1.03);

            box-shadow:
                0 18px 40px rgba(34,197,94,0.65),
                0 0 20px rgba(74,222,128,0.45);
        }

        .post-btn:active {
            transform: scale(0.98);
        }

    </style>
</head>

<body>

<div class="container">

    <!-- PAGE HEADER -->
    <div style="margin-bottom:25px;">
        <h1>Post Your Product 📦</h1>

        <p style="opacity:0.7;">
            List your product for auction and reach the highest bidder.
        </p>
    </div>

    <!-- FORM CARD -->
    <div class="card no-hover" style="
        max-width:700px;
        margin:auto;
        padding:30px;
    ">

        <h2 style="margin-bottom:20px;">Add Product</h2>

        <form method="POST" enctype="multipart/form-data">

            <input type="text"
                   name="title"
                   placeholder="Product Title"
                   required>

            <textarea name="description"
                      placeholder="Description"
                      required
                      style="height:110px;"></textarea>

            <select name="category" required>

                <option value="">Select Category</option>

                <option>Electronics</option>
                <option>Vehicle</option>
                <option>Fashion</option>
                <option>Furniture</option>

            </select>

            <input type="number"
                   name="starting_price"
                   placeholder="Starting Price"
                   required>

            <select name="product_condition" required>

                <option value="">Select Condition</option>

                <option>New</option>
                <option>Like New</option>
                <option>Used</option>

            </select>

            <label style="margin-top:10px;">
                Product Images
            </label>

            <input type="file"
                   name="images[]"
                   multiple
                   required>

            <label style="margin-top:10px;">
                Auction End Date & Time
            </label>

            <input type="datetime-local"
                   name="auction_end_time"
                   required>

            <br>

            <button type="submit"
                    name="add_product"
                    class="post-btn">

                🚀 Post Product

            </button>

        </form>

    </div>

</div>

</body>
</html>