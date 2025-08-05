<?php 
$page_title = "News and Events | Moving Train Records";
require("includes/header.php");
require('includes/db.inc.php');
require('includes/functions.inc.php');
?>
<div class="main-container col-sm-12">
	<center><h1>NEWS, EVENTS AND GISTS</h1></center>
	<?php 
      $sql3 = "SELECT * FROM events ORDER BY event_date DESC LIMIT 10";
      $result3 = mysqli_query($link, $sql3);
       ?>

       <?php while ($rows = mysqli_fetch_array($result3)) {
      $img_path = $rows['image_path'];
      $event_id = $rows['event_id'];
      $event_title = $rows['event_title'];
      $event_body = substr($rows['event_body'], 0, 200);
      $event_body = nl2br($event_body);
     ?>
       <!-- Transfer each page through the url -->
    <a href="view_events.php?event_id=<?php echo urldecode($event_id) . '&event_title=' . urldecode($event_title); ?>">
		<div class="box col-sm-5">
			<img src="<?php echo $img_path; ?>">
			<u><h5><?php echo $event_title; ?></h5></u>
			<p><?php echo $event_body; ?></p>
		</div>
	</a>
    <?php } ?>
	
</div>
<?php require("includes/footer.php"); ?>