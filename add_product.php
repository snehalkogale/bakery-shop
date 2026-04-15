<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: admin_login.php");
exit();
}

include "db.php";

if(isset($_POST['add'])){

$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];

mysqli_query($conn,"INSERT INTO products(name,price,category)
VALUES('$name','$price','$category')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#111;
color:white;
}

.card{
background:black;
border:2px solid #ffc107;
}
</style>

</head>

<body>

<div class="container mt-5">

<h2 class="text-warning text-center mb-4">➕ Add Bakery Product</h2>

<div class="col-md-6 mx-auto">

<div class="card p-4">

<form method="POST">

<div class="mb-3">
<label>Product Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" name="price" class="form-control">
</div>

<div class="mb-3">
<label>Category</label>
<select name="category" class="form-control">
<option>Cake</option>
<option>Pastry</option>
<option>Bread</option>
</select>
</div>

<button name="add" class="btn btn-warning w-100">Add Product</button>

</form>

</div>

</div>

</div>

</body>
</html>