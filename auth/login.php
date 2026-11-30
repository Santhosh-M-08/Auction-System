<?php include '../config.php'; ?>

<?php

if(isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT * FROM users
        WHERE email='$email'
    ");

    if(mysqli_num_rows($query) > 0) {

        $user = mysqli_fetch_assoc($query);

        if($password == $user['password']) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            echo "<script>
                alert('Login successful');
                window.location='../buyer/auctions.php';
            </script>";

        } else {

            echo "<script>alert('Incorrect password');</script>";
        }

    } else {

        echo "<script>alert('User not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            padding: 40px;
        }

        .login-title {
            text-align: center;
            margin-bottom: 10px;
            font-size: 38px;
            font-weight: 700;
        }

        .login-subtitle {
            text-align: center;
            opacity: 0.7;
            margin-bottom: 30px;
        }

        /* PREMIUM LOGIN BUTTON */
        .login-btn {
            width: 100%;
            margin-top: 10px;

            padding: 15px;

            border: none;
            border-radius: 16px;

            background:
                linear-gradient(
                    135deg,
                    #60a5fa,
                    #3b82f6,
                    #2563eb
                );

            color: white;
            font-size: 16px;
            font-weight: 700;

            cursor: pointer;

            box-shadow:
                0 10px 30px rgba(59,130,246,0.45),
                inset 0 1px 0 rgba(255,255,255,0.35);

            transition: all 0.35s ease;
        }

        .login-btn:hover {

            transform: translateY(-3px) scale(1.03);

            box-shadow:
                0 18px 40px rgba(59,130,246,0.65),
                0 0 20px rgba(96,165,250,0.45);
        }

        .login-btn:active {
            transform: scale(0.98);
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
            opacity: 0.8;
        }

        .register-link a {
            color: gold;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>

<div class="login-container">

    <div class="card no-hover login-card">

        <h1 class="login-title">Welcome Back </h1>

        <p class="login-subtitle">
            Login to continue bidding and selling
        </p>

        <form method="POST">

            <input type="email"
                   name="email"
                   placeholder="Email Address"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Password"
                   required>

            <button type="submit"
                    name="login"
                    class="login-btn">

                🔐 Login

            </button>

        </form>

        <div class="register-link">
            Don't have an account?
            <a href="register.php">Register</a>
        </div>

    </div>

</div>

</body>
</html>