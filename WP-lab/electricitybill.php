<html>
<head>
<title>Electricity Bill</title>
</head>
<body>
<center>
	<h2>Electricity Bill</h2>
	<form method="POST" action="">
		Name:<input name="name">
		Cunsumable unit:<input name="cu">
		<button type="submit" name="calculate" value="calculate">Send</button>
	</form>
	<?php
	$name = $_POST['name']??" ";
	$cu = (int)($_POST['cu']?? " ");
	echo "Name:- " .$name. "<br>";
	if(isset($_POST["calculate"]))
	{
	if($cu<=100)
	{	
		$amount=$cu * 1.50;
		echo "Amount" .$amount;

	}
	elseif ($cu>=200 && $cu<101)
	{
		$amount=(($cu-100)*2.5)+(100*1.5);
		echo "Amount" .$amount;
	}
	elseif ($cu>=300 && $cu<200)
	{
		$amount=(($cu-100)*4.0)+(100*1.5);
		echo "Amount" .$amount;
	}
	elseif ($cu<=300)
	{
		$amount=(($cu-100)*5.0)+(100*1.5);
		echo "Amount" .$amount;
	}
	else
	{
	echo "invalid input";
	}
}
	?>
</center>
</body>
</html>