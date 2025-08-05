<?php 
$page_title = "Music | Moving Train Records";
require("includes/header.php");
require('includes/db.inc.php');
require('includes/functions.inc.php');
?>
<div class="main-container col-sm-12">
	<center><h1>MUSIC</h1></center>
	<?php 
      $sql3 = "SELECT * FROM music ORDER BY music_date DESC LIMIT 10";
      $result3 = mysqli_query($link, $sql3);
       ?>

       <?php while ($rows = mysqli_fetch_array($result3)) {
      $img_path = $rows['image_path'];
      $music_id = $rows['music_id'];
      $music_title = $rows['music_title'];
      $artiste_name = $row['artiste_name'];
      $music_body = substr($rows['music_body'], 0, 200);
      $music_body = nl2br($music_body);
     ?>
       <!-- Transfer each page through the url -->
    <a href="view_music.php?music_id=<?php echo urldecode($music_id) . '&music_title=' . urldecode($music_title); ?>">
		<div class="box col-sm-5">
			<img src="<?php echo $img_path; ?>">
			<u><h5><?php echo $artiste_name . " * " . $music_title; ?></h5></u>
			<p><?php echo $music_body; ?></p>
		</div>
	</a>
    <?php } ?>
	
</div>
<?php require("includes/footer.php"); ?>