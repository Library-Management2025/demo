<html>
<head>
<style>
fieldset {
	 margin:0 auto;
	}
</style>
</head>
<body align=center>
<form action=' ' method="POST">
<fieldset style="width:350px; height:150px";>
<legend><i> ADMIN LOGIN</i> </legend>
<label for="uname">Username:</label>
<input type="text" id="uname1" name="uname1"><br><br>
<label for="psd">Password:</label>
<input type="password" id="psd1" name="psd1"><br><br>
<input type="SUBMIT" value="Login"><br><br>
</fieldset>
</body>
</html>
<?php 
session_start();
if(isset($_POST['SUBMIT']));
$a=$_POST["uname1"];
$b=$_POST["psd1"];
$_SESSION['Name']=$a;

 $con=new mysqli('localhost','root','','mydb_db',3307);
    if(!$con)
    {
  die ('couldnot connect:'.mysqli_error());
  }
  
   echo "connect succesfull";
	


$sql = "SELECT * FROM  pscregistration where PASSWORD='$b' and NAME='$a'";
$RECORD = mysqli_query($con,$sql);


if ($a=='' && $b=='')
   {
	  echo "<script>alert('Please enter your Name and Password')</script>";
		
   }
 
 
 elseif (mysqli_num_rows($RECORD) === 1)
{

        $row = mysqli_fetch_assoc($RECORD);

        if ($row['NAME'] === $a && $row['PASSWORD'] === $b) 
		header("Location:project-page1.html");
}
else 
     {
		 echo"<script>
		 alert('Username&Password is Incorrect');
		 window.location.href ='loginpage.html';
		 </script>";
	 }
     
       exit;
?>
