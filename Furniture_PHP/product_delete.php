<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Delete</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Product Delete PHP Starts -->

    <?php
 
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $submit = $_POST['submit'];
    $id = $_GET['id'];
    $image = $_GET['image'];

    $data = "SELECT * FROM products WHERE id=$id";
    $raw_data = $connection->query($data);   
    $old_data = mysqli_fetch_array($raw_data);

    if (isset($submit)) {
        $data = "DELETE FROM products WHERE id=$id";
        $connection->query($data);
            // Delete old image
            if(file_exists('images/' . $old_image)) {
                unlink('images/' . $old_image);
            }
        echo "<script>alert('Delete successfully!');window.location.href='shop.php';</script>";
    }

    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST">
            <h3>Product Delete Form</h3>

            <input type="text" name="name" value="<?= $old_data['name'] ?>" placeholder="Enter your product name" class="box">
            <input type="number" name="price" value="<?= $old_data['price'] ?>" placeholder="Enter your price" class="box">
            <input type="number" name="quantity" value="<?= $old_data['quantity'] ?>" placeholder="Enter your quantity" class="box">
            <input type="file" name="image" value="<?= $old_data['image'] ?>" class="box">
            <input type="submit" name="submit" value="Delete" class="btn">
            <button onclick="window.location.href='shop.php'" type="button" class="btn">Back</button>
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>