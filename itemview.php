<?php 
$id=$_GET['id'];

$q="SELECT * FROM `aayu_tb` WHERE id=$id";
$con=mysqli_connect('localhost','root','');
$db=mysqli_select_db($con,'aayu_db');
$result=mysqli_query($con, $q);
$data=mysqli_fetch_array($result,MYSQLI_ASSOC);

include("menu.php");
 ?>
<div class="main-content">
    <div class="item-display">
      <img src="images/<?php echo $data['photo'] ?>">
 	  <h3>name : <?php echo $data['name'];?></h3>
 	  <h3>price : <?php echo $data['price'];?></h3>
 	  <h3>remarks : <?php echo $data['remarks'];?></h3>
    </div>

    <a href="updateform.php?id=<?php echo $id;?>">edit</a>
    <a href="delete.php?id=<?php echo $id; ?>" onclick="confirm('are you sure to delete')">DELETE</a>
</div>