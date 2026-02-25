<?php include 'config.php'; ?>

<?php
if(!isset($_SESSION['logged_in'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="header"><h1>Student Dashboard</h1></div>

<div class="container">

<h2>Welcome <?php echo $_SESSION['student_name']; ?></h2>

<div class="card">
<a href="upload_assignment.php">Upload Assignment</a>
</div>

<div class="card">
<a href="generate_certificate.php">Generate Certificate</a>
</div>

<div class="card">
<a href="logout.php">Logout</a>
</div>

</div>

</body>
</html>