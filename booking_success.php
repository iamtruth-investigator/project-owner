<?php
include "db.php";

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM bookings WHERE id=$id");
$data = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Success</title>
</head>
<body>

<h2>Booking Confirmed 🎉</h2>

<p><b>Booking ID:</b> <?= $data['id'] ?></p>
<p><b>Name:</b> <?= $data['name'] ?></p>
<p><b>Total Paid:</b> ₹<?= $data['total'] ?></p>
<p><b>Status:</b> <?= $data['status'] ?></p>

<a href="index.php">Back to Home</a>

</body>
</html>
