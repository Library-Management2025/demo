<?php
$con=new mysqli('localhost','root','','Library',3307);
if(!$con)
{
    die ('couldnt connect:'.mysqli_error());
}
if(isset($_POST{'SUBMIT'}));
$a=$_POST["NAME"];
$b=$_POST["DOB"];
$c=$_POST["GENDER"];
$d=$_POST["FATHERSNAME"];
$e=$_POST["MOTHERSNAME"];
$f=$_POST["MATRICULATIONBOARD"];
$g=$_POST["CANDIDATEMOBILENUMBER"];
$h=$_POST["CANDIDATEEMAILID"];
$sql="update pscregistration set NAME='".$a."',DOB='".$b."',GENDER='".$c."',FATHERSNAME='".$d."',MOTHERSNAME='".$e."' ',MATRICULATIONBOARD='".$f."' ',CANDIDATEMOBILENUMBER='".$g."' ',CANDIDATEEMAILID='".$h."'where bkid='".$id."'";
$result=mysqli_query($con,$sql);
if($result)
{
 echo"<script>alert('Data updated ');
		 window.location.href ='admintbl.php';
		 </script>";
}
else{
echo"<script>alert('Data not updated ');
		 window.location.href ='admintbl.php';
		 </script>";
 } 
?>