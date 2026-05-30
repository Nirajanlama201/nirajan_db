<?php
include("menu.php");
$name=$_POST['name'];
$price=$_POST['price'];
$photo=$_POST['photo'];
$remarks=$_POST['remarks'];

$query="INSERT INTO `aayu_tb`(`name`, `price`, `photo`, `remarks`) VALUES ('$name','$price','$photo','$remarks')";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,'aayu_db');
$result=mysqli_query($con, $query);
echo "success";
?>