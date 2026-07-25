<?php
ob_start();
session_start();
session_unset();   // clear all session variables
session_destroy(); // destroy session completely
header("Location: login.php");
exit;