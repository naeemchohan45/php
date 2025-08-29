<?php
include ('connect.php');
session_start();

$delete = 'delete from table_01 where id = "'.$_GET['delid'].'"';
$deletequery = mysqli_query($connect, $delete);

  if ($deletequery) {
        // Set session message
        $_SESSION['message'] = "✅ You have deleted the entry successfully.";
        // Redirect to fatch.php
        header('Location: fatch.php');
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($connect);
    }

 

?>


