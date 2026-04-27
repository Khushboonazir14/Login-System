<?php
include "config/db.php";

$id = $_GET['id'];

/* UPDATE FIRST */
if (isset($_POST['update'])) {

    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "UPDATE users SET
            full_name='$name',
            email='$email',
            password='$password'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: dashboard.php");
    exit();
}

/* THEN FETCH DATA */
$sql = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="css/edit.css">
</head>

<body>

<form method="POST">

    <input type="text" name="full_name"
    value="<?php echo $row['full_name']; ?>" required>

    <input type="email" name="email"
    value="<?php echo $row['email']; ?>" required>

    <input type="text" name="password"
    value="<?php echo $row['PASSWORD']; ?>" required>
    <a href="dashboard.php">Go Back </a>
    <button type="submit" name="update">UPDATE</button>
</body>
</html>
</form>