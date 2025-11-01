<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Categories Create PHP Starts -->

    <?php
    error_reporting(1);
 
    $category = $_POST['category'];
    $image = $_FILES['image']['name'];
    $submit = $_POST['submit'];

    if(isset($submit)) {
        $data = "INSERT INTO categories(category, image) VALUES('$category', '$image')";
        move_uploaded_file($_FILES['image']['tmp_name'],'images/'. $image);
        $connection->query($data);
             
        echo "<script>alert('Add new category successfully!');window.location.href='shop.php';</script>";
    }

    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Category Create Form</h3>

            <input type="text" name="category" placeholder="Enter your category" class="box" required>
            <input type="file" name="image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>