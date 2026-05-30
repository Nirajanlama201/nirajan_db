<?php 
include("menu.php");
$id=$_GET['id'];

$q="SELECT * FROM `aayu_tb` WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,'aayu_db');
$result=mysqli_query($con, $q);
$data=mysqli_fetch_array($result,MYSQLI_ASSOC);

?>


<div class="main-content">
	<h1>Item update</h1>
	<hr>
	<fieldset>
	<form action="updateitem.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?php  echo $id; ?>">

		name:<br><input type="text" name="name" value="<?php echo $data['name'];?>" >
		price:<br><input type="number" name="price" value="<?php echo $data['price'];?>">
		photo:<br><input type="file" name="photo" value="<?php echo $data['photo'];?>">
		remarks:<br><input type="text" name="remarks" value="<?php echo $data['remarks'];?>">
		<input type="submit" name="btm" style="background-color: green; border:none;">
		<input type="reset" name="btm" style="background-color: blue; border:none;">
		<input type="button" name="btm" value="delete" style="background-color: white; border: none;">
		
	</form>
	</fieldset>
</div>
