<?php
session_start();

$name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Guest';
setcookie("my_name", $name, time() + 300);
header("Location: home.php");
?>