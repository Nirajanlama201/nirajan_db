<?php 
include("menu.php"); 

?>

<div class="main-content">
	<h1>item display</h1>
	<hr>
<?php
$query="SELECT ID,name,price,remarks FROM `aayu_tb`";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,'aayu_db');
$result=mysqli_query($con, $query);
echo "<table border=1 cellspacing=0>";
echo "<tr><th>sn<th>name<th>price<th>remarks<th>action</tr>";
while ($data=mysqli_fetch_array($result,MYSQLI_ASSOC)) 
{
	echo "<tr>";
	foreach ($data as $key => $value)
    {
		echo "<td>$value</td>";
	}
	$id=$data['ID'];
	echo "<td><a href='itemview.php?id=$id'>view</a></td>";
	echo "</tr>";
}
echo "</table>";
?>
</div>
