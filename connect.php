<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

    <style>
   h2{
    color:blue;
    text-align: center;
    font-size: 40px;

   }
   h3{
    color:blueviolet;
    text-align: center;
    font-size: 30px;
   }
   .lnk{
    text-align: center;
    font-size: 20px;
   }

    </style>
</head>
<body>
    
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$database = "test1";  // your database name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST["submit"])){
    $name = $conn->real_escape_string($_POST["name"]);
    $age = $conn->real_escape_string($_POST["age"]);
    $phone = $conn->real_escape_string($_POST["phone"]);
    $email = $conn->real_escape_string($_POST["email"]);
      
    // Insert into your table (users or test1 depending on what you named it)
    $sql = "INSERT INTO users (name, age, phone, email) 
            VALUES ('$name', '$age', '$phone', '$email')";

    if ($conn->query($sql) === TRUE){
        
        echo "<h2>Congratutions!!!, You have Successfully Registered✅✅✅!!</h2>";
           echo "<h3>Click button below to register again</h3>";
        echo "<br><a class = 'lnk' href='start.php'>Go back to form</a>";
        
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();

?>
</body>
</html>
