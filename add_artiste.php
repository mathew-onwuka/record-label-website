<?php 
ob_start();
session_start();
$page_title = "Add Artiste | Moving Train Records";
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
	if (!empty($_POST['artiste_name'])) {
		$artiste_name = sanitize($_POST['artiste_name']);
	} else {
		$error = true;
		$artiste_name_err = 1;
	}
	// Check if artiste has already been created...
		if (isset($artiste_name)) {
			$sql = "SELECT * FROM artiste WHERE artiste_name = '$artiste_name'";
			$query = mysqli_query($link, $sql);
			if (mysqli_num_rows($query) > 0 ) {
				$error = true;
				$msg1 = 1;
			}
		}
// Check if text field is not empty, if yes then Sanitize Post Body and assign to a variable
	if (!empty($_POST['artiste_profile'])) {
		$artiste_profile = trim(sanitize($_POST['artiste_profile']));
	} else {
		$error = true;
		$artiste_profile_err = 1;
	}
// Check if text field is not empty, if yes then Sanitize Post Body and assign to a variable
	if (!empty($_POST['artiste_profession'])) {
		$artiste_profession = trim(sanitize($_POST['artiste_profession']));
	} else {
		$error = true;
		$artiste_profession_err = 1;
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
		$img_path = 'img-uploads/' . basename($img_name);
		$sql_stmt = "INSERT INTO artiste (artiste_name, artiste_profile, artiste_profession, image_path) VALUES ('$artiste_name', '$artiste_profile', '$artiste_profession', '$img_path')";
		$query = mysqli_query($link, $sql_stmt);
		if ($query) {
			$move_img_to_dir = move_uploaded_file($tmp_path, $img_path);
			if ($move_img_to_dir) {
				echo "<script>alert('New Artiste inserted successfully')</script>";
			} else{
				echo "<script>alert('Unsuccessful..Try Again!')</script>";
			}
			

		}
	}
}
?>

<div class="post-body">
	<h1>Create New Artiste Profile (Back To Admin Panel <a href="update/dashboard.php">Click Here</a>).</h1>

		<form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this);">

			<?php if (isset($error) && $error == true) { ?>
				<p style="width: 560px; padding: 10px; font-size: 18px; font-weight: bold; background-color: #43A047; color: #fff; min-height:50px;">

					<?php if (isset($msg1) && $msg1 == 1) {
						echo "This artiste already exists...";
						} 
					?>

				</p>
			<?php } ?>

			<input type="text" placeholder="Enter Name of Artiste..." name="artiste_name">

			<div class="file-input">
			<label>Upload Artiste Image :</label>
			<input type="file" name="image">
			</div>

			<textarea placeholder="Write artiste full biography here in properly arranged paragraphs..." name="artiste_profile"></textarea>
			<input type="text" placeholder="Profession eg; Songwriter,Artiste,Producer,Dj etc" name="artiste_profession" class="link"><br><br>

			<input type="submit" value="Create" name="submit" style="margin-top: 10px;">
		</form>

	
</div>

<?php require 'includes/footer.php'; ?>