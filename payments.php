<?php
session_start(); include 'db.php';
$r=$conn->query("SELECT payments.id, bookings.id AS bid, payments.amount, payments.status FROM payments JOIN bookings ON bookings.id=payments.booking_id");
?>
<!DOCTYPE html><html><head><link rel='stylesheet' href='style.css'></head><body>
<div class='container'><h2>Payments</h2>
<table><tr><th>Payment ID</th><th>Booking ID</th><th>Amount</th><th>Status</th></tr>
<?php while($x=$r->fetch_assoc()): ?>
<tr><td><?=$x['id']?></td><td><?=$x['bid']?></td><td><?=$x['amount']?></td><td><?=$x['status']?></td></tr>
<?php endwhile; ?></table>
<a href='admin_dashboard.php'>Back</a>
</div></body></html>
