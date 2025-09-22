<?php

include "db.php";

if(isset($_POST['order'])){

	foreach($_POST['order'] as $item){
		$id = $item['id'];
		$position = $item['position'];
		$conn-> query("UPDATE users SET sort_order = '$postion' WHERE id= '$id'");
	}
	echo "Order Updated Successfully!";

}


?>