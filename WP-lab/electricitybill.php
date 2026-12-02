<html>
<head>
<title>Electricity Bill</title>
</head>
<body>
<center>
	<br><br>
	
	<h2>Electricity Bill</h2>
	<form method="POST" action="">
		Name :<input type="text" name="name" required>
		Cunsumable unit:<input type="number" name="cu" min=2 required>
		<button type="submit" name="calculate" value="calculate">Send</button>
	</form>
	<?php
	
	if(isset($_POST["calculate"]))
	{
	$name = $_POST['name']??" ";
	$cu = (int)($_POST['cu']?? " ");
	if($cu<=100)
	{	
		$amount=$cu * 1.50;

	}
	elseif ($cu<=200)
	{
		$amount=(($cu-100)*2.5)+(100*1.5);
	}
	elseif ($cu<=300)
	{
		$amount=(($cu-100)*4.0)+(100*1.5);
			}
	else
	{
		$amount=(($cu-100)*5.0)+(100*1.5);
	}
	echo "Name :- " .$name. "<br>";
	echo "consumable unit = " .$cu. "<br>";
	echo "Amount = " .$amount;

	}
	?>
</center>
</body>
</html>
