  <?php
$id=$_REQUEST['id'];
$con=new mysqli('localhost','root','','mydb_db',3307);
if(!$con)
{
    die ('couldnt connect:'.mysqli_error());
}
 $data = "SELECT * FROM pscregistration WHERE NAME='".$a."'";
 $result= mysqli_query($con,$data);
 $row = mysqli_fetch_array($result);
 ?>
<html lang="en">
<head>
  <title>Document</title>
</head>
<body>
<h2>Update Record</h2>
<form method="POST" action="adminedit.php"> 
<table>
<tr>
<td>NAME:</td>
<td><input name="NAME" type="hidden" value="<?php echo $row['NAME'];?>" /></td>
</tr>
<tr>
<td>DOB:</td>
<td> <input type=text name="DOB" value="<?php echo $row['DOB'];?>"></td>
</tr>
<tr>
<td>GENDER:</td>
<td><input type=text name="GENDER" value="<?php echo $row['GENDER'];?>"></td>
</tr>
<tr>
<td>FATHERSNAME: </td>
<td><input type=text name="FATHERSNAME" value="<?php echo $row['FATHERSNAME'];?>"></td>
</tr>
<tr>
<td>MOTHERSNAME:</td>
<td> <input type=text name="MOTHERSNAME" value="<?php echo $row['MOTHERSNAMEr'];?>"></td>
</tr>
<tr>
<td>MATRICULATIONBOARD:</td>
<td><input type=text name="MATRICULATIONBOARD" value="<?php echo $row['MATRICULATIONBOARD'];?>"></td>
</tr>
<tr>
<td>CANDIDATEMOBILENUMBER:</td>
<td><input type=text name="CANDIDATEMOBILENUMBER" value="<?php echo $row['CANDIDATEMOBILENUMBER'];?>"></td>
</tr>
<tr>
<td>CANDIDATEEMAILID:</td>
<td><input type=text name="CANDIDATEEMAILID" value="<?php echo $row['CANDIDATEEMAILID'];?>"></td>
</tr>
<tr>
<td colspan=2 align=center><input type=SUBMIT value=Update id="submit"></td>
</tr>
</table>
</form>
