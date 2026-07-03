<?php
session_start();
include("../config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

if (isset($_POST['add_quran'])) {
    $title    = $_POST['title'];
    $language = $_POST['language'];
    $price    = $_POST['price'];

    $query = "INSERT INTO quran_books (title, language, price)
              VALUES ('$title', '$language', '$price')";

    if (mysqli_query($conn, $query)) {
        $success = "Quran added successfully!";
    } else {
        $error = "Something went wrong!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Quran | Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body{
            background:#f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar{
            min-height:100vh;
            background:#0a3d2e;
            color:#fff;
        }

        .sidebar a{
            display:block;
            padding:12px;
            color:#fff;
            text-decoration:none;
            border-radius:6px;
            margin-bottom:5px;
        }

        .sidebar a:hover{
            background:#f1c40f;
            color:#000;
        }

        .content-box{
            background:#fff;
            padding:30px;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,.1);
        }

        .form-control{
            padding:12px;
            border-radius:8px;
        }

        .btn-custom{
            background:#0a3d2e;
            color:#fff;
            padding:12px;
            border-radius:8px;
            font-weight:600;
        }

        .btn-custom:hover{
            background:#f1c40f;
            color:#000;
        }

        .page-title{
            font-weight:700;
            color:#0a3d2e;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 sidebar p-4">
            <h3 class="text-center mb-4">Admin Panel</h3>
            <a href="dashboard.php"><i class="fa fa-home me-2"></i> Dashboard</a>
            <a href="add_quran.php"><i class="fa fa-plus me-2"></i> Add Quran</a>
            <a href="view_quran.php"><i class="fa fa-book me-2"></i> View Qurans</a>
            <a href="orders.php"><i class="fa fa-shopping-cart me-2"></i> Orders</a>
            <a href="users.php"><i class="fa fa-users me-2"></i> Users</a>
            <a href="logout.php" class="text-danger fw-bold mt-3">
                <i class="fa fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-9 p-5">

            <h2 class="page-title mb-4">
                <i class="fa fa-book-open"></i> Add New Quran
            </h2>

            <div class="content-box col-md-7">

                <?php if($success){ ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php } ?>

                <?php if($error){ ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php } ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Quran Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Color Coded Quran" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Language</label>
                        <input type="text" name="language" class="form-control" placeholder="Arabic / Urdu / English" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Price (PKR)</label>
                        <input type="number" name="price" class="form-control" placeholder="e.g. 2500" required>
                    </div>

                    <button type="submit" name="add_quran" class="btn btn-custom w-100">
                        <i class="fa fa-plus"></i> Add Quran
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>