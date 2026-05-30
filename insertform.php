<?php 
include("menu.php") ?>
<div class="main-content">
	<h1>Insert data</h1>
	<hr>
	<fieldset>
	<form action="insert.php" method="post">
		name:<br><input type="text" name="name" >
		price:<br><input type="number" name="price">
		photo:<br><input type="file" name="photo">
		remarks:<br><input type="text" name="remarks">
		<input type="submit" name="btm" style="background-color: green; border:none;">
		<input type="reset" name="btm" style="background-color: blue; border:none;">
		<input type="button" name="btm" value="delete" style="background-color: white; border: none;">
		
	</form>
	</fieldset>
</div>
?>