<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Update</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Categories Update PHP Starts -->

    <?php
    error_reporting(1);

    $category = $_POST['category'];
    $submit = $_POST['submit'];
    $id = $_GET['id'];

    $data = "SELECT * FROM categories WHERE id=$id";
    $raw_data = $connection->query($data);
    $old_data = mysqli_fetch_array($raw_data);

    $old_image = $old_data['image'];
    $new_image = $_FILES['image']['name'];

    if (isset($submit)) {
        // New Image Upload
        if (!empty($new_image)) {
            $image = $new_image;
            move_uploaded_file($_FILES['image']['tmp_name'], 'images/' . $image);
            
            // Delete old image
            if (file_exists('images/' . $old_image)) {
                unlink('images/' . $old_image);
            }
        // Keep old image
        }else {
        $image = $old_image;
    }

        $data = "UPDATE categories SET category='$category', image='$image' WHERE id=$id";
        $connection->query($data);
    
        echo "<script>alert('Edit successfully!');window.location.href='shop.php';</script>";
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Category Edit Form</h3>

            <input type="text" name="category" value="<?= $old_data['category'] ?>" placeholder="Enter your category" class="box">
            <input type="file" name="image" value="<?= $old_data['image'] ?>" class="box">
            <input type="submit" name="submit" value="Edit" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>