<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Delete</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Services Delete PHP Starts -->
    <?php
    error_reporting(1);

    $title = $_POST['title'];
    $description = $_POST['description'];
    $submit = $_POST['submit'];
    $id = $_GET['id'];
    $image = $_GET['image'];

    $data = "SELECT * FROM services WHERE id=$id";
    $raw_data = $connection->query($data);
    $old_data = mysqli_fetch_array($raw_data);

    if (isset($submit)) {
        $data = "DELETE FROM services WHERE id=$id";
        $connection->query($data);
            // Delete old image
            if (file_exists('images/' . $old_image)) {
                unlink('images/' . $old_image);
            }
                echo "<script>alert('Delete successfully!');window.location.href='about.php';</script>";
        }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Service Delete Form</h3>

            <input type="text" name="title"  value="<?= $old_data['title'] ?>" placeholder="Enter your category" class="box">
            <input type="file" name="image" value="<?= $old_data['image'] ?>" class="box">
            <textarea cols="30" rows="4" name="description" placeholder="Enter your description" class="box"><?= $old_data['description'] ?></textarea>
            <input type="submit" name="submit" value="Delete" class="btn">
            <button onclick="window.location.href='about.php'" type="button" class="btn">Back</button>
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>