<?php 
if (isset($_GET['event_title']) && isset($_GET['event_id'])) {
	$event_id = htmlentities($_GET['event_id']);
	$page_title = htmlentities($_GET['event_title']);
}else{
	header("Location: index.php");
}


$page_title = htmlspecialchars($GET['event_title']) . '| Moving Train Records';  //collect the page title $ event id 
require("includes/header.php");
require('includes/db.inc.php');
$event_id = intval($event_id);  

// A better way to query two separate tables and join them together...
$sql = "SELECT * FROM events WHERE event_id = '$event_id'";
$query = mysqli_query($link, $sql);
if (mysqli_num_rows($query) > 0) {
	$row = mysqli_fetch_array($query);
	$img_path = $row['image_path'];
	// $event_date = date('F jS Y', $row['event_date']);
	$event_title = $row['event_title'];
	$event_url = $row['event_url'];
	$event_body = nl2br($row['event_body']);
	$event_date = date('F jS Y', $row['event_date']);
	
} 
 ?>


 <div class="postCont col-sm-12">
 	<center><h2>VIEW EVENT</h2></center>
 	<div class="imgCont">
 		<img src="<?php echo $img_path; ?>">
 	</div>
 	<h1><?php echo $event_title; ?></h1>
 	<div class="postBody">
 		<?php echo $event_body; ?>
 	</div>
 	<div class="download">
 		<a href="<?php echo $event_url; ?>">VIEW EXTERNAL LINK</a>
 	</div><br>
 	<div class="download" style="margin-bottom: 10px;">
 		Posted on : <?php echo $event_date; ?>
 	</div>
 </div>

<?php require("includes/footer.php"); ?>