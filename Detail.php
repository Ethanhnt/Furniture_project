<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <?php

use Dom\Mysql;

 include('css.php'); ?>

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

    <a   href = "./shop.php" 
    style="display:flex;justify-content:center;align-items:center;cursor:pointer;border:2px solid lightgray;box-shadow:1px 1px 20px lightgray;width:70px;height:70px;border-radius: 50%; background-color: #ffff;font-size:30px;position:absolute;left:50px; top: 150px;">
        <
</a>



    <!-- about section start -->
    <?php
         require_once 'connection.php'; // This should set $connection
        if(isset($_GET["id"])){
            $id = $_GET["id"];
            $query = "SELECT * FROM product WHERE id = $id;";
            $result = mysqli_query($connection,$query);
            while ($product = mysqli_fetch_assoc($result)) {
       
    ?>
    <section class="about">

        <div class="image">
            <img src="<?php echo $product['image']?>" alt="">
        </div>

        <div class="content">
            <span>welcome to our shop</span>
            <h3><?php echo $product['name']?></h3>
            <p><?php echo $product['description']?></p>
        </div>

    </section>

    <!-- about section end -->

                <?php
            }
        }
                ?>
  





    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>