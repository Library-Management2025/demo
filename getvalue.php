<?PHP
session_start();
if(isset($_POST['SUBMIT']));
$a=$_POST["uname"];
$b=$_POST["psd"];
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