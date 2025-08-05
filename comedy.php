<?php 
$page_title = "Comedy Section | Moving Train Records";
require("includes/header.php");
require('includes/db.inc.php');
require('includes/functions.inc.php');
?>
<div class="main-container col-sm-12">
	<center><h1>COMEDY SECTION</h1></center>
	<?php 
      $sql3 = "SELECT * FROM comedy ORDER BY comedy_date DESC LIMIT 10";
      $result3 = mysqli_query($link, $sql3);
       ?>

       <?php while ($rows = mysqli_fetch_array($result3)) {
      $img_path = $rows['image_path'];
      $comedy_id = $rows['comedy_id'];
      $comedy_title = $rows['comedy_title'];
      $comedy_body = substr($rows['comedy_body'], 0, 200);
      $comedy_body = nl2br($comedy_body);
     ?>
       <!-- Transfer each page through the url -->
    <a href="view_comedy.php?comedy_id=<?php echo urldecode($comedy_id) . '&comedy_title=' . urldecode($comedy_title); ?>">
		<div class="box col-sm-5">
			<img src="<?php echo $img_path; ?>">
			<u><h5><?php echo $comedy_title; ?></h5></u>
			<p><?php echo $comedy_body; ?></p>
		</div>
	</a>
    <?php } ?>
	
</div>
<?php require("includes/footer.php"); ?>