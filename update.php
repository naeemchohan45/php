<?php
ob_start();
include('connect.php');
?>
<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <?php 
        $select = 'select * from table_01 where id = "'.$_GET['updid'].'"';
        $query = mysqli_query($connect,$select);
        $queryFetch = mysqli_fetch_array($query);
        
        if(isset($_POST['updateBtn']))
        {
            $username = $_POST['name'];
            $useremail = $_POST['email'];
            $userpassword = $_POST['password'];
            $usernumber = $_POST['number'];
            $userid = $_GET['updid'];
                   
                

            $update = "update table_01 set 
            name = '".$username."' , email = '".$useremail."', password = '".$userpassword."', 
            number = '".$usernumber."'
            where id = '".$userid."'";
            $updateQuery = mysqli_query($connect,$update);
              
            if($updateQuery){
                header('location:fatch.php');
            }

         

        }

        ?>

        <form method="POST">
        <h4 class="mb-4 text-center text-primary">Registration Form</h4>
        
        <input type="text" name="name" placeholder="Enter your name" class="form-control mb-3"
        value="<?php echo $queryFetch['name']; ?>">
        <input type="email" name="email" placeholder="Enter your email" class="form-control mb-3"
        value="<?php echo $queryFetch['email']; ?>">
        <input type="text" name="password" placeholder="Enter your password" class="form-control mb-3"
        value="<?php echo $queryFetch['password']; ?>">
        <input type="number" name="number" placeholder="Enter your number" class="form-control mb-4"
        value="<?php echo $queryFetch['number']; ?>">
        
        <button name="updateBtn" type="submit" class="btn btn-primary w-100">Add</button>
    </form>
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>

<?php
ob_end_flush();
?> 