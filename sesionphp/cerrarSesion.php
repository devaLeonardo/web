<?php
session_start();
$infoEmp=$_REQUEST["numEmp"];
session_destroy();

header("location: login.php");

?>