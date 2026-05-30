

<?php



include("menu.php");

$id=$_POST['id'];

$name=$_POST['name'];
$price=$_POST['price'];
$photo=$_FILES['photo']['name'];
$remarks=$_POST['remarks'];

$q="UPDATE `aayu_tb` SET `name`='$name',`price`='$price',`photo`='$photo',`remarks`='$remarks' WHERE id=$id";


move_uploaded_file($_FILES['photo']['tmp_name'], "images/$photo");
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,'aayu_db');
$result=mysqli_query($con, $q);
echo "data updated";
?>

 