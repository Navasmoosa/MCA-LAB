<html>
<head>
<title>Player Detail</title>
</head>
<body>
<center>
	<h2>Football players</h2>
	<?php
	$Player = array("Messi", "Neymar", "Ronaldo", "Mbappe", "Suarez");
	echo "<table border='1'>";
	echo "<tr>";
	echo "<th>Sl. No</th>";
	echo "<th>Footballer Name</th>";
	echo "</tr>";
	for ($i = 0; $i < count($Player); $i++)
	{
	echo "<tr>";
	echo "<td>" . ($i + 1) . "</td>";
	echo "<td>" . $Player[$i] . "</td>";
	echo "</tr>";
	}
	echo "</table>";
	?>
</center>
</body>
</html>