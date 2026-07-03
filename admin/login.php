<?php
session_start();
include("../config.php");

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | Quran Store</title>
    <style>
        body{
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0a3d2e,#145a32);
            font-family:Arial, sans-serif;
        }
        .login-box{
            width:360px;
            background:#fff;
            padding:35px;
            border-radius:12px;
            box-shadow:0 15px 30px rgba(0,0,0,.3);
        }
        .login-box h2{
            text-align:center;
            margin-bottom:25px;
            color:#0a3d2e;
        }
        .login-box input{
            width:100%;
            padding:12px;
            margin:10px 0;
            border-radius:6px;
            border:1px solid #ccc;
            font-size:15px;
        }
        .login-box button{
            width:100%;
            padding:12px;
            background:#0a3d2e;
            color:#fff;
            border:none;
            border-radius:6px;
            font-size:16px;
            cursor:pointer;
        }
        .login-box button:hover{
            background:#f1c40f;
            color:#000;
        }
        .error{
            color:red;
            text-align:center;
            margin-top:10px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <?php if($error != ""){ ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>
</div>

</body>
</html>