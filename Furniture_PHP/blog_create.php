<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Blog Create PHP Starts -->

    <?php
    error_reporting(1);
 
    $image = $_FILES['image']['name'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $time = $_POST['time'];
    $creator = $_POST['creator'];
    $submit = $_POST['submit'];

    if(isset($submit)) {
        $data = "INSERT INTO blogs(image, title, description, time, creator) VALUES('$image', '$title', '$description', '$time', '$creator')";
        move_uploaded_file($_FILES['image']['tmp_name'],'images/'. $image);
        $connection->query($data);
             
        echo "<script>alert('Add new blog successfully!');window.location.href='blog.php';</script>";
    }

    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Blogs Create Form</h3>

            <input type="text" name="title" placeholder="Enter blog title" class="box" required>
            <input type="text" name="creator" placeholder="Enter blog creator" class="box" required>
            <input type="datetime-local" name="time" class="box">
            <textarea cols="30" rows="4" name="description" placeholder="Enter blog description" class="box"></textarea>
            <input type="file" name="image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>