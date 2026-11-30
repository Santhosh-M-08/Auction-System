<?php include '../config.php'; ?>
<?php include '../includes/navbar.php'; ?>

<?php
$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "
    SELECT * FROM notifications
    WHERE user_id='$user_id'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notifications</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div style="padding:40px;">
    <h1>Notifications 🔔</h1>
    <br>

    <?php
    if(mysqli_num_rows($query) > 0) {

        while($row = mysqli_fetch_assoc($query)) {
            echo "<div class='card' style='width:100%; margin-bottom:20px;'>";
            echo "<p>" . $row['message'] . "</p>";
            echo "<small>" . $row['created_at'] . "</small>";
            echo "</div>";
        }

    } else {
        echo "<p>No notifications yet.</p>";
    }
    ?>

</div>

</body>
</html>