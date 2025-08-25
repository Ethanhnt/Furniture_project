<?php
session_start();

if (isset($_SESSION['error'])) {
    echo "<div style='width:100%;display:flex;justify-content:center;'><p style='font-size:15px;color: red; font-weight: bold;position:absolute;z-index:20000;width:fit;max-height:50px;padding:10px 20px;background:#ffff;'>" . $_SESSION['error'] . "</p></div>";
    unset($_SESSION['error']); // Clear after showing
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="icon" href="image/favicon.ico">
    <?php include('css.php'); ?>
</head>

<body>
 
    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>

    <?php include('navbar.php'); ?>

    <!-- home section starts  -->

    <section class="home">
        <div class="slides-container">

            <div class="slide active">
                <div class="content">
                    <span>new arrivals</span>
                    <h3>flexible chair</h3>
                    <p>A flexible chair is designed to adapt to the natural movements and posture of the human body, offering both comfort and ergonomic support. Unlike traditional rigid seating, flexible chairs are made with materials and structures that respond to the user’s position, allowing freedom of movement while maintaining stability.</p>
                    <a href="./shop.php" class="btn">shop now</a>
                </div>
                <div class="image">
                    <img src="image/home-img-1.png" alt="">
                </div>
            </div>

            <div class="slide">
                <div class="content">
                    <span>new arrivals</span>
                    <h3>Comfort Chair</h3>
                    <p>A sofa is more than just a piece of furniture — it's the heart of any living space. Designed for relaxation, conversation, and comfort, sofas come in a wide range of styles, sizes, and materials to match any interior.</p>
                    <a href="./shop.php" class="btn">shop now</a>
                </div>
                <div class="image">
                    <img src="image/home-img-2.png" alt="">
                </div>
            </div>

        </div>

        <div id="slide-next" onclick="next()" class="ri-arrow-right-line"></div>
        <div id="slide-prev" onclick="prev()" class="ri-arrow-left-line"></div>
    </section>

    <!-- home section ends -->


    <!-- banner section starts  -->

    <section class="banner-container">

        <div class="banner">
            <img src="image/banner-1.jpg" alt="">
            <div class="content">
                <span>limited offer</span>
                <h3>upto 50% off</h3>
                <a href="./shop.php" class="btn">shop now</a>
            </div>
        </div>

        <div class="banner">
            <img src="image/banner-2.jpg" alt="">
            <div class="content">
                <span>limited offer</span>
                <h3>upto 50% off</h3>
                <a href="./shop.php" class="btn">shop now</a>
            </div>
        </div>

        <div class="banner">
            <img src="image/banner-3.jpg" alt="">
            <div class="content">
                <span>limited offer</span>
                <h3>upto 50% off</h3>
                <a href="./shop.php" class="btn">shop now</a>
            </div>
        </div>

    </section>

    <!-- banner section ends -->

    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>