<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Delete</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Member Delete PHP Starts -->

    <?php
    error_reporting(1);

    $name = $_POST['name'];
    $position = $_POST['position'];
    $submit = $_POST['submit'];
    $id = $_GET['id'];
    $profile = $_GET['profile'];

    $data = "SELECT * FROM teams WHERE id=$id";
    $raw_data = $connection->query($data);
    $old_data = mysqli_fetch_array($raw_data);

    if (isset($submit)) {
        $data = "DELETE FROM teams WHERE id=$id";
        $connection->query($data);

        // Delete old image
        if (file_exists('images/' . $old_profile)) {
            unlink('images/' . $old_profile);
        }
    
        echo "<script>alert('Delete successfully!');window.location.href='team.php';</script>";
    }

    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST">
            <h3>Member Delete Form</h3>

            <input type="text" name="name" value="<?= $old_data['name'] ?>" placeholder="Enter member" class="box">
            <input type="text" name="position" value="<?= $old_data['position'] ?>" placeholder="Enter position" class="box">
            <input type="file" name="profile" value="<?= $old_data['profile'] ?>" class="box">
            <input type="submit" name="submit" value="Delete" class="btn">
            <button onclick="window.location.href='team.php'" type="button" class="btn">Back</button>
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>