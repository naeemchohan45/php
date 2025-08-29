<?php
include 'connect.php';
include 'header.php';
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

    <body class= "container">
       


   <div class="container vh-100 d-flex justify-content-center align-items-center">
     <?php
             if(isset($_POST['addBtn'])){
                $name = $_POST['name'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                $number = $_POST['number'];
                if($name == "" || $email == "" ||$password == "" ||$number == ""   )
                {
                    echo'<div class="alert alert-danger" role="alert">
                          please fill all the fields
                                  </div>';
                }
                else{
                    $insertQuery = 'insert into table_01(name,email,password,number) values 
                    ("'.$name.'","'.$email.'","'.$password.'","'.$number.'" )';
                    $query = mysqli_query($connect,$insertQuery);
                    if($query){
                        echo '<div class="alert alert-success" role="alert">
                                 Data inserted successfully
                                </div>';
                    }
                }
             }

        ?>
    <form method="POST" class="p-4 bg-light rounded shadow w-100" style="max-width: 500px;">
        <h4 class="mb-4 text-center text-primary">Registration Form</h4>
        
        <input type="text" name="name" placeholder="Enter your name" class="form-control mb-3">
        <input type="email" name="email" placeholder="Enter your email" class="form-control mb-3">
        <input type="password" name="password" placeholder="Enter your password" class="form-control mb-3">
        <input type="number" name="number" placeholder="Enter your number" class="form-control mb-4">
        
        <button name="addBtn" class="btn btn-primary w-100">Add</button>
    </form>
</div>

    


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
