<?php session_start(); include 'db.php';
$bid=$_GET['id'];
$b=$conn->query("SELECT packages.price FROM bookings JOIN packages ON packages.id=bookings.package_id WHERE bookings.id=$bid")->fetch_assoc();
$amount=$b['price'];
if(isset($_POST['pay'])){
 $conn->query("INSERT INTO payments(booking_id,amount,method,status) VALUES ($bid,$amount,'Simple','Success')");
 $conn->query("UPDATE bookings SET status='Paid' WHERE id=$bid");
 header("Location: success.php?id=$bid");
}
?>
<!DOCTYPE html><html><head><link rel='stylesheet' href='style.css'></head><body>
<div class='container'><h2>Payment</h2>
<p>Amount: ₹<?=$amount?></p>
<form method='post'><button name='pay'>Pay Now</button></form>
</div></body></html>
