<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"]=="POST") {
$email=$_POST['email'];
$password=$_POST['password'];

$q=$conn->query("SELECT * FROM users WHERE email='$email'");
if($q->num_rows==1){
$u=$q->fetch_assoc();
if(password_verify($password,$u['password'])){
$_SESSION['user_id']=$u['id'];
$_SESSION['role']=$u['role'];
header("Location: ".$u['role']=="admin"?"admin.php":"dashboard.php");
exit();
}}
$error="Invalid login";
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body class="yellow-page">
<div class="form-box">
<h2>Login</h2>
<form method="post">
<input name="email" type="email" required placeholder="Email">
<input name="password" type="password" required placeholder="Password">
<button>Login</button>
<p class="error"><?= $error??"" ?></p>
</form>
</div>
</body>
</html>
