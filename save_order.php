<?php
include "db.php";

$name = $_POST['customerName'];
$mobile = $_POST['mobileNumber'];
$product = $_POST['product'];
$quantity = $_POST['quantity'];
$total = $_POST['totalPrice'];

$sql = "INSERT INTO orders(customer_name,mobile,product,quantity,total_price)
VALUES('$name','$mobile','$product','$quantity','$total')";

$success = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Status</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#111;
color:white;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-family:Segoe UI;
}

.card{
background:black;
border:2px solid #ffc107;
padding:40px;
text-align:center;
max-width:500px;
}
</style>

</head>

<body>

<div class="card shadow-lg">

<?php if($success){ ?>

<h2 class="text-warning">🎉 Thank You For Your Order!</h2>

<p class="mt-3">
Dear <b><?php echo $name; ?></b>,<br>
Your order has been placed successfully.<br>
Our bakery will prepare your delicious item soon! 🍰
</p>

<p class="text-warning">
Order Details:<br>
Product Price: ₹<?php echo $product; ?><br>
Quantity: <?php echo $quantity; ?><br>
Total Price: ₹<?php echo $total; ?>
</p>

<a href="index.html" class="btn btn-warning mt-3">Back to Home</a>

<?php } else { ?>

<h3 class="text-danger">❌ Error Saving Order</h3>
<p>Please try again later.</p>

<?php } ?>

</div>

</body>
</html>