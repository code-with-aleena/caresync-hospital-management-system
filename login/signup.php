<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "hospital");

if (isset($_POST['submit'])) {
    $name  = $_POST['fname'];
    $email = $_POST['email'];
    $pass  = $_POST['pass'];
    $role  = 'user'; // Normal user

    // Email already exist check
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        header("Location: input.php?error=exists");
        exit();
    }

    $query = "INSERT INTO users (name, email, password, role)
              VALUES ('$name', '$email', '$pass', '$role')";

    if (mysqli_query($conn, $query)) {
       
        $newId = mysqli_insert_id($conn);
        $_SESSION['user_id'] = $newId;
        $_SESSION['name']    = $name;
        $_SESSION['email']   = $email;
        $_SESSION['role']    = 'user';

        header("Location: http://localhost/hospital/login/input.php");
        exit();
    } else {
        header("Location: input.php");
        exit();
    }
}
?>