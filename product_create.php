<?php
    require_once 'connection.php'; // This should set $connection

    if ($_SERVER["REQUEST_METHOD"] == 'POST') {
        $name = $_POST['name'];

        $image      = $_POST['image'];

        $price    = $_POST['price'];
        $quantity = $_POST['quantity'];

        $description        = $_POST['description'];
        $escape_description = mysqli_real_escape_string($connection, $description);

        $query = "INSERT INTO product(name,image,price,quantity,description) values('$name','image/$image',$price,$quantity,'$escape_description'); ";
        mysqli_query($connection, $query);
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Create</title>

    <?php include 'css.php'; ?>
</head>
 
<body>

    <?php include 'header.php'; ?>
<?php include 'navbar.php'; ?> 

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" action="product_create.php">
            <h3>Product Create Form</h3>

            <input type="text" name="name" placeholder="Enter your product name" class="box" required>
            <input type="number" placeholder="Enter your price" name="price" class="box" required>
            <input type="number" name="quantity" placeholder="Enter your quantity" class="box" required>
            <input type="file" name="image" class="box" accept="image/*" required>
            <textarea name="description" placeholder="Enter description for product" class="box"></textarea>
            <input type="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include 'footer.php'; ?>
<?php include 'js.php'; ?>

</body>

</html>