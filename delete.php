<?php 
include "menu.php";
$id=$_GET['id'];

$q="DELETE FROM `aayu_tb` WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,'aayu_db');
$result=mysqli_query($con,$q) or die(mysqli_error($con));
echo "item deleted";

?>