<?php
session_start();
setcookie("my_name", "no", time() + 300);
header("Location: home.php");
?>