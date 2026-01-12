<?php
//session
session_start();
 
//connection
 include("config/gbms.php");
 
//logout
session_destroy();
 
//redirect to login page
header("location: index.php?logout=1");
?>
