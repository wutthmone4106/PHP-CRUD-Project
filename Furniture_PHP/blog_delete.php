<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs Delete</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Blog Delete PHP Starts -->

    <?php
    error_reporting(1);
 
    $title = $_POST['title'];
    $description = $_POST['description'];
    $time = $_POST['time'];
    $creator = $_POST['creator'];
    $submit = $_POST['submit'];
    $id = $_GET['id'];
    $image = $_GET['image'];

    $data = "SELECT * FROM blogs WHERE id=$id";
    $raw_data = $connection->query($data);
    $old_data = mysqli_fetch_array($raw_data);

    if (isset($submit)) {
        $data = "DELETE FROM blogs WHERE id=$id";
        $connection->query($data);
        // Delete old image
        if (file_exists('images/' . $old_image)) {
            unlink('images/' . $old_image);
            }
               echo "<script>alert('Delete successfully!');window.location.href='blog.php';</script>";
    }

    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Blogs Delete Form</h3>

            <input type="text" name="title" value="<?= $old_data['title'] ?>" placeholder="Enter blog title" class="box">
            <input type="text" name="creator" value="<?= $old_data['creator'] ?>" placeholder="Enter blog creator" class="box">
            <input type="datetime-local" name="time" value="<?= $old_data['time'] ?>" class="box">
            <textarea cols="30" rows="4" name="description" placeholder="Enter blog description" class="box"><?= $old_data['description'] ?></textarea>
            <input type="file" name="image" value="<?= $old_data['image'] ?>" class="box">
            <input type="submit" name="submit" value="Delete" class="btn">
            <button onclick="window.location.href='blog.php'" type="button" class="btn">Back</button>
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>