<?php 
if (isset($_GET['music_title']) && isset($_GET['music_id'])) {
	$music_id = htmlentities($_GET['music_id']);
	$page_title = htmlentities($_GET['music_title']);
}else{
	header("Location: index.php");
}


$page_title = htmlspecialchars($GET['music_title']) . '| Moving Train Records';  //collect the page title $ music id 
require("includes/header.php");
require('includes/db.inc.php');
$music_id = intval($music_id);  

// A better way to query two separate tables and join them together...
$sql = "SELECT * FROM music WHERE music_id = '$music_id'";
$query = mysqli_query($link, $sql);
if (mysqli_num_rows($query) > 0) {
	$row = mysqli_fetch_array($query);
	$img_path = $row['image_path'];
	// $music_date = date('F jS Y', $row['music_date']);
	$music_title = $row['music_title'];
	$music_url = $row['music_url'];
	$artiste_name = $row['artiste_name'];
	$music_body = nl2br($row['music_body']);
	$music_date = date('F jS Y', $row['music_date']);
	
} 
 ?>


 <div class="postCont col-sm-12">
 	<center><h2>VIEW MUSIC</h2></center>
 	<div class="imgCont">
 		<img src="<?php echo $img_path; ?>">
 	</div>
 	<h1><?php echo $artiste_name . " : " . $music_title; ?></h1>
 	<div class="postBody">
 		<?php echo $music_body; ?>
 	</div>
 	<div class="download">
 		<a href="<?php echo $music_url; ?>">DOWNLOAD MUSIC</a>
 	</div><br>
 	<div class="download" style="margin-bottom: 10px;">
 		Posted on : <?php echo $music_date; ?>
 	</div>
 </div>

<?php require("includes/footer.php"); ?>
