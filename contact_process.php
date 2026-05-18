<?php
 session_start();


if (!isset($_SESSION['user_id'])) {
    echo " Please login first to send message!";
    header("Location: http://localhost/hospital/login/input.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "hospital";

$conn = mysqli_connect($servername, $username, $password, $database);



$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['msg'];

$sql = "INSERT INTO contact(name,email,phone,message)
VALUES('$name','$email','$phone','$message')";

$result = mysqli_query($conn, $sql);

if($result){
    echo "Message Sent Successfully";
}
else{
    echo "Failed";
}

?>