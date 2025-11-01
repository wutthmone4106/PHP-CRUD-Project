<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Member Create PHP Starts -->

    <?php
    error_reporting(1);
 
    $profile = $_FILES['profile']['name'];
    $name = $_POST['name'];
    $position = $_POST['position'];
    $submit = $_POST['submit'];

    if(isset($submit)) {
        $data = "INSERT INTO teams(profile, name, position) VALUES('$profile', '$name', '$position')";
        move_uploaded_file($_FILES['profile']['tmp_name'],'images/'. $profile);
        $connection->query($data);
             
        echo "<script>alert('Add new member successfully!');window.location.href='team.php';</script>";
    }

    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Member Create Form</h3>

            <input type="text" name="name" placeholder="Enter member" class="box" required>
            <input type="text" name="position" placeholder="Enter position" class="box" required>
            <input type="file" name="profile" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>