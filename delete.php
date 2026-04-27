<?php

include "config/db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM users WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "User deleted successfully";
    } else {
        echo "Delete failed";
    }
}
?>