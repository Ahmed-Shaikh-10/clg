<?php
include("cconfig.php");
if($_SERVER['REQUEST_METHOD'] == 'POST')
{
$s_name= $_POST['name'];
$s_pass= md5($_POST['password']);
$qry = mysql_query("UPDATE a_clg.staff SET s_pass ='$s_pass' WHERE staff.s_name ='$s_name' ");

if($qry == true)
  {
echo "password changed";
  }
else
  {
echo "not".mysql_error();
  }
}
else
{
echo "not post";
}

?>
