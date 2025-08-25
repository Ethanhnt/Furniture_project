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

        <h1 class="title"> <span>our team</span> <a href="./member_create.php">Add Member >></a></h1>

        <div class="box-container">
<?php
            require_once 'connection.php'; // This should set $connection

            $query  = "SELECT * FROM team";
            $result = mysqli_query($connection, $query);

            while ($team = mysqli_fetch_assoc($result)) {
            ?>
            <div class="box">
                <div class="share">
                    <a href="<?php echo $team['facebook_link'];?>" class="ri-facebook-fill"></a>
                    <a href="<?php echo $team['twitter_link'];?>" class="ri-twitter-fill"></a>
                    <a href="<?php echo $team['pinterest_link'];?>" class="ri-pinterest-fill"></a>
                    <a href="<?php echo $team['instagram_link'];?>" class="ri-instagram-fill"></a>
                </div>
                <div class="image">
                    <img src="<?php echo $team['image'];?>" alt="">
                </div>
                <div class="user">
                    <h3><?php echo $team['name'];?></h3>
                    <span><?php echo $team['position'];?></span>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
    </section>

    <!-- team section end -->







    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>