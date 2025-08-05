<?php 
$page_title = "Video | Moving Train Records";
require("includes/header.php");
require('includes/db.inc.php');
require('includes/functions.inc.php');
?>
<div class="main-container col-sm-12">
	<center><h1>VIDEOS</h1></center>
	<?php 
      $sql3 = "SELECT * FROM video ORDER BY video_date DESC LIMIT 10";
      $result3 = mysqli_query($link, $sql3);
       ?>

       <?php while ($rows = mysqli_fetch_array($result3)) {
      $img_path = $rows['image_path'];
      $video_id = $rows['video_id'];
      $video_title = $rows['video_title'];
      $artiste_name = $row['artiste_name'];
      $video_body = substr($rows['video_body'], 0, 200);
      $video_body = nl2br($video_body);
     ?>
       <!-- Transfer each page through the url -->
    <a href="view_video.php?video_id=<?php echo urldecode($video_id) . '&video_title=' . urldecode($video_title); ?>">
		<div class="box col-sm-5">
			<img src="<?php echo $img_path; ?>">
			<u><h5><?php echo $artiste_name . " * " . $video_title; ?></h5></u>
			<p><?php echo $video_body; ?></p>
		</div>
	</a>
    <?php } ?>
	
</div>
<?php require("includes/footer.php"); ?>