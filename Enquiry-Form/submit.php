<?php 

//Database Connection
$conn = new mysqli("localhost","root","" ,"form_db");

if($conn->connect_error){
        die("Connection Failed" .$conn->connect_error);
}

$name = $_POST["name"];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contact_form (name, email, message)
VALUES ('$name', '$email', '$message')";

if($conn->query($sql)=== TRUE){
    echo "Data saved successfully!";
    echo "<a href='index.php'>Go back to form</a>";
}
else{
 echo "Error" .$conn->error;
}

$conn->close();

?>