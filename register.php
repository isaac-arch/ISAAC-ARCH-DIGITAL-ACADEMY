<?php include 'config.php'; ?>

<?php
if(isset($_POST['register'])){
$_SESSION['student_name'] = $_POST['name'];
$_SESSION['student_email'] = $_POST['email'];
$_SESSION['student_password'] = $_POST['password'];
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="header"><h1>Student Registration</h1></div>

<div class="container">
<form method="post">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>
</div>

</body>
</html>