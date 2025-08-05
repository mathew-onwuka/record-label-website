<?php 
ob_start();
session_start();
$page_title = "Add Music | Moving Train Records";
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
	if (!empty($_POST['music_title'])) {
		$music_title = sanitize($_POST['music_title']);
	} else {
		$error = true;
		$music_title_err = 1;
	}
		// Check if music has already been created...
		if (isset($music_title)) {
			$sql = "SELECT * FROM music WHERE music_title = '$music_title'";
			$query = mysqli_query($link, $sql);
			if (mysqli_num_rows($query) > 0 ) {
				$error = true;
				$msg1 = 1;
			}
		}
// Check if text field is not empty, if yes then Sanitize Post Body and assign to a variable
	if (!empty($_POST['music_body'])) {
		$music_body = trim(sanitize($_POST['music_body']));
	} else {
		$error = true;
		$music_body_err = 1;
	}

// Check if text field is not empty, if yes then Sanitize Post artiste_name and assign to a variable
	if (!empty($_POST['artiste_name'])) {
		$artiste_name = trim(sanitize($_POST['artiste_name']));
	} else {
		$error = true;
		$artiste_name_err = 1;
	}
// Check if text field is not empty, if yes then Sanitize Post Body and assign to a variable
if (!empty($_POST['music_url'])) {
		$music_url = trim(sanitize($_POST['music_url']));
	} else {
		$error = true;
		$music_url_err = 1;
	}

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
		$music_date = $_POST['music_date'];
		$img_path = 'img-uploads/' . basename($img_name);
		$sql_stmt = "INSERT INTO music (music_title, music_body, music_date, image_path, music_url, artiste_name) VALUES ('$music_title', '$music_body', '$music_date', '$img_path', '$music_url', '$artiste_name')";
		$query = mysqli_query($link, $sql_stmt);
		if ($query) {
			$move_img_to_dir = move_uploaded_file($tmp_path, $img_path);
			if ($move_img_to_dir) {
				echo "<script>alert('New music published successfully...Enjoy.')</script>";
			} else{
				echo "<script>alert('Unsuccessful..Try Again!')</script>";
			}
			

		}
	}
}
?>

<div class="post-body">
	<h1>Add New music (Back To Admin Panel <a href="update/dashboard.php">Click Here</a>).</h1>

		<form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this);">

				<?php if (isset($error) && $error == true) { ?>
					<p style="width: 560px; padding: 10px; font-size: 18px; font-weight: bold; background-color: #43A047; color: #fff; min-height:50px;">

					<?php if (isset($msg1) && $msg1 == 1) {
						echo "This song has already been uploaded, enter a new song...";
						} 
					?>

					</p>
				<?php } ?>

			<input type="text" placeholder="Enter song title(plus featured artiste names)" name="music_title"><br><br><br>

			<input type="text" placeholder="Artiste (song owner)" name="artiste_name" class="second-input">
			
			<div class="file-input">
			<label >Upload Related Image :</label>
			<input type="file" name="image">
			</div>
			<textarea placeholder="Enter write up (arrange in paragraphs)..." name="music_body"></textarea>

			<input type="text" placeholder="Provide download link here..." name="music_url" class="link">

			<input type="hidden" value="<?php echo time(); ?>" name="music_date"><br><br><br>
			<input type="submit" value="Upload Music" name="submit">
		</form>
</div>

<?php require 'includes/footer.php'; ?>