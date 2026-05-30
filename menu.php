<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<style>
		*{
			font-size: 19px;
 		}
		.nav-bar{
			background-color: #00ffff;
			color: white;
			display: block;
			padding: 10px;
		}
		.nav-bar p{
			display: inline-block;
		}
		.nav-bar a{
			float: right;
		}
		.left-menu{
			display: block;
			width: 25%;
			height: 300px;
			float: left;

		}
		.left-menu a{
			display: block;
			text-decoration: none;
			padding: 10px;
		}
	    .left-menu a:hover{
	    	background-color: gray;
	    }
	    .main-content fieldset{
	    	width: 90px;
	    }
	    .main-content{
	    	width: ;
	    }
	    .main-content table{
	    	width: 50%;
	    	border-collapse: collapse;

	    }
	    .main-content table td,.main-content table th {
	    	padding: 8px;
	    }
	    .main-content table tr:nth-child(even){
	    	background-color: rgba(0,255, 0, 0.1);
	    }
	    .main-content form input[type="text"], .main-content form input[type="number"], .main-content form input[type="file"]{
	    	display: block;

	    	padding: 3px;
	    }

	    .main-content form input[type="button"]{
	    	padding: 7px;
	    	cursor: pointer;
	    }
	    .item-display img{
	    	display: block;
	    	height: 300px;
	    	width: 300px;
	    }



	</style>
</head>
<body>
	<div class="nav-bar">
		<p> Welcome Nirajan Application</p>
		<a href="">logout</a>
	</div>
	<div class="left-menu">
		<a href="insertform.php">InsertItem</a>		
		<a href="display.php">DisplayItem</a>
		<a href="">signup</a>		
		<a href="">sales</a>
		<a href="">report</a>						
	</div>

</body>
</html>