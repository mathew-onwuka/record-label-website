<?php 
if (isset($_GET['video_title']) && isset($_GET['video_id'])) {
	$video_id = htmlentities($_GET['video_id']);
	$page_title = htmlentities($_GET['video_title']);
}else{
	header("Location: index.php");
}


$page_title = htmlspecialchars($GET['video_title']) . '| Moving Train Records';  //collect the page title $ video id 
require("includes/header.php");
require('includes/db.inc.php');
$video_id = intval($video_id);  

// A better way to query two separate tables and join them together...
$sql = "SELECT * FROM video WHERE video_id = '$video_id'";
$query = mysqli_query($link, $sql);
if (mysqli_num_rows($query) > 0) {
	$row = mysqli_fetch_array($query);
	$img_path = $row['image_path'];
	// $video_date = date('F jS Y', $row['video_date']);
	$video_title = $row['video_title'];
	$video_url = $row['video_url'];
	$artiste_name = $row['artiste_name'];
	$video_body = nl2br($row['video_body']);
	$video_date = date('F jS Y', $row['video_date']);
	
} 
 ?>


 <div class="postCont col-sm-12">
 	<center><h2>VIEW VIDEO</h2></center>
 	<div class="imgCont">
 		<img src="<?php echo $img_path; ?>">
 	</div>
 	<h1><?php echo $artiste_name . " : " . $video_title; ?></h1>
 	<div class="postBody">
 		<?php echo $video_body; ?>
 	</div>
 	<div class="download">
 		<a href="<?php echo $video_url; ?>">CHECKOUT VIDEO</a>
 	</div><br>
 	<div class="download" style="margin-bottom: 10px;">
 		Posted on : <?php echo $video_date; ?>
 	</div>
 </div>

<?php require("includes/footer.php"); ?>
