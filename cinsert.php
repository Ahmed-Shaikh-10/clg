<?php
include("cconfig.php");
if(($_SERVER['REQUEST_METHOD'] == 'POST'))
{
  $a = $_POST['name'];
  $b = $_POST['cont'];
  $c = $_POST['mail'];
  $d = $_POST['add'];
  $e = $_POST['dep'];
  $f = $_POST['work'];
  $g = $_POST['in'];
  $h = $_POST['out'];
  $h = $_POST['salary'];
  $i = md5($_POST['pass']);
  $qry = mysql_query("INSERT INTO a_clg.staff(s_name,s_cont,s_mail,s_add,s_depar,s_enter,s_out,s_salary,s_pass) VALUES
  ('$a','$b','$c','$d','$e','$f','$g','$h','$i')");

	if ($qry == true)
	{
	echo "<center>"."INSERT HOGYA FHIR RETURN JA KE CHECK KAR DATABASE ME"."</center>";
	//include("flogin.php");
	}
	else
	{
	echo "not".mysql_error();
	}

}
else
	{
	echo "Request method is not POST";
	}
?>