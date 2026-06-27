<?php
session_start();

include("cconfig.php");
if(isset($_SESSION['login_user']))
{
	header("location:chome.php");
}
  if($_SERVER['REQUEST_METHOD'] == "POST")
{
	$myusername=$_POST ['username'];
	$mypassword=$_POST ['password'];
	$password=md5($mypassword);
	$sql="SELECT s_id FROM staff WHERE s_name='$myusername' OR s_mail='$myusername' 
	OR s_cont='$myusername'
	AND s_pass='$password'";
	$result=mysql_query($sql);
	$row=mysql_fetch_array($result);
	
	
	$count=mysql_num_rows($result);


	if($count==1)
		
	
	{
		$_SESSION['login_user']=$myusername;
		header("location:chome.php");
	}
	else
	{
		echo "your login name or password is invalid";
}
}
?>

<html>
<head>
</head>

<body background="">
<form action="" method="POST">
<center>

<input type="text" id="username" name="username"
value="" placeholder="Enter Username or Email or Contact">

<input type="password" id="password" name="password"
value="" placeholder="Enter Password">

<input type="submit" value="log in" >
</form>

<h2>For New User Register Here.</h2>
<button><a class="" href="cform.php">

Register</a></button>
<button><a class="" href="cforgot.php">
Forgot Password</a></button>

</center>
</body>
</html>