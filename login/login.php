<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "hospital");

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $pass  = $_POST['pass'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $a = mysqli_query($conn, $query);

    if ($a && mysqli_num_rows($a) > 0) {
        $r = mysqli_fetch_assoc($a);

        // Session save karo
        $_SESSION['user_id'] = $r['id'];
        $_SESSION['name']    = $r['name'];
        $_SESSION['email']   = $r['email'];
        $_SESSION['role']    = $r['role'];

       
        header("Location: ../home.php");
        exit();

    } else {
       
        echo "<script>alert('Invalid email or password! Please create an account first.'); window.location.href='input.php';</script>";
        
        exit();
    }
}
?>