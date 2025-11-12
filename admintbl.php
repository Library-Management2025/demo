<html>

</html>
<?php
session_start();
$con=new mysqli('localhost','root','','mydb_db',3307);
if(!$con)
{
    die ('couldnt connect:'.mysqli_error());
}

$sql="SELECT * FROM pscregistration ";
if($data=mysqli_query($con,$sql))
{

    echo "<table border='2' width=70%  height=40% align=center>";
    echo "<tr>";
   echo "<th>NAME</th>";
   echo "<th>DOB</th>";
    echo "<th>GENDER</th>";
    echo "<th>FATHERSNAME</th>";
   echo "<th>MOTHERSNAME</th>";
    echo "<th>MATRICULATIONBOARD</th>";
	echo "<th>CANDIDATEMOBILENUMBER</th>";
	echo "<th>CANDIDATEEMAILID</th>";
  echo "<th colspan=2>Operations</th>";
      echo "</tr>";

    while ($row = mysqli_fetch_array($data))
    {
//$_SESSION['id']=$row['bkid'];
/* echo"<tr>";
    echo"<td>".$row['bkid']."</td>";
    echo"<td>".$row['bkname']."</td>";
    echo"<td>".$row['bkauthor']."</td>";
    echo"<td>".$row['bkedition']."</td>";
    echo"<td>".$row['bkpublisher']."</td>";
    echo"<td>".$row['bkcopy']."</td>";
    "<td><a href='edit.php?id=<?php echo $row["bkid"]; ?>'>EDIT</a></td>";
"<td><a href='delete.php?id=<?php echo $row["bkid"]; ?>'>DELETE</a></td>";

echo"</tr>";
 */   
?>
<tr>
<td><?php echo $row["NAME"]; ?></td>
<td><?php echo $row["DOB"]; ?></td>
<td><?php echo $row["GENDER"]; ?></td>
<td><?php echo $row["FATHERSNAME"]; ?></td>
<td><?php echo $row["MOTHERSNAME"]; ?></td>
<td><?php echo $row["MATRICULATIONBOARD"]; ?></td>
<td><?php echo $row["CANDIDATEMOBILENUMBER"]; ?></td>
<td><?php echo $row["CANDIDATEEMAILID"]; ?></td>
<td><a href="adminedit1.php?id=<?php echo $row["NAME"]; ?>">Edit</a></td>
<td><a href="admindlt.php?id=<?php echo $row["NAME"]; ?>">Delete</a></td>
</tr>
<?php 
 }  
}
?>