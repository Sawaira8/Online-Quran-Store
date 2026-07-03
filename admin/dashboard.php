<?php
session_start();

// agar admin login nahi hai to login page par bhej do
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Quran Store</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

   <style>
body{
    background:#eef2f7;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

/* SIDEBAR */
.sidebar{
    min-height:100vh;
    background:linear-gradient(180deg,#0a3d2e,#064635);
    color:#fff;
    padding-top:20px;
}

.sidebar h3{
    font-weight:600;
    letter-spacing:1px;
}

.sidebar a{
    color:#eaeaea;
    text-decoration:none;
    display:flex;
    align-items:center;
    padding:12px 15px;
    margin:6px 0;
    border-radius:6px;
    transition:0.3s;
    font-size:15px;
}

.sidebar a:hover{
    background:#f1c40f;
    color:#000;
    transform:translateX(5px);
}

/* MAIN */
h2{
    font-weight:600;
}

.card{
    border:none;
    border-radius:12px;
    background:#fff;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h5{
    color:#555;
    font-size:16px;
}

.card h2{
    color:#0a3d2e;
    font-weight:700;
}
</style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 sidebar p-4">
            <h3 class="text-center">Admin Panel</h3>
            <hr>

            <a href="dashboard.php">Dashboard</a>
<a href="add_quran.php">Add Quran</a>
<a href="view_quran.php">View Qurans</a>
<a href="orders.php">Orders</a>
<a href="users.php">Users</a>
<a href="logout.php" class="text-danger fw-bold">Logout</a>
        
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-9 p-4">

            <h2>Welcome, Admin 👋</h2>
            <p class="text-muted">Manage your Quran Store here</p>

            <div class="row mt-4">

                <div class="col-md-4">
                    <div class="card p-3 text-center">
                        <h5>Total Qurans</h5>
                        <h2>12</h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 text-center">
                        <h5>Total Orders</h5>
                        <h2>5</h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 text-center">
                        <h5>Users</h5>
                        <h2>8</h2>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
<<link rel="stylesheet" href="../style.css">
</body>
</html>