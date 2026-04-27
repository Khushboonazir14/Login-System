<?php 
session_start();

include "config/db.php";

if (!isset($_SESSION['user'])){
     header("Location: login.php");
     exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM users
        WHERE full_name LIKE '%$search%'
        OR email LIKE '%$search%'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
   <title>Dashboard</title>
   <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

<h2>Welcome</h2>

<form method="GET"> 
     <input type="text" name="search" placeholder="search name or email">
     <button type="submit">Search</button>
</form>

<table border="1">
     <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
     </tr>

<?php 
while($row = mysqli_fetch_assoc($result)){
?>
     <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['full_name']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td>
               <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
               
          </td>
          <td>
<button onclick="deleteUser(<?php echo $row['id']; ?>)">

Delete
</button></td>
     </tr>
<?php 
} 
?>

</table>

<br>
<a href="logout.php">Logout</a>
<script>
     function deleteUser(id){
          if(confirm(" Are you sure you want to delete this user?")){
               let xhr = new XMLHttpRequest();
               xhr.open("Get", "delete.php?id=" + id, true);

               xhr.onload = function(){
                    alert(this.responseText);
                    location.reload();
               };
               xhr.send();
          }
     }
     </script>
</body>
</html>