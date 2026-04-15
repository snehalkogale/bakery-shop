<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: admin_login.php");
exit();
}

include "db.php";

$result = mysqli_query($conn,"SELECT * FROM orders");
$count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel - Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#111;
color:white;
font-family:Segoe UI;
}

h2{
color:#ffc107;
}

table{
background:black;
}

.btn-delete{
background:red;
border:none;
}

.btn-delete:hover{
background:darkred;
}

.logout-btn{
position:absolute;
right:30px;
top:20px;
}

.card{
background:black;
border:2px solid #ffc107;
}

</style>

</head>

<body>

<div class="container mt-5">

<a href="logout.php" class="btn btn-warning logout-btn">Logout</a>

<a href="add_product.php" class="btn btn-success mb-3">Add Product</a>

<h2 class="text-center mb-4">📦 Bakery Admin Dashboard</h2>

<div class="row mb-4">

<div class="col-md-4 mx-auto">
<div class="card text-center p-3">

<h4 class="text-warning">Total Orders</h4>
<h2><?php echo $count; ?></h2>

</div>
</div>

</div>

<table class="table table-dark table-bordered text-center">

<thead class="table-warning text-dark">

<tr>
<th>ID</th>
<th>Customer Name</th>
<th>Mobile</th>
<th>Product Price</th>
<th>Quantity</th>
<th>Total Price</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['customer_name']; ?></td>
<td><?php echo $row['mobile']; ?></td>
<td>₹<?php echo $row['product']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td class="text-warning">₹<?php echo $row['total_price']; ?></td>

<td>
<a href="delete_order.php?id=<?php echo $row['id']; ?>" 
class="btn btn-delete btn-sm">Delete</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>

<hr class="mt-5">

<h2 class="text-center text-warning mb-4">🍰 Bakery Products</h2>

<?php
$product_result = mysqli_query($conn,"SELECT * FROM products");
?>

<table class="table table-dark table-bordered text-center">

<thead class="table-warning text-dark">

<tr>
<th>ID</th>
<th>Product Name</th>
<th>Price</th>
<th>Category</th>
</tr>

</thead>

<tbody>

<?php
while($row=mysqli_fetch_assoc($product_result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo $row['category']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>