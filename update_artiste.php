<?php 
ob_start();
require('includes/db.inc.php');
require('includes/functions.inc.php');
$err_flag = false;

if (isset($_POST['artiste_profile']) AND !empty($_POST['artiste_profile'])) {
	$artiste_profile = sanitize($_POST['artiste_profile']);
}else{
	$err_flag = true;
}

$artiste_id = intval($_POST['artiste_id']);
$artiste_name = $_POST['artiste_name'];

if ($err_flag == false) {
	$sql = ("UPDATE artiste SET artiste_profile = '$artiste_profile' WHERE $artiste_id = '$artiste_id'");

	 $query = mysqli_query($link, $sql);
	 if ($query) {
	 	// echo '<script>alert("Update added successfully");</script>';  //Can be ignored...

	 	header("Location: view_artiste.php?artiste-id=$artiste_id&artiste_name=$artiste_name");
	 }
}

 ?>