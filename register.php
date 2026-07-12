<?php
include 'db.php';

$error = "";

if(isset($_POST['register']))
{
    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn,$_POST['confirm_password']);

    if($password != $confirm_password)
    {
        $error = "Passwords do not match!";
    }
    else
    {
        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check)>0)
        {
            $error = "Email already exists!";
        }
        else
        {
            $sql = "INSERT INTO users(fullname,email,password)
                    VALUES('$fullname','$email','$password')";

            if(mysqli_query($conn,$sql))
            {
                echo "<script>
                alert('Registration Successful!');
                window.location='login.php';
                </script>";
            }
            else
            {
                $error = "Registration Failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | Financial Budget System</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="login-body">

<div class="login-container">

    <!-- LEFT PANEL -->

    <div class="left-panel">

        <h5>💰 FINANCIAL BUDGET SYSTEM</h5>

        <h1>Create Account</h1>

        

    </div>

    <!-- RIGHT PANEL -->

    <div class="right-panel">

        <form method="POST">

            <h2>Register</h2>

            <?php
            if($error!="")
            {
                echo "<div class='error'>$error</div>";
            }
            ?>

            <label>Full Name</label>

            <input
            type="text"
            name="fullname"
            placeholder="Enter your full name"
            required>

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
            placeholder="Create password"
            required>

            <label>Confirm Password</label>

            <input
            type="password"
            name="confirm_password"
            placeholder="Confirm password"
            required>

            <button
            type="submit"
            name="register">
            Register
            </button>

            <p class="register-link">

                Already have an account?

                <a href="login.php">
                    Login Here
                </a>

            </p>

        </form>

    </div>

</div>

</body>
</html>