<?php
include("../config.php");

$result = mysqli_query($conn, "SELECT * FROM qurans");

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Qurans | Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        table{
            width:90%;
            margin:30px auto;
            border-collapse:collapse;
            background:#fff;
        }
        th, td{
            padding:12px;
            border:1px solid #ddd;
            text-align:center;
        }
        th{
            background:#0a3d2e;
            color:white;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;margin-top:20px;">Quran List</h2>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
   
    <th>Price</th>
    <th>Image</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
  
    <td>Rs. <?php echo $row['price']; ?></td>
    <td>
        <img src="uploads/<?php echo $row['image']; ?>" width="70">
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>