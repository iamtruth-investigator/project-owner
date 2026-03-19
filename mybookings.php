<?php
session_start();
include 'db.php';

if (!isset($_SESSION['customer'])) {
    header("Location: user_login.php");
    exit;
}

$cid = $_SESSION['customer'];
$r = $conn->query("SELECT email FROM customers WHERE id=$cid");
$email = $r->fetch_assoc()['email'];
$r = $conn->query("SELECT * FROM bookings WHERE email='$email'");
?>
<!DOCTYPE html>
<html>
<head>
<link rel='stylesheet' href='style.css'>
</head>
<body>
<div class='container'><h2>My Bookings</h2>
<table><tr><th>ID</th><th>Name</th><th>Email</th><th>From</th><th>To</th><th>Start Date</th><th>End Date</th><th>Total</th><th>Status</th></tr>
<?php while($row=$r->fetch_assoc()): ?>
<tr>
<td><?=$row['id']?>
</td>
<td><?=$row['name']?>
</td>
<td><?=$row['email']?>
</td>
<td><?=$row['fromLoc']?></td>
<td><?=$row['toLoc']?></td>
<td><?=$row['startDate']?></td>
<td><?=$row['endDate']?></td>
<td><?=$row['total']?></td>
<td><?=$row['status']?>
</td>
</tr>
<?php endwhile; ?>
</table>
<a href='dashboard.php'>Back</a>
</div>
</body>
</html>
