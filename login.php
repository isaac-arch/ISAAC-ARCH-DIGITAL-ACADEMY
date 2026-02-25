<?php include 'config.php'; ?>

<?php
if(isset($_POST['login'])){
if($_POST['email'] == $_SESSION['student_email'] && $_POST['password'] == $_SESSION['student_password']){
$_SESSION['logged_in'] = true;
header("Location: dashboard.php");
}else{
echo "Invalid Login";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="header"><h1>Student Login</h1></div>

<div class="container">
<form method="post">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
</div>

</body>
</html>