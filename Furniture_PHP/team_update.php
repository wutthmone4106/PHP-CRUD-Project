<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Update</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Member Update PHP Starts -->

    <?php
    error_reporting(1);

    $name = $_POST['name'];
    $position = $_POST['position'];
    $submit = $_POST['submit'];
    $id = $_GET['id'];

    $data = "SELECT * FROM teams WHERE id=$id";
    $raw_data = $connection->query($data);
    $old_data = mysqli_fetch_array($raw_data);

    $old_profile = $old_data['profile'];
    $new_profile = $_FILES['profile']['name'];

    if (isset($submit)) {
        // New Image Upload
        if (!empty($new_profile)) {
            $profile = $new_profile;
            move_uploaded_file($_FILES['profile']['tmp_name'], 'images/' . $profile);
            
            // Delete old image
            if (file_exists('images/' . $old_profile)) {
                unlink('images/' . $old_profile);
            }
        // Keep old image
        }else {
        $profile = $old_profile;
    }

        $data = "UPDATE teams SET profile='$profile', name='$name', position='$position' WHERE id=$id";
        $connection->query($data);
    
        echo "<script>alert('Edit successfully!');window.location.href='team.php';</script>";
    }

    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Member Update Form</h3>

            <input type="text" name="name" value="<?= $old_data['name'] ?>" placeholder="Enter member" class="box">
            <input type="text" name="position" value="<?= $old_data['position'] ?>" placeholder="Enter position" class="box">
            <input type="file" name="profile" value="<?= $old_data['profile'] ?>" class="box">
            <input type="submit" name="submit" value="Edit" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>