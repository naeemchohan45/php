<?php
include 'connect.php';
?>
<!doctype html>
<html lang="en">
<head>
    <title>Student Registration</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    
    <!-- Bootstrap CSS v5.3 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        crossorigin="anonymous"
    />
</head>
<body>

<?php
if (isset($_POST['addBtn'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $city = $_POST['city'];

    $userprofile = $_FILES['profile_image']['name'];
    $tmpname = $_FILES['profile_image']['tmp_name'];
    $location = "image/";
    $saveimage = $location . $userprofile;

    if (move_uploaded_file($tmpname, $saveimage)) {
        $insert = "INSERT INTO studentprofile(Name, Gender, City, File) VALUES
                   ('$name', '$gender', '$city', '$saveimage')";
        mysqli_query($connect, $insert);
    }
}
?>

<div class="container my-5">
    <div class="row">
        <!-- Form Section -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 text-center">Registration Form</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Gender</label>
                            <div class="form-check form-check-inline">
                                <input type="radio" name="gender" value="Male" class="form-check-input" required>
                                <label class="form-check-label">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" name="gender" value="Female" class="form-check-input" required>
                                <label class="form-check-label">Female</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="city" class="form-label">City</label>
                            <select name="city" id="city" class="form-select" required>
                                <option disabled selected>Select City</option>
                                <option value="Karachi">Karachi</option>
                                <option value="Lahore">Lahore</option>
                                <option value="Islamabad">Islamabad</option>
                                <option value="Quetta">Quetta</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="profile_image" class="form-label">Upload Profile Image</label>
                            <input type="file" name="profile_image" id="profile_image" class="form-control" required>
                        </div>

                        <button type="submit" name="addBtn" class="btn btn-primary w-100">Insert</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0 text-center">Registered Students</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>City</th>
                                <th>Profile Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $select = "SELECT * FROM studentprofile";
                            $query = mysqli_query($connect, $select);
                            while ($r = mysqli_fetch_assoc($query)) {
                                ?>
                                <tr>
                                    <td><?= $r['id']; ?></td>
                                    <td><?= $r['Name']; ?></td>
                                    <td><?= $r['Gender']; ?></td>
                                    <td><?= $r['City']; ?></td>
                                    <td>
                                        <img src="<?= $r['File']; ?>" width="60" height="60" class="rounded" style="object-fit: cover;">
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-warning me-1">Update</a>
                                        <a href="#" class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    crossorigin="anonymous"
></script>
</body>
</html>
