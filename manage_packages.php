<?php
session_start(); include 'db.php';
$r=$conn->query("SELECT * FROM packages");
?>
<!DOCTYPE html><html><head><link rel='stylesheet' href='style.css'></head><body>
<div class='container'><h2>Packages</h2>
<a href='add_package.php'>Add Package</a>
<table><tr><th>ID</th><th>Title</th><th>Price</th><th>Action</th></tr>
<?php while($x=$r->fetch_assoc()): ?>
<tr>
<td><?=$x['id']?></td><td><?=$x['title']?></td><td><?=$x['price']?></td>
<td><a href='delete_package.php?id=<?=$x['id']?>'>Delete</a></td>
</tr>
<?php endwhile; ?></table>
<a href='admin_dashboard.php'>Back</a>
</div></body></html>