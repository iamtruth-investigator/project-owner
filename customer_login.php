<?php
session_start(); include 'db.php';
if(isset($_POST['login'])){
 $e=$_POST['email']; $p=$_POST['password'];
 $stmt = $conn->prepare("SELECT * FROM customers WHERE email=?");
 $stmt->bind_param("s", $e);
 $stmt->execute();
 $r = $stmt->get_result();
 $c=$r->fetch_assoc();
 if($c && password_verify($p,$c['password'])){
    $_SESSION['customer']=$c['id']; header('Location: dashboard.php');
 } else {$err='Invalid login';}
}
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"></head><body>
<div class='container'><h2>Customer Login</h2>
<?php if(isset($err)) echo "<p class='error'>$err</p>"; ?>
<form method='post'>
<input name='email' placeholder='Email'>
<input name='password' type='password' placeholder='Password'>
<button name='login'>Login</button>
</form>
<a href='register.php'>Register</a> | <a href='admin_login.php'>Admin Login</a>
</div></body></html>
