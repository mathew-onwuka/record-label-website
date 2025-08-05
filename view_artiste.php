<?php 
if (isset($_GET['artiste_name']) && isset($_GET['artiste_id'])) {
	$artiste_id = htmlentities($_GET['artiste_id']);
	$page_title = htmlentities($_GET['artiste_name']);
}else{
	header("Location: index.php");
}


$page_title = htmlspecialchars($GET['artiste_name']) . '| Moving Train Records';  //collect the page title $ artiste id 
require("includes/header.php");
require('includes/db.inc.php');
require('includes/functions.inc.php');
$artiste_id = intval($artiste_id);  

// A better way to query two separate tables and join them together...
$sql = "SELECT * FROM artiste WHERE artiste_id = '$artiste_id'";
$query = mysqli_query($link, $sql);
if (mysqli_num_rows($query) > 0) {
	$row = mysqli_fetch_array($query);
	$img_path = $row['image_path'];
	// $artiste_date = date('F jS Y', $row['artiste_date']);
	$artiste_name = $row['artiste_name'];
	$artiste_profession = $row['artiste_profession'];
	$artiste_profile = nl2br($row['artiste_profile']);
	
} 
 ?>


 <div class="postCont col-sm-12">
 	<center><h2>VIEW PROFILE</h2></center>
 	<div class="imgCont">
 		<img src="<?php echo $img_path; ?>">
 	</div>
 	<div class="userDet">
 		<p style="margin-top: 10px;"> <?php echo $artiste_profession; ?> </p>
 	</div>
 	<h1><?php echo $artiste_name; ?></h1>
 	<div class="postBody">
 		<?php echo $artiste_profile; ?>
 	</div>

 		<hr>
 	<!-- <div class="comment">

 		<h3>Update Bio:</h3> -->

 		<!-- Set the cookie field -->
		<!-- <form action="update_artiste.php" method="post" onsubmit="return validateForm(this);">
			 		<textarea name="artiste_profile" placeholder="Enter bio...(note that the old one will be replaced with the new one)."></textarea>

			 		<input type="hidden" name="artiste_id" value=" <?php echo $artiste_id; ?>">
			 		<input type="hidden" name="artiste_name" value=" <?php echo $artiste_name; ?>">
			 	
			 		<input type="submit" value="UPDATE" name="submit" style="background-color: #000; color: orange;">
		</form> -->
	<!-- </div> -->

 </div>

<?php require("includes/footer.php"); ?>