<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- Product Create PHP Starts -->

    <?php
    error_reporting(1);
 
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $image = $_FILES['image']['name'];
    $submit = $_POST['submit'];

    if(isset($submit)) {
        $data = "INSERT INTO products(name, price, quantity, image) VALUES('$name', '$price', '$quantity', '$image')";
        move_uploaded_file($_FILES['image']['tmp_name'],'images/'. $image);
        $connection->query($data);
             
        echo "<script>alert('Add new product successfully!');window.location.href='shop.php';</script>";

    }

    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Product Create Form</h3>

            <input type="text" name="name" placeholder="Enter your product name" class="box" required>
            <input type="number" name="price" placeholder="Enter your price" class="box" required>
            <input type="number" name="quantity" placeholder="Enter your quantity" class="box" required>
            <input type="file" name="image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>