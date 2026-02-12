<?php

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['message'];

$servername = "localhost";
$username = "root";
$password = "";
$db = "myDB";

$conn = mysqli_connect($servername, $username, $password, $db);

if ($conn->connect_error){
    die("Connection failed:". $conn->connect_error);
}
$sql = "insert into const(name,email,phone,message) values('$name','$email','$phone','$message')";

if ($conn->query($sql) === TRUE) {
    echo "ADDED: ".$name.",".$email.",".$phone.",".$message;
} else {
    echo "Error: ".$sql."<br>".$conn->error;
}

$conn->close();

?>