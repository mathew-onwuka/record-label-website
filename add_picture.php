<?php 
ob_start();
session_start();
$page_title = "Upload Picture | Moving Train Records";
require("includes/header.php");
require('includes/functions.inc.php');
require('includes/db.inc.php');


if (isset($_SESSION['username']) && isset($_SESSION['password'])) {
	
}else {
  header("Location:update/index.php");
}


if (isset($_POST['submit'])) {
	$error = false;
// Check if text field is not empty, if yes then sanitize the Post Title and assign to a variable
	if (!empty($_POST['picture_title'])) {
		$picture_title = sanitize($_POST['picture_title']);
	} else {
		$error = true;
		$picture_title_err = 1;
	}
		// // Check if music has already been created...
		// if (isset($picture_title)) {
		// 	$sql = "SELECT * FROM pictures WHERE picture_title = '$picture_title'";
		// 	$query = mysqli_query($link, $sql);
		// 	if (mysqli_num_rows($query) > 0 ) {
		// 		$error = true;
		// 		$msg1 = 1;
		// 	}
		// }
// Get image and carry out all neccessary validations
	if ($_FILES['image']['error'] == 0) {
		$img_size = $_FILES['image']['size'];
		$img_name = $_FILES['image']['name'];
		$tmp_path = $_FILES['image']['tmp_name'];
		$img_type = $_FILES['image']['type'];
// Restrict file size upload to less than 1MB
		if ($img_size > 3648576) {
			$error = true;
			$img_size_err = 1;
		}
// Restrict user from uploading any file other than an image
		$extensions = array('jpg', 'jpeg', 'gif', 'png');
		$img_ext = explode('/', $img_type);
		$img_ext = end($img_ext);
		$img_ext = strtolower($img_ext);

		if (in_array($img_ext, $extensions) != true) {
			$error = true;
			$img_type_err = 1;
		}

	}

// If error is false insert post into the database
	if ($error === false) {
		$picture_date = $_POST['picture_date'];
		$img_path = 'img-uploads/' . basename($img_name);
		$sql_stmt = "INSERT INTO pictures (picture_title, image_path, picture_date) VALUES ('$picture_title', '$img_path', '$picture_date')";
		$query = mysqli_query($link, $sql_stmt);
		if ($query) {
			$move_img_to_dir = move_uploaded_file($tmp_path, $img_path);
			if ($move_img_to_dir) {
				echo "<script>alert('New Picture uploaded successfully...Odi Sharp')</script>";
			} else{
				echo "<script>alert('Unsuccessful..Try Again!')</script>";
			}
			

		}
	}
}
?>

<div class="post-body">
	<h1>Upload New Picture (Back To Admin Panel <a href="update/dashboard.php">Click Here</a>).</h1>

		<form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this);">

				<?php if (isset($error) && $error == true) { ?>
					<p style="width: 560px; padding: 10px; font-size: 18px; font-weight: bold; background-color: #43A047; color: #fff; min-height:50px; margin-top: 50px;">

					<?php if (isset($msg1) && $msg1 == 1) {
						echo "A picture with the same title has already been uploaded, choose a new title or new picture...";
						} 
					?>

					</p>
				<?php } ?>

			<input type="text" placeholder="Picture title (Not more than 2MB)" name="picture_title">

			<div class="file-input">
			<label>Upload Related Image :</label>
			<input type="file" name="image">
			</div>

			<input type="hidden" value="<?php echo time(); ?>" name="picture_date"><br><br><br>
			<input type="submit" value="Upload" name="submit">
		</form>
</div>

<?php require 'includes/footer.php'; ?>