<html>
	<head>
		<title>Form</title>
	</head>
	<body bgcolor="332CD32">
	<center>
		<br>
		<h1><u>Registration Form</u></h1>
		<br><br>
		<form  method = "post" >
			<label><b>Name: </label>
			<input type="text" name="name" >
		        <br><br>
			<label>Email: </label>
			<input type="email" name="email" >
		        <br><br>
			<label>Age: </label>
			<input type="number" name="age">
		        <br><br>
			<label>Phone Number</label>
			<input type="number" name="pnum">
		        <br><br>
			<label>Gender: </label>
			<input type="radio" name="gender" value="male" >Male
			<input type="radio" name="gender" value="Female" >Female
		        <br><br>
			<label>Address: </label>
			<textarea name="address"  rows="4" cols="30" required></textarea>
		        <br><br>
			<label>Date of Birth: </label>
			<input type="date" name="dob" >
		        <br><br>
			<label>Password: </label>
			<input type="Password" name="pass" >
		        <br><br>
			<label>Confirm Password: </label>
			<input type="Password" name="conpass" >
		        <br><br>
			<input type="submit" name="Register" value="Register">
			<input type="reset" value="Clear">
		        <br><br>
		</form>
		<?php
	
		if(isset($_POST["Register"]))
		{
			 $name = $_POST['name'] ?? "";
       			 $email = $_POST['email'] ?? "";
        		$age = $_POST['age'] ?? "";
       			 $pnum = $_POST['pnum'] ?? "";
       			 $gender = $_POST['gender'] ?? "";
        		$address = $_POST['address'] ?? "";
        		$dob = $_POST['dob'] ?? "";
        		$pass = $_POST['pass'] ?? "";
       			 $conpass = $_POST['conpass'] ?? "";
			if ($name=="")
			{
				echo "Enter  the name";
				}
			else if (!preg_match("/^[a-zA-Z ]+$/", $name))
			{
				echo "Enter a valid name";
				}
			else if ($email=="")
			{
				echo "Enter the email";
				}
			else if (!filter_var($email, FILTER_VALIDATE_EMAIL))
			{
				echo  "Invalid Email Address";
				}
			else if ($pnum=="")
			{
				echo "Enter  the Phone number";
				}
			else if (!preg_match("/\d/",$pnum))
			{
				echo "Enter a valid phone number";
				
			}
			else if ($age == "")
			{
				echo "Enter  the Age";
				}
			else if (!preg_match("/\d/",$age))
			{
				echo "Enter a valid age";
				}
			else if ($age <1 || $age >100)
			{
				echo "Age should be only 1 to 100";
				}
			else if ($gender == "")
			{
				echo "Select  the gender";
				}

			else if ($dob == "")
			{
				echo "Enter  the Date of birth";
				}

			else if ($pass=="")
			{
				echo "Enter  the Password";
				}
			else if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $pass))
			{
				echo "Enter a valid Password";
				}
			else if ($conpass=="")
			{
				echo "Enter  the Conform Password";
				}
			else if ($pass !== $conpass)
			{
				echo "Password didn't Match";
				}
			else
			{
				echo "<h3>Registeration Successfull</h3>";
			}
		}
		?>

	</center>

	</body>
</html>