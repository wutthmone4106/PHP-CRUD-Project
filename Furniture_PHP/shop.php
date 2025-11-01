<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <?php include('css.php'); ?>

</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>

    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our shop</h3>
        <p><a href="index.php">home</a> / <span>shop</span></p>
    </section>

    <!-- heading section end -->


    <!-- category section start -->

    <section class="category">
        <h1 class="title"> <span>our categories</span> <a href="category_create.php" class="btn title-btn">Add new category</a> </h1>

        <div class="box-container">

        <!-- Categories Read PHP and Looping the Design -->
            <?php
              
              $data = "SELECT * FROM categories";
              $raw_data = $connection->query($data);
            
              $count = 1;
              while(list($id, $category, $image) = mysqli_fetch_array($raw_data)) {
            ?>

            <div class="box">
                <div class="image">
                    <img src="images/<?= $image ?>" alt=""> 
                </div>
                <div class="content">
                    <h3> <?= $category ?></h3>
                </div>
                <div class="icons">
                    <a href="category_update.php?id=<?= $id ?>" class="btn"><i class="fa-solid fa-pen"></i></a>
                    <a href="category_delete.php?id=<?= $id ?>&image=<?= $image ?>" class="btn"><i class="fa-solid fa-trash"></i></a>
                </div>
            </div>

            <?php
            $count++;  
            }
            ?>
        </div>
    </section>

    <!-- category section end -->


    <!-- products section start -->

    <section class="products">
        <h1 class="title"> <span>our products</span> <button onclick="window.location.href='product_create.php'" class="btn title-btn">Add new product</button></h1>

        <div class="box-container">

        <!-- Products Read PHP and Looping the Design -->
            <?php
              
              $data = "SELECT * FROM products";
              $raw_data = $connection->query($data);
            
              $count = 1;
              while(list($id, $name, $price, $quantity, $image) = mysqli_fetch_array($raw_data)) {
   
            ?>

            <div class="box">
                <div class="icons">
                    <a href="product_update.php?id=<?= $id ?>"><i class="fa-solid fa-pen"></i></a>
                    <a href="product_delete.php?id=<?= $id ?>&image=<?= $image ?>"><i class="fa-solid fa-trash"></i></a>
                </div>
                <div class="image">
                    <img src="images/<?= $image ?>" alt="Error">
                </div>
                <div class="content">
                    <h3 class="price">Price : $<?= $price ?></h3>
                    <h3> <?= $name ?> </h3>
                    <div class="price">
                        Quantity : <?= $quantity ?>
                    </div>
                </div>
            </div>

            <?php
            $count++;  
            }
            ?>

        </div>
    </section>

    <!-- products section end -->

    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>