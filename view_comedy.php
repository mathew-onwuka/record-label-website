<?php 
if (isset($_GET['comedy_title']) && isset($_GET['comedy_id'])) {
	$comedy_id = htmlentities($_GET['comedy_id']);
	$page_title = htmlentities($_GET['comedy_title']);
}else{
	header("Location: index.php");
}


$page_title = htmlspecialchars($GET['comedy_title']) . '| Moving Train Records';  //collect the page title $ comedy id 
require("includes/header.php");
require('includes/db.inc.php');
$comedy_id = intval($comedy_id);  

// A better way to query two separate tables and join them together...
$sql = "SELECT * FROM comedy WHERE comedy_id = '$comedy_id'";
$query = mysqli_query($link, $sql);
if (mysqli_num_rows($query) > 0) {
	$row = mysqli_fetch_array($query);
	$img_path = $row['image_path'];
	// $comedy_date = date('F jS Y', $row['comedy_date']);
	$comedy_title = $row['comedy_title'];
	$comedy_url = $row['comedy_url'];
	$comedy_body = nl2br($row['comedy_body']);
	$comedy_date = date('F jS Y', $row['comedy_date']);
	
} 
 ?>


 <div class="postCont col-sm-12">
 	<center><h2>VIEW COMEDY</h2></center>
 	<div class="imgCont">
 		<img src="<?php echo $img_path; ?>">
 	</div>
 	<h1><?php echo $comedy_title; ?></h1>
 	<div class="postBody">
 		<?php echo $comedy_body; ?>
 	</div>
 	<div class="download">
 		<a href="<?php echo $comedy_url; ?>">VIEW EXTERNAL LINK</a>
 	</div><br>
 	<div class="download" style="margin-bottom: 10px;">
 		Posted on : <?php echo $comedy_date; ?>
 	</div>
 </div>

<?php require("includes/footer.php"); ?>