<?php

$conn = new mysqli("localhost", "root", "", "php_project");


if($conn->connect_error){
	die('connection failed : '. $conn->connect_error);
}


 ?>