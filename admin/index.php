<?php
session_start();

/* ====== ADMIN LOGIN CHECK ====== */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* ====== DATABASE CONNECTION ====== */
include("../config.php");

/* ====== COUNTS ====== */
$total_qurans  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM qurans"));
$total_users   = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
$total_orders  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));

/* ====== LATEST ORDERS ====== */
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel | Quran Store</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}
body{
    background:#f4f6f9;
}
.sidebar{
    width:250px;
    height:100vh;
    background:#0a3d2e;
    position:fixed;
    left:0;
    top:0;
    padding:30px 20px;
}
.sidebar h2{
    color:#fff;
    text-align:center;
    margin-bottom:40px;
}
.sidebar a{
    display:block;
    color:#ddd;
    padding:12px 15px;
    margin-bottom:10px;
    border-radius:8px;
    transition:.3s;
}
.sidebar a:hover{
    background:#1abc9c;
    color:#fff;
}
.main{
    margin-left:250px;
    padding:30px;
}
.top-bar{
    background:#fff;
    padding:15px 25px;
    border-radius:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
}
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
    gap:25px;
    margin-top:30px;
}
.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,.12);
}
.card h3{
    color:#0a3d2e;
    margin-bottom:10px;
}
.card span{
    font-size:32px;
    font-weight:700;
}
.table-box{
    background:#fff;
    margin-top:40px;
    padding:25px;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,.12);
}
table{
    width:100%;
    border-collapse:collapse;
}
th{
    background:#0a3d2e;
    color:#fff;
    padding:12px;
}
td{
    padding:12px;
    text-align:center;
}
tr:nth-child(even){
    background:#f7f7f7;
}
.badge{
    padding:6px 14px;
    border-radius:20px;
    color:#fff;
    font-size:13px;
}
.success{ background:#28a745; }
.pending{ background:#ffc107; color:#000; }
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="index.php">Dashboard</a>
    <a href="qurans.php">Manage Qurans</a>
    <a href="orders.php">Orders</a>
    <a href="users.php">Users</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <div class="top-bar">
        <h2>Dashboard</h2>
        <strong>Welcome, Admin</strong>
    </div>

    <!-- CARDS -->
    <div class="cards">
        <div class="card">
            <h3>Total Qurans</h3>
            <span><?php echo $total_qurans; ?></span>
        </div>

        <div class="card">
            <h3>Total Users</h3>
            <span><?php echo $total_users; ?></span>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <span><?php echo $total_orders; ?></span>
        </div>
    </div>

    <!-- LATEST ORDERS -->
    <div class="table-box">
        <h3>Latest Orders</h3>
        <br>
        <table>
            <tr>
                <th>Order ID</th>
                <th>User ID</th>
                <th>Total</th>
                <th>Status</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($orders)){ ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['user_id']; ?></td>
                <td>Rs. <?php echo $row['total']; ?></td>
                <td>
                    <span class="badge <?php echo ($row['status']=='Completed')?'success':'pending'; ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
  <section class="footer">

<div class="box-container">

<div class="box">
<h3>Quick Links</h3>
<a href="#home">Home</a>
<a href="#products">Qurans</a>
<a href="#review">Reviews</a>
<a href="#contact">Contact</a>
</div>

<div class="box">
<h3>Contact Info</h3>
<a href="#">+92 300 1234567</a>
<a href="#">quranstore@gmail.com</a>
<a href="#">Pakistan</a>
<img src="images/payment.png">
</div>

</div>

<div class="admin-center">
    <a href="admin/index.php" class="admin-btn">
        <i class="fas fa-user-shield"></i> Admin Panel
    </a>
</div>

<div class="footer-bottom">
  
    © 2026 Online Quran Store | Designed By Sawaira Imran
</div>

</section>
</div>
</body>
</html>