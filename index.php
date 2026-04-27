<?php
include "config/db.php";
if (isset($_POST['submit'])){
    $full_name =$_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql ="INSERT INTO users (full_name, email, password)
    VALUES ('$full_name', '$email', '$password')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
    echo "<h6 class='success'>  User Registered Successfully </h6>" ;
} else {
    echo "<h6 class='error'>Registration failed</h6>";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
    <div class="container">
              <h2>Register Account</h2>
<form  action="" method="POST">
  
  <label for="name">Full Name:</label>
  <input type="text" id="name" name="full_name" required> <br>

  <label for="email">Email Address:</label>
  <input type="email" id="email" name="email" required> <br>

  <label for="password">Password:</label>
  <input type="password" id="password" name="password" minlength="8" required> <br>

  
  <button type="submit" name="submit">Register Now</button>
  <a href="login.php">Login if already Registered</a>
</form>
</div>
</body>
</html> 
<?php 

?>