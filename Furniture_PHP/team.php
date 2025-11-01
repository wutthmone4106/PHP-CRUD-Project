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
        <p><a href="index.php">home</a> / <span>team</span></p>
    </section>

    <!-- heading section end -->

    <!-- team section start -->

    <section class="team">

        <h1 class="title"> <span>our team</span> <a href="team_create.php" class="btn title-btn">Add new member</a></h1>

        <div class="box-container">

        <!-- team Read PHP and Looping the Design -->
         <?php

            $data = "SELECT * FROM teams";
            $raw_data = $connection->query($data);
            
            $count = 1;
            while(list($id, $profile, $name, $position) = mysqli_fetch_array($raw_data)) {

         ?>

            <div class="box">
                <div class="share">
                    <a href="team_update.php?id=<?= $id ?>"><i class="fa-solid fa-pen"></i></a>
                    <a href="team_delete.php?id=<?= $id ?>&profile=<?= $profile ?>"><i class="fa-solid fa-trash"></i></a>
                </div>
                <div class="image">
                    <img src="images/<?= $profile ?>" alt="">
                </div>
                <div class="user">
                    <h3><?= $name ?></h3>
                    <span><?= $position ?></span>
                </div>
            </div>

            <?php
            $count++;
            }
            ?>

        </div>
    </section>

    <!-- team section end -->

    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>