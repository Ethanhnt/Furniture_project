<?php
    error_reporting(1);
    session_start(); // Start session to check if user is logged in
?>

<!-- header section starts  -->

<header class="header">
    <a href="index.php" class="logo"><img style="height:60px;" src="./image/logo.png" alt=""> </a>

    <!-- <form action="#" class="search-form">
        <input type="search" placeholder="search here..." id="search-box">
        <label for="search-box" class="ri-search-line"></label>
    </form> -->

    <div class="icons">
        <div id="search-btn" class="ri-search-line"></div>
        <div id="cart-btn" class="ri-shopping-cart-line"></div>

        <?php if (isset($_SESSION['username'])): ?>
            <a href="logout.php" id="logout-btn" class="ri-logout-box-line"></a>
        <?php else: ?>
            <a href="login.php" id="login-btn" class="ri-user-line"></a>
        <?php endif; ?>

        <div id="menu-btn" class="ri-menu-line"></div>
    </div>
</header>

<!-- header section ends  -->

<!-- shopping cart start  -->

<div class="shopping-cart" style="box-shadow:2px 2px 10px lightgray;z-index:2000;border:2px solid lightgray;">
     <?php
         require_once 'connection.php'; // This should set $connection
         $total = 0;
         $query  = "SELECT * FROM cart";
         $result = mysqli_query($connection, $query);

         while ($cart = mysqli_fetch_assoc($result)) {
            $total += $cart["price"]*$cart['quantity'];
         ?> 
    <div class="box">
        <a class="ri-close-line close-icon" href="delete_cart.php?product_id=<?php echo $cart['product_id']; ?>" onclick="return confirm('Remove this item?')"></a>
        <img src="<?php echo $cart['image'];?>" alt="">
        <div class="content">
            <h3><?php echo $cart['name'];?></h3>
            <span class="quantity"><?php echo $cart['quantity'];?></span>
            <span class="multiply">x</span>
            <span class="price">$<?php echo $cart['price'];?></span>
        </div>
    </div>
    <?php
        }
    ?>

    <h3 class="total"> total : <span>$<?php echo $total;?></span> </h3>
    <a href="./checkout.php" class="btn">checkout cart</a>

</div>