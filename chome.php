<?php
include("clock.php");
?>
<html>
<head>
<title><?php
echo "Welcome ".$data=$row['s_name' OR 's_cont' OR 's_mail'];
?></title>
<body background="wbg2.jpg"><center style="color:black;">
<h1> Hii Welcome To Home Page<?php
echo " ".$data=$row['s_name' OR 's_cont' OR 's_mail'] ." You Can Search Your Students Info Here.." ;
?></h1>
<h3 style="color:#00D2FF;">
<?php
echo "".$data=$row['s_name' OR 's_cont' OR 's_mail'] ."  Search Box Is Below To Search" ;
include("csearch.php");
?></h3>
<button><a href="clogout.php">logout</a></button>
</center>
</body>
</html>
