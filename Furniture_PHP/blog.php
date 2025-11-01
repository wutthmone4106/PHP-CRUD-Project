<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <?php include('css.php'); ?>

</head>

<body>

    <?php
    // session_start();

    // if (!isset($_SESSION['username'])) {
    //     header('Location: login.php');
    //     exit();
    // }
    ?>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>


    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our shop</h3>
        <p><a href="index.php">home</a> / <span>blog</span></p>
    </section>

    <!-- heading section end -->

    <!-- blog section start -->

    <section class="blog">
        <h1 class="title"> <span>our blogs</span> <a href="blog_create.php" class="btn title-btn">Add new blog</a> </h1>

        <div class="box-container">

        <!-- Blogs Read PHP and Looping the Design -->
         <?php 

         $data = "SELECT * FROM blogs";
         $raw_data = $connection->query($data);

         $count = 1;
         while(list($id, $image, $title, $description, $time, $creator) = mysqli_fetch_array($raw_data)) {

         ?>

            <div class="box">
                <div class="image">
                    <img src="images/<?= $image ?>" alt="">
                </div>
                <div class="content">
                    <h3><?= $title ?></h3>
                    <p><?= $description ?></p>
                    <a href="blog_update.php?id=<?= $id ?>" class="btn">Edit</a>
                    <a href="blog_delete.php?id=<?= $id ?>&image=<?= $image ?>" class="btn">Delete</a>
                    <div class="icons">
                        <a href="#"> <i class="fas fa-calendar"></i> <?= $time ?></a>
                        <a href="#"> <i class="fas fa-user"></i> <?= $creator ?></a>
                    </div>
                </div>

            </div>

            <?php

            $count++;
            }

            ?>

        </div>
    </section>

    <!-- blog section end -->



    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>