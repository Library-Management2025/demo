<?php
$a=$_REQUEST['a'];
$con=new mysqli('localhost','root','','mydb_db',3307);
if(!$con)
{
    die ('couldnt connect:'.mysqli_error());
}
$query = "DELETE FROM pscregistration WHERE NAME='".$a."'"; 
$result = mysqli_query($con,$query) ;
if($result)
{
 echo"<script>alert('Data Deleted ');
		 window.location.href ='admintbl.php';
		 </script>";
}
else{
echo"<script>alert('Data not deleted ');
		 window.location.href ='admintbl.php';
		 </script>";
 } 
?>