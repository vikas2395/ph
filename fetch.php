<?php

include "db.php";

$sql = "SELECT * FROM users ORDER By sort_order ASC";
$result = $conn->query($sql);
$sr = 1;


while($row = $result->fetch_assoc()){
	echo "<tr id='{$row['id']}'>
			<td>{$sr}</td>
			<td>{$row['name']}</td>
			<td>{$row['email']}</td>
			<td><img src='uploads/{$row['image']}' width='50'></td>
		  </tr>
			";
	$sr++;
}

?>