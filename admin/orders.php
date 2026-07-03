<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../config.php");

$query = "SELECT * FROM orders";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Orders Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background:#f4f6f9;
        }
        h2{
            color:#0a3d2e;
        }
    </style>
</head>

<body>
<div class="container mt-5">
    <h2>Orders List</h2>

    <table class="table table-bordered table-striped mt-3">
        <tr class="table-dark">
            <th>Order ID</th>
            <th>User ID</th>
            <th>Total (Rs)</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['total']; ?></td>
            <td>
                <span class="badge bg-success">
                    <?php echo $row['status']; ?>
                </span>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>