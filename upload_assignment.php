<?php include 'config.php'; ?>

<?php
if(isset($_POST['upload'])){
$target = "uploads/" . basename($_FILES['file']['name']);
move_uploaded_file($_FILES['file']['tmp_name'], $target);
echo "Assignment Uploaded Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Assignment</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<form method="post" enctype="multipart/form-data">
<input type="file" name="file" required>
<button name="upload">Upload</button>
</form>
</div>

</body>
</html>