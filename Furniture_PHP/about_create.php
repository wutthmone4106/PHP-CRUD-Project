<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- About Create PHP Starts -->

    <?php
    error_reporting(1);
 
    $title = $_POST['title'];
    $image = $_FILES['image']['name'];
    $description = $_POST['description'];
    $submit = $_POST['submit'];

    if(isset($submit)) {
        $data = "INSERT INTO services(image, title, description) VALUES('$image', '$title', '$description')";
        move_uploaded_file($_FILES['image']['tmp_name'],'images/'. $image);
        $connection->query($data);
             
        echo "<script>alert('Add new service successfully!');window.location.href='about.php';</script>";
    }

    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Service Create Form</h3>

            <input type="text" name="title" placeholder="Enter your category" class="box">
            <input type="file" name="image" class="box">
            <textarea cols="30" rows="4" name="description" placeholder="Enter your description" class="box"></textarea>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>