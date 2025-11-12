<?php
if (isset($_POST['SUBMIT'])); 
    $a = $_POST["NAME"];
    $b = $_POST["DOB"];
    $c = $_POST["GENDER"];
    $d = $_POST["FATHERSNAME"];
    $e = $_POST["MOTHERSNAME"];
    $f = $_POST["MATRICULATIONBOARD"];
    $g = $_POST["CANDIDATEMOBILENUMBER"];
    $h = $_POST["CANDIDATEEMAILID"];
    $i = $_POST["PASSWORD"];
	
			 
  $con = new mysqli('localhost', 'root', '', 'mydb_db', 3307);
        if(!$con)
		{
            die('Could not connect: ' . $con->connect_error);
        }
		

   
        $sql = "INSERT INTO pscregistration(NAME, DOB, GENDER, FATHERSNAME, MOTHERSNAME, MATRICULATIONBOARD, CANDIDATEMOBILENUMBER, CANDIDATEEMAILID, PASSWORD)
                VALUES('$a', '$b', '$c', '$d', '$e', '$f', '$g', '$h', '$i')";

        
        $result = mysqli_query($con, $sql);

        if ($result) {
            
            echo "<script>
                    alert('Data inserted successfully! Please log in.')
                    window.location.href ='loginpage.html';
					</script>";
                
        } else {
           
            echo "<script>
                    alert('Failed to insert data. Error:') 
                     window.location.href ='newregister.html'; 
                     </script>";
        }
	
   

?>
