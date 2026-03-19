<?php
session_start(); if(!isset($_SESSION['customer'])) die('Login required');
include 'db.php';
$data=$conn->query("SELECT * FROM packages");
?>
<!DOCTYPE html><html><head><link rel='stylesheet' href='style.css'></head><body>
<div class='container'><h2>Packages</h2>
<a href='logout.php'>Logout</a>
<table><tr><th>Title</th><th>Category</th><th>Price</th><th>Book</th></tr>
<?php while($r=$data->fetch_assoc()): ?>
<tr>
<td><?=$r['title']?></td><td><?=$r['category']?></td><td><?=$r['price']?></td>
<td><a href='book.php?id=<?=$r['id']?>'>Book</a></td>
</tr>
<?php endwhile; ?></table>
<a href='mybookings.php'>My Bookings</a>
</div>
</body></html>
