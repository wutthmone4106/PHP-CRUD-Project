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
        <p><a href="index.php">home</a> / <span>about</span></p>
    </section>

    <!-- heading section end -->



    <!-- about section start -->

    <section class="about">

        <div class="image">
            <img src="image/about-img.jpg" alt="">
        </div>

        <div class="content">
            <span>welcome to our shop</span>
            <h3>we make your home more astonishing</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid fugit labore facere non autem soluta tempora natus, sequi obcaecati esse officia aspernatur impedit dignissimos ut porro praesentium similique numquam magnam.</p>
            <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Numquam sequi illo cum expedita, eius laboriosam? Blanditiis quisquam, iure nisi, ex amet odit obcaecati eaque voluptatibus porro repudiandae sit libero debitis!</p>
            <a href="#" class="btn">read more</a>
        </div>

    </section>

    <!-- about section end -->


    <!-- services section start -->

    <section class="services">

        <h1 class="title"> <span>our Services</span> <a href="about_create.php" class="btn title-btn">Add new service</a> </h1>

        <div class="box-container">

        <?php
          
          $data = "SELECT * FROM services";
          $raw_data = $connection->query($data);

          $count = 1;
          while(list($id, $image, $title, $description) = mysqli_fetch_array($raw_data)) {

        ?>

            <div class="box">
                <img src="image/<?= $image ?>" alt="">
                <h3><?= $title ?></h3>
                <p><?= $description ?></p>
                <a href="about_update.php?id=<?= $id ?>" class="btn">Edit</a>
                <a href="about_delete.php?id=<?= $id ?>&image=<?= $image ?>" class="btn">Delete</a>
            </div>

        <?php
        $count++;
        }
        ?>

        </div>

    </section>

    <!-- services section end -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>