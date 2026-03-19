<?php
session_start(); include 'db.php';
if(isset($_POST['add'])){
 $t=$_POST['title']; $c=$_POST['cat']; $d=$_POST['des']; $p=$_POST['price'];
 $conn->query("INSERT INTO packages(title,category,description,price) VALUES('$t','$c','$d',$p)");
 header('Location: manage_packages.php');
}
?>
<!DOCTYPE html><html><head><link rel='stylesheet' href='style.css'></head><body>
<div class='container'><h2>Add Package</h2>
<form method='post'>
<input name='title' placeholder='Title'>
<input name='cat' placeholder='Category'>
<input name='des' placeholder='Description'>
<input name='price' placeholder='Price'>
<button name='add'>Add</button>
</form>
</div></body></html>