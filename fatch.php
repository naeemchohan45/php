<?php
include 'connect.php';
include 'header.php';


session_start();

if (isset($_SESSION['message'])) {
    echo "<div style='color: green; background-color: #d4edda; padding: 10px; border: 1px solid #c3e6cb; margin-bottom: 15px;'>
        {$_SESSION['message']}
    </div>";

    // Remove message after showing it once
    unset($_SESSION['message']);
}
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" integrity="sha384-r4NyP46KrjDleawBgD5tp8Y7UzmLA05oM1iAEQ17CSuDqnUK2+k9luXQOfXJCJ4I" crossorigin="anonymous">

    <title></title>
    <table class='table'>
        <?php
    $select = 'select * from table_01';
    $query = mysqli_query($connect,$select);
    while($r = mysqli_fetch_assoc($query)){

   
    ?>
    <tr>
        <td><?php echo $r['id']?></td>
        <td><?php echo $r['name']?></td>
        <td><?php echo $r['email']?></td>
        <td><?php echo $r['password']?></td>
        <td><?php echo $r['number']?></td>
        <td>
            <a href="delete.php?delid=<?php echo $r['id']; ?>"class="btn btn-danger" >delete</a>
            <a href="update.php?updid=<?php echo $r['id']; ?>"class="btn btn-primary">update</a>
        </td>
    </tr>
    
    <?php }   ?>





    </table>
  </head>
  <body>
    <h1></h1>

    <!-- Optional JavaScript -->
    <!-- Popper.js first, then Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.min.js" integrity="sha384-oesi62hOLfzrys4LxRF63OJCXdXDipiYWBnvTl9Y9/TRlw5xlKIEHpNyvvDShgf/" crossorigin="anonymous"></script>
  </body>
</html>