<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if($username == "admin" && $password == "1234"){

$_SESSION['admin'] = $username;

header("Location: admin.php");
exit();

}else{

echo "<h3 style='color:red;text-align:center;'>❌ Wrong Username or Password</h3>";

}
?>