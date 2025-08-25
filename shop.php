<?php
    session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Delete_id'])) {
        require_once 'connection.php';

        $id    = $_POST["Delete_id"];
        $query = "DELETE FROM product WHERE id = $id";
        // Use a prepared statement for safety
        $result = mysqli_query($connection, $query);

        if ($result) {
            echo "<script>alert('Deleted successfully'); window.location.href='shop.php';</script>";
        } else {
            echo "<script>alert('Deletion failed');</script>";
        }

        $stmt->close();
        $connection->close();
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <?php include 'css.php'; ?>

</head>

<body>


    <?php include 'header.php'; ?>

    <?php include 'navbar.php'; ?>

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
        <?php
            require_once 'connection.php'; // This should set $connection

            $query  = "SELECT * FROM category";
            $result = mysqli_query($connection, $query);

            while ($category = mysqli_fetch_assoc($result)) {
            ?>
            <a href="#" class="box">
                <img src="<?php echo $category["image"]; ?>" alt="">
                <h3><?php echo $category["name"]; ?></h3>
            </a>
<?php
    }
?>


        </div>
    </section>

    <!-- category section end -->


    <!-- products section start -->

    <section class="products">
        <h1 class="title"> <span>our products</span> <button onclick="window.location.href='product_create.php'" class="btn title-btn">Add new product</button></h1>

        <div class="box-container">

            <?php
                require_once 'connection.php'; // This should set $connection

                $query  = "SELECT * FROM product";
                $result = mysqli_query($connection, $query);

                while ($product = mysqli_fetch_assoc($result)) {
                ?>
                <div class="box">
                <div class="controlContainer" style="width:100%;position:absolute;z-index:500;color: #F0E8E4;height:50px;display:flex;justify-content:flex-end;align-items:center;padding:0 20px;gap:10px;">
                    <a href="./update_form.php?id=<?php echo $product['id']; ?>"><svg fill="gray" class="edit" xmlns="http://www.w3.org/2000/svg" width="25" viewBox="0 0 512 512"><path d="M441 58.9L453.1 71c9.4 9.4 9.4 24.6 0 33.9L424 134.1 377.9 88 407 58.9c9.4-9.4 24.6-9.4 33.9 0zM209.8 256.2L344 121.9 390.1 168 255.8 302.2c-2.9 2.9-6.5 5-10.4 6.1l-58.5 16.7 16.7-58.5c1.1-3.9 3.2-7.5 6.1-10.4zM373.1 25L175.8 222.2c-8.7 8.7-15 19.4-18.3 31.1l-28.6 100c-2.4 8.4-.1 17.4 6.1 23.6s15.2 8.5 23.6 6.1l100-28.6c11.8-3.4 22.5-9.7 31.1-18.3L487 138.9c28.1-28.1 28.1-73.7 0-101.8L474.9 25C446.8-3.1 401.2-3.1 373.1 25zM88 64C39.4 64 0 103.4 0 152L0 424c0 48.6 39.4 88 88 88l272 0c48.6 0 88-39.4 88-88l0-112c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 112c0 22.1-17.9 40-40 40L88 464c-22.1 0-40-17.9-40-40l0-272c0-22.1 17.9-40 40-40l112 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L88 64z"/></svg></a>
                    <form action="shop.php" method="POST">
                    <input type="hidden" name="Delete_id" value="<?php echo $product['id']; ?>">
                    <button  style="background-color: transparent;cursor:pointer;" type="submit"><svg fill="gray" class="delete" xmlns="http://www.w3.org/2000/svg" width="20" viewBox="0 0 448 512"><path d="M136.7 5.9L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-8.7-26.1C306.9-7.2 294.7-16 280.9-16L167.1-16c-13.8 0-26 8.8-30.4 21.9zM416 144L32 144 53.1 467.1C54.7 492.4 75.7 512 101 512L347 512c25.3 0 46.3-19.6 47.9-44.9L416 144z"/></svg></button>
                    </form>
                    <a href="./Detail.php?id=<?php echo $product['id'] ?>"><svg fill="gray" class="detail" xmlns="http://www.w3.org/2000/svg" width="25" viewBox="0 0 512 512"><path d="M256 512a256 256 0 1 0 0-512 256 256 0 1 0 0 512zM224 160a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm-8 64l48 0c13.3 0 24 10.7 24 24l0 88 8 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-80 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l24 0 0-64-24 0c-13.3 0-24-10.7-24-24s10.7-24 24-24z"/></svg></a>
                </div>
                <div class="icons">
                    <form  action="add_to_cart.php" method="post">
                        <input type="hidden" name="quantity" value="1" id="">
                        <input type="hidden" name="name" value="<?php echo $product['name'] ?>" id="">
                        <input type="hidden" name="image" value="<?php echo $product['image'] ?>" id="">
                        <input type="hidden" name="price" value="<?php echo $product['price'] ?>" id="">
                        <input type="hidden" name="id" value="<?php echo $product['id'] ?>" id="">

                    <button style="     text-align: center;
                                        height: 5rem;
                                        line-height: 5rem;
                                        width: 5rem;
                                        background: #e1cec7;
                                        color: #5e473e;
                                        border-radius: 50%;
                                        font-size: 2rem;
                                        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);"
                                         type="submit" class="ri-shopping-cart-line"

                            onmouseover="   this.style.background= '#5e473e';
                                            this.style.color= '#e1cec7';"
                            onmouseout="    this.style.backgroundColor= '#e1cec7';
                                            this.style.color= '#5e473e';"

                    ></button>
                    </form>
                    <a href="#" class="ri-heart-line"></a>
                    <a href="#" class="ri-eye-line"></a>

                </div>
                <div class="image">
                    <img src="<?php echo $product['image'] ?>" alt="">
                </div>
                <div class="content">
                    <div class="price">$<?php echo $product['price'] ?></div>
                    <h3><?php echo $product['name'] ?></h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span> (50) </span>
                    </div>
                </div>
            </div>
                <?php
                    }
                ?>
        </div>
    </section>

    <!-- products section end -->

    <?php include 'footer.php'; ?>

    <?php include 'js.php'; ?>

</body>

</html>