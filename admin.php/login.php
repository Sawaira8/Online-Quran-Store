<?php
session_start();
include("config.php"); // path correct rakhna

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // password ko escape NAHI karna

    // sirf username se user lao
    $query = "SELECT * FROM users WHERE username='$username'";
    $run   = mysqli_query($conn, $query);

    if ($run && mysqli_num_rows($run) == 1) {

        $user = mysqli_fetch_assoc($run);

        // 🔐 hashed password verify
        if (password_verify($password, $user['password'])) {

            // session set
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: index.php"); // ya dashboard.php
            exit();

        } else {
            $error = "Invalid Password";
        }

    } else {
        $error = "Invalid Username";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Login | Quran Store</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(120deg,#0a3d2e,#145a32);
}
.login-box{
    width:360px;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 15px 35px rgba(0,0,0,.25);
}
.login-box h2{
    text-align:center;
    color:#0a3d2e;
    margin-bottom:20px;
}
.input-box{
    margin-bottom:15px;
}
.input-box input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    outline:none;
}
.input-box input:focus{
    border-color:#0a3d2e;
}
.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    background:#0a3d2e;
    color:#fff;
    font-size:16px;
    cursor:pointer;
}
.btn:hover{
    background:#145a32;
}
.error{
    background:#fde2e2;
    color:#c0392b;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    text-align:center;
}
.link{
    text-align:center;
    margin-top:15px;
}
.link a{
    color:#0a3d2e;
    text-decoration:none;
    font-weight:500;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>User Login</h2>

    <?php if($error!=""){ ?>
        <div class="error"><?= $error ?></div>
    <?php } ?>

    <form method="POST">
        <div class="input-box">
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button class="btn" name="login">Login</button>
    </form>

    <div class="link">
        Don’t have an account? <a href="register.php">Register</a>
    </div>
</div>

</body>
</html>