<?php include '../config.php'; ?>

<?php

if(isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // DEFAULT ROLE
    $role = "buyer";

    // CHECK EMAIL
    $check = mysqli_query($conn, "
        SELECT * FROM users
        WHERE email='$email'
    ");

    if(mysqli_num_rows($check) > 0) {

        echo "<script>alert('Email already exists');</script>";

    } else {

        $query = mysqli_query($conn, "
            INSERT INTO users(name, email, password, role)
            VALUES(
                '$name',
                '$email',
                '$password',
                '$role'
            )
        ");

        if($query) {

            echo "<script>
                alert('Registration successful');
                window.location='login.php';
            </script>";

        } else {

            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-container {
            width: 100%;
            max-width: 450px;
        }

        .register-card {
            padding: 40px;
        }

        .register-title {
            text-align: center;
            margin-bottom: 10px;
            font-size: 38px;
            font-weight: 700;
        }

        .register-subtitle {
            text-align: center;
            opacity: 0.7;
            margin-bottom: 30px;
        }

        /* PREMIUM CTA BUTTON */
        .register-btn {
            width: 100%;
            margin-top: 10px;

            padding: 15px;

            border: none;
            border-radius: 16px;

            background:
                linear-gradient(
                    135deg,
                    #facc15,
                    #f59e0b,
                    #ea580c
                );

            color: #111;
            font-size: 16px;
            font-weight: 700;

            cursor: pointer;

            box-shadow:
                0 10px 30px rgba(245,158,11,0.45),
                inset 0 1px 0 rgba(255,255,255,0.6);

            transition: all 0.35s ease;
        }

        .register-btn:hover {

            transform: translateY(-3px) scale(1.03);

            box-shadow:
                0 18px 40px rgba(245,158,11,0.65),
                0 0 20px rgba(251,191,36,0.5);
        }

        .register-btn:active {
            transform: scale(0.98);
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            opacity: 0.8;
        }

        .login-link a {
            color: gold;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>

<div class="register-container">

    <div class="card no-hover register-card">

        <h1 class="register-title">Create Account 🚀</h1>

        <p class="register-subtitle">
            Join the auction platform and start bidding
        </p>

        <form method="POST">

            <input type="text"
                   name="name"
                   placeholder="Full Name"
                   required>

            <input type="email"
                   name="email"
                   placeholder="Email Address"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Password"
                   required>

            <button type="submit"
                    name="register"
                    class="register-btn">

                ✨ Create Account

            </button>

        </form>

        <div class="login-link">
            Already have an account?
            <a href="login.php">Login</a>
        </div>

    </div>

</div>

</body>
</html>