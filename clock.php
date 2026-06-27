<?php
session_start();
if(!isset($_SESSION['login_user']))
{
header("Location:clogin.php");
}
include("cconfig.php");
$user_check=$_SESSION['login_user'];
$ses_sql=mysql_query("select * from staff where s_name='$user_check' OR s_cont='$user_check'
 OR s_mail='$user_check'");
$row=mysql_fetch_array($ses_sql);
?>
<html>
<body>
<center style="color:#FFD700;"><h1>
<?php
echo "Welcome ".$data=$row['s_name' OR 's_cont' OR 's_mail'];
?>
</center></h1>
</body>
</html>