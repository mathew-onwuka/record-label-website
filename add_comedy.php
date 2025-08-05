<?php 
ob_start();
session_start();
$page_title = "Add Comedy | Moving Train Records";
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
	if (!empty($_POST['comedy_title'])) {
		$comedy_title = sanitize($_POST['comedy_title']);
	} else {
		$error = true;
		$comedy_title_err = 1;
	}

// Check if text field is not empty, if yes then Sanitize Post Body and assign to a variable
	if (!empty($_POST['comedy_body'])) {
		$comedy_body = trim(sanitize($_POST['comedy_body']));
	} else {
		$error = true;
		$comedy_body_err = 1;
	}
// Check if text field is not empty, if yes then Sanitize Post Body and assign to a variable
if (!empty($_POST['comedy_url'])) {
		$comedy_url = trim(sanitize($_POST['comedy_url']));
	} else {
		$error = true;
		$comedy_url_err = 1;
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
		$comedy_date = $_POST['comedy_date'];
		$img_path = 'img-uploads/' . basename($img_name);
		$sql_stmt = "INSERT INTO comedy (comedy_title, comedy_body, comedy_url, image_path, comedy_date) VALUES ('$comedy_title', '$comedy_body', '$comedy_url', '$img_path', '$comedy_date')";
		$query = mysqli_query($link, $sql_stmt);
		if ($query) {
			$move_img_to_dir = move_uploaded_file($tmp_path, $img_path);
			if ($move_img_to_dir) {
				echo "<script>alert('Comedy published successfully...For your mind you funny abi.')</script>";
			} else{
				echo "<script>alert('Unsuccessful..Try Again!')</script>";
			}
			

		}
	}
}
?>

<div class="post-body">
	<h1>Add New Comedy (Back To Admin Panel <a href="update/dashboard.php">Click Here</a>).</h1>

		<form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this);">

			<input type="text" placeholder="Enter title of comedy..." name="comedy_title">

			<div class="file-input">
			<label>Upload Related Image :</label>
			<input type="file" name="image">
			</div>

			<textarea placeholder="Enter write up (arrange in paragraphs)..." name="comedy_body"></textarea>

			<input type="hidden" value="<?php echo time(); ?>" name="comedy_date">

			<input type="text" placeholder="Provide download link here..." name="comedy_url" class="link"><br><br><br>
			<input type="submit" value="Publish" name="submit">
		</form>
</div>

<?php require 'includes/footer.php'; ?>