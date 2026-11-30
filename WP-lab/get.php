<html>
<body>
<form method="get" action="">
Name:<input name="name">
<button type="submit">Send</button>
</form>
<?php
$name =$_GET['name']??'Guest';
$age =(int)($_GET['age']??0);
echo "Hello, ".htmlspecialchars($name);
?></body>
</html>