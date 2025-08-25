<?php
    require_once 'connection.php'; // This should set $connection

    if ($_SERVER["REQUEST_METHOD"] == 'POST') {
        $name = $_POST['name'];
        $image = $_POST['image'];
        $query = "INSERT INTO category(name,image) values('$name','image/$image'); ";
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
        <form method="POST" action="category_create.php">
            <h3>Category Create Form</h3>

            <input type="text" name="name" placeholder="Enter your category name" class="box" required>
            <input type="file" name="image" class="box" accept="image/*" required>
            <input type="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include 'footer.php'; ?>
<?php include 'js.php'; ?>

</body>

</html>