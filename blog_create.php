<?php
    require_once 'connection.php'; // This should set $connection

    if ($_SERVER["REQUEST_METHOD"] == 'POST') {
        $title = $_POST['title'];
        $creator = $_POST['creator'];
        $image = $_POST['image'];
        $description = $_POST['description'];
        $escape_description = mysqli_real_escape_string($connection, $description);
        $query = "INSERT INTO blog(image,title,description,creator) values('image/$image','$title','$escape_description','$creator'); ";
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
        <form method="POST" action="blog_create.php">
            <h3>Blog Create Form</h3>

            <input type="text" name="title" placeholder="Enter your Blog Title" class="box" required>
            <input type="text" name="creator" placeholder="Enter Creator" class="box" required>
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