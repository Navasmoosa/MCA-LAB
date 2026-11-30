<html>
<head></head>
<body>
	<table border=1>
		<tr>
			<th>ATTANDANCE PERCENTAGE</th>
			<th>SCORE</th>
		</tr>
		<tr>
			<td>91-100</td>
			<td>8</td>
		</tr>
		<tr>
			<td>87-90</td>
			<td>7</td>
		</tr>		
		<tr>
			<td>83-86</td>
			<td>5</td>
		</tr>		
		<tr>
			<td>79-82</td>
			<td>3</td>
		</tr>		
		<tr>
			<td>75-78</td>
			<td>1</td>
		</tr>		
	</table>
	<form method="POST" action="">
		Name:<input name="name">
		percentage:<input name="percentage">
		<button type="submit">Send</button>
	</form>
	<?php
	$name = $_POST['name']??" ";
	$attper = (int)($_POST['percentage']?? " ");
	echo "Name:- " .$name;
	if($attper>=91)
	{	
		echo "<br>". $attper."= Attendance mark 8 Marks";}
	elseif ($attper>=86 && $attper<91)
	{
		echo "<br>". $attper."= Attendance mark 7 Marks";}
	else
	{
	echo "<br>".$attper ." = Attendance mark 0 Marks ";
	}
	?>
	</body>

</html>