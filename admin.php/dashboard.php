<?php
session_start();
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

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Dashboard CSS -->
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f8;
        }

        /* ===== SIDEBAR ===== */
        .sidebar{
            width:250px;
            height:100vh;
            background:#0a3d2e;
            position:fixed;
            left:0;
            top:0;
            padding:20px;
        }

        .sidebar h2{
            color:#fff;
            text-align:center;
            margin-bottom:30px;
        }

        .sidebar a{
            display:block;
            color:#fff;
            text-decoration:none;
            padding:12px 15px;
            margin-bottom:10px;
            border-radius:5px;
        }

        .sidebar a:hover{
            background:#f1c40f;
            color:#0a3d2e;
        }

        /* ===== MAIN ===== */
        .main{
            margin-left:250px;
            padding:30px;
        }

        .topbar{
            background:#fff;
            padding:15px 20px;
            border-radius:8px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        .topbar h3{
            color:#0a3d2e;
        }

        /* ===== CARDS ===== */
        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-top:30px;
        }

        .card{
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.12);
            text-align:center;
        }

        .card i{
            font-size:35px;
            color:#f1c40f;
            margin-bottom:10px;
        }

        .card h4{
            margin-bottom:5px;
            color:#333;
        }

        .card p{
            color:#777;
        }

        /* ===== FOOTER ===== */
        .footer{
            margin-top:40px;
            text-align:center;
            color:#888;
        }
    </style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <h2>Quran Admin</h2>

    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="add_quran.php"><i class="fas fa-plus"></i> Add Quran</a>
    <a href="view_quran.php"><i class="fas fa-book"></i> View Qurans</a>
    <a href="#"><i class="fas fa-users"></i> Users</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="main">

    <div class="topbar">
        <h3>Welcome, Admin</h3>
        <span>Online Quran Store & Learning Portal</span>
    </div>

    <!-- ===== DASHBOARD CARDS ===== -->
    <div class="cards">

        <div class="card">
            <i class="fas fa-book-quran"></i>
            <h4>Total Qurans</h4>
            <p>Manage Quran Products</p>
        </div>

        <div class="card">
            <i class="fas fa-shopping-cart"></i>
            <h4>Orders</h4>
            <p>View Customer Orders</p>
        </div>

        <div class="card">
            <i class="fas fa-users"></i>
            <h4>Users</h4>
            <p>Registered Students</p>
        </div>

        <div class="card">
            <i class="fas fa-chart-line"></i>
            <h4>Reports</h4>
            <p>Sales & Activity</p>
        </div>

    </div>

    <div class="footer">
        © 2026 Quran Store Admin Panel
    </div>

</div>

</body>
</html>