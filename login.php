<?php
include 'db.php';
session_start();

$error = "";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        $_SESSION['id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];

        header("Location: index.php");
        exit();
    }
    else
    {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | Financial Budget System</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="login-body">

<div class="login-container">

    <!-- LEFT SIDE -->

    <div class="left-panel">

        <h5>💰 FINANCIAL BUDGET SYSTEM</h5>

        <h1>Welcome Back</h1>

        
    </div>

    <!-- RIGHT SIDE -->

    <div class="right-panel">

        <form method="POST">

            <h2>Login</h2>

            <?php
            if($error != "")
            {
                echo "<div class='error'>$error</div>";
            }
            ?>

            <label>Email Address</label>

            <input
            type="email"
            name="email"
            placeholder="Enter your email"
            required>

            <label>Password</label>

            <input
            type="password"
            name="password"
            placeholder="Enter your password"
            required>

            <button
            type="submit"
            name="login">
            Login
            </button>

            <p class="register-link">

                Don't have an account?

                <a href="register.php">
                    Register Here
                </a>

            </p>

        </form>

    </div>

</div>

</body>
</html>