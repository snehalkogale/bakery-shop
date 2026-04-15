<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#111;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
color:white;
font-family:Segoe UI;
}

.card{
background:black;
border:2px solid #ffc107;
padding:40px;
width:350px;
}
</style>

</head>

<body>

<div class="card">

<h3 class="text-warning text-center mb-4">Admin Login</h3>

<form action="check_admin.php" method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<button class="btn btn-warning w-100">Login</button>

</form>

</div>

</body>
</html>