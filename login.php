<?php

include 'config/database.php';
include 'config/session.php';

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn,
        "SELECT * FROM staff
        WHERE username='$username'
        AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);

        $_SESSION['staff_no'] = $user['staff_no'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DreamHome Login</title>

    <link rel="stylesheet" href="assets/css/login.css">

</head>

<body class="login-page">

<div class="login-overlay">

    <div class="login-box">

        <img src="assets/images/logo/logo.png" class="login-logo">

        <h2>DreamHome</h2>

        <p class="login-subtitle">
            Property Management System
        </p>

        <?php if($error != ""){ ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST" autocomplete="off">

            <!-- Fake autofill trap because Chrome is stubborn -->
            <input type="text"
                   name="fakeusernameremembered"
                   style="display:none">

            <input type="password"
                   name="fakepasswordremembered"
                   style="display:none">

            <div class="input-group">
                <input type="text"
                       name="username"
                       placeholder="Username"
                       autocomplete="off"
                       required>
            </div>

            <div class="input-group">
                <input type="password"
                       name="password"
                       placeholder="Password"
                       autocomplete="new-password"
                       required>
            </div>

            <button type="submit" name="login" class="login-button">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>