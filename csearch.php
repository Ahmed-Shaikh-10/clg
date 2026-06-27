<html>
<body>
<form action="" method="POST">
<center>
<!--SEARCH BY USER VALUE:--!>
<input type="text" name="searchname"><br>
<input type="submit" value="SEARCH" name="search">
</center>
</form>
</body>
</html>
<?php


   require_once("cconfig.php");
   if($_SERVER["REQUEST_METHOD"] == "POST")
   {
      $search = $_POST["searchname"];
	  $qry = mysql_query("SELECT * FROM regis WHERE r_name
	  LIKE '%$search%' OR r_cont LIKE '%$search%' OR r_id LIKE '%$search%' OR r_mail LIKE '%$search%' 
	  OR r_add LIKE '%$search%' OR r_dob LIKE '%$search%' OR r_bg LIKE '%$search%'");
	  while ($row = mysql_fetch_array($qry))
	  {
	     echo$row["r_id"]."<br/>";
		 echo$row["r_name"]."<br/>";
		 echo$row["r_cont"]."<br/>";
		 echo$row["r_mail"]."<br/>";
		 echo$row["r_add"]."<br/>";
		 echo$row["r_dob"]."<br/>";
		 echo$row["r_bg"]."<br/>";
		 echo$row["r_fn"]."<br/>";
		 echo$row["r_mn"]."<br/>";
		 echo$row["r_age"]."<br/>";
		 echo$row["r_result"]."<br/><br/>";
		}
	}
	?>