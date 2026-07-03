<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Quran Store</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="card">
    <h2>Admin Login</h2>
    <input type="text" id="username" placeholder="Username">
    <input type="password" id="password" placeholder="Password">
    <button onclick="login()">Login</button>
</div>

<div id="panel" style="display:none;">

<h1>Admin Panel – Quran Store</h1>

    <h2>Add New Quran</h2>

    <input type="text" id="name" placeholder="Quran Name">
    <input type="number" id="price" placeholder="Price">

    <button onclick="addQuran()">Add Quran</button>

    <h3>Quran List</h3>
    <ul id="list"></ul>

</div>

<!-- ADD PRODUCT -->
<div class="card">
    <h2>Add New Quran</h2>
    <input type="text" id="name" placeholder="Quran Name">
    <input type="number" id="price" placeholder="Price">
    <button onclick="addQuran()">Add Quran</button>
</div>

<!-- VIEW PRODUCT -->
<div class="card">
    <h2>Quran List</h2>
    <ul id="list"></ul>
</div>

<script src="admin.js"></script>
</div>
</body>
</html>