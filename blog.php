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
        <h1 class="title"> <span>our blogs</span> <a href="./blog_create.php">Create Blog >></a> </h1>

        <div class="box-container">
<?php
            require_once 'connection.php'; // This should set $connection

            $query  = "SELECT * FROM blog";
            $result = mysqli_query($connection, $query);

            while ($blog = mysqli_fetch_assoc($result)) {
            ?>
            <div class="box">
                <div class="image">
                    <img src="<?php echo $blog['image']; ?>" alt="">
                </div>
                <div class="content">
                    <h3><?php echo $blog['title']; ?></h3>
                    <p><?php echo $blog['description']; ?></p>
                    <div class="icons">
                        <a href="#"> <i class="fas fa-calendar"></i><?php echo $blog['create_date']; ?></a>
                        <a href="#"> <i class="fas fa-user"></i><?php echo $blog['creator']; ?></a>
                    </div>
                </div>
            </div>
                <?php
            }
            ?>
            
        </div>
    </section>

    <!-- blog section end -->



    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>