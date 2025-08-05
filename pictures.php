<?php 
$page_title = "Gallery | Moving Train Records";
require("includes/header.php");
require('includes/db.inc.php');
require('includes/functions.inc.php');
?>
<div class="main-container col-sm-12">
	<center><h1>GALLERY SECTION</h1></center>
	<?php 
      $sql3 = "SELECT * FROM pictures ORDER BY picture_date DESC LIMIT 100";
      $result3 = mysqli_query($link, $sql3);
       ?>
       <?php while ($rows = mysqli_fetch_array($result3)) {
      $img_path = $rows['image_path'];
      $picture_id = $rows['picture_id'];
      $picture_title = $rows['picture_title'];
    
     ?>
       <!-- Transfer each page through the url -->
		<div class="box col-sm-5">
			<img src="<?php echo $img_path; ?>" style="margin-top: 50px; height: 80%;">
			<h5><?php echo $picture_title; ?></h5>
		</div>
    <?php } ?>
	
</div>
<?php require("includes/footer.php"); ?>