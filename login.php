
<?php 
session_start();

include "config/db.php";
if (isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users
where email = '$email' AND
password = '$password'";

$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0){
     $_SESSION['user'] = $email;
    header("Location: dashboard.php");
    exit();
} else {
    echo "<h6 class='error'>Invalid Password or Email</h6>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
   <title>Login Form</title>
<link rel="stylesheet" href="css/login.css"></head>
<body>
    <h1> Login Form</h1>
       <form class="container" action="" method="post">
               <label for="email"><b>Email</b></label>
               <input type="text" placeholder="Enter Your Email" name="email" required>
               <label for="psw"><b>Password</b></label>
               <input type="password" placeholder="Enter Password" name="password" required>
               <button type="submit" name="login">Login</button> 
               <a href="index.php">Sign in </a>          
       </form>
</body>
</html>