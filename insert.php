<?php

include "db.php";

$name = $_POST["name"];
$email = $_POST["email"];
$password = password_hash($_POST["name"], PASSWORD_BCRYPT);

$imageName = "";

if(!empty($_FILES['image']['name'])){
	$imageName = time()."_".basename($_FILES['image']['name']);
	move_uploaded_file($_FILES['image']['name'], "uploads/".$imageName);
}



$res = $conn->query("SELECT MAX(sort_order) as max_order FROM users");
$row = $res->fetch_assoc();
$max_order = $row['max_order']+1;


$sql = "INSERT INTO users (name, email, password, image, sort_order) VALUES ('$name', '$email','$password','$imageName','$max_order')";

if($conn->query($sql)){
	echo "User Inserted Successfully!";
}else{
	echo "Error : ".$conn->error;
}


?>