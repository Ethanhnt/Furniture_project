<?php
    require_once 'connection.php'; // This should set $connection

    if ($_SERVER["REQUEST_METHOD"] == 'GET') {
        $id = $_GET['id'];

        $query = "SELECT * FROM product WHERE id = $id;";
        $result = mysqli_query($connection, $query);
        $product = mysqli_fetch_assoc($result);
    }

     if ($_SERVER["REQUEST_METHOD"] == 'POST') {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $image      = $_POST['image'];
        $price    = $_POST['price'];
        $quantity = $_POST['quantity'];

        $description        = $_POST['description'];
        $escape_description = mysqli_real_escape_string($connection, $description);

        $query = "UPDATE product SET name = '$name', image = 'image/$image', price = '$price', quantity = '$quantity', description = '$escape_description' WHERE id = $id; ";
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
        <form method="POST" action="update_form.php">
            <h3>Product Create Form</h3>
            <input style="display: none;" type="number" name="id" value="<?php echo $product['id']; ?>" >
            <input type="text" name="name" placeholder="Enter your product name" value="<?php echo $product['name']; ?>" class="box" required>
            <input type="number" placeholder="Enter your price" value="<?php echo $product['price']; ?>" name="price" class="box" required>
            <input type="number" name="quantity" placeholder="Enter your quantity" value="<?php echo $product['quantity']; ?>" class="box" required>
            <p>Current Image: <?php echo $product['image']; ?></p>
            <input type="file" value="<?php echo $product['image']; ?>" name="image" class="box" accept="image/*" required>
            <textarea name="description"placeholder="Enter description for product" class="box"><?php echo $product['description']; ?></textarea>
            <input type="submit" value="Update Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include 'footer.php'; ?>
<?php include 'js.php'; ?>

</body>

</html>