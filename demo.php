<?php
if (isset($_POST['SUBMIT'])) {  
    // Get user input
    $a = $_POST["NAME"];
    $b = $_POST["DOB"];
    $c = $_POST["GENDER"];
    $d = $_POST["FATHERSNAME"];
    $e = $_POST["MOTHERSNAME"];
    $f = $_POST["MATRICULATIONBOARD"];
    $g = $_POST["CANDIDATEMOBILENUMBER"];
    $h = $_POST["CANDIDATEEMAILID"];
    $i = $_POST["PASSWORD"];

    // Sanitize inputs to avoid issues like XSS or other unwanted behaviors
    $a = htmlspecialchars($a);
    $b = htmlspecialchars($b);
    $c = htmlspecialchars($c);
    $d = htmlspecialchars($d);
    $e = htmlspecialchars($e);
    $f = htmlspecialchars($f);
    $g = htmlspecialchars($g);
    $h = htmlspecialchars($h);
    $i = htmlspecialchars($i);

    // Create a connection to the database
    $con = new mysqli('localhost', 'root', '', 'mydb_db', 3307);

    // Check if the connection is successful
    if ($con->connect_error) {
        die('Could not connect: ' . $con->connect_error);
    }

    // Use prepared statements to prevent SQL injection
    $stmt = $con->prepare("INSERT INTO pscregistration (NAME, DOB, GENDER, FATHERSNAME, MOTHERSNAME, MATRICULATIONBOARD, CANDIDATEMOBILENUMBER, CANDIDATEEMAILID, PASSWORD) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $a, $b, $c, $d, $e, $f, $g, $h, $i);

    // Execute the prepared statement
    if ($stmt->execute()) {
        echo "<script>
                alert('Data inserted successfully! Please log in.');
                window.location.href = 'loginpage.html';
                exit();
              </script>";
    } else {
        echo "<script>
                alert('Failed to insert data. Error: " . $stmt->error . "');
                window.location.href = 'newregister.html';
                exit();
              </script>";
    }

    // Close the statement and connection
    $stmt->close();
    $con->close();
}
?>
