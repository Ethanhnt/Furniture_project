<?php
    require_once 'connection.php'; // This should set $connection

    if ($_SERVER["REQUEST_METHOD"] == 'POST') {
        $name     = $_POST['name'];
        $image    = $_POST['image'];
        $position = $_POST['position'];
        $facebook = $_POST['facebook_link'];
        $twitter = $_POST['twitter_link'];
        $pinterest = $_POST['pinterest_link'];
        $instagram = $_POST['instagram_link'];

        $query = "INSERT INTO team(image,name,position,facebook_link,twitter_link,pinterest_link,instagram_link) values('image/$image','$name','$position','$facebook','$twitter','$pinterest','$instagram'); ";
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
        <form method="POST" action="member_create.php">
            <h3>Team Member Create Form</h3>

            <input type="text" name="name" placeholder="Enter your member name" class="box" required>
            <input type="file" name="image" class="box" accept="image/*" required>
            <input type="text" name="position" placeholder="Enter member's position" class="box" required>
            <input type="text" name="facebook_link" placeholder="Enter member's facebook link" class="box" required>
            <input type="text" name="twitter_link" placeholder="Enter member's twitter link" class="box" required>
            <input type="text" name="pinterest_link" placeholder="Enter member's pinterest link" class="box" required>
            <input type="text" name="instagram_link" placeholder="Enter member's instagram link" class="box" required>

            <input type="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include 'footer.php'; ?>
<?php include 'js.php'; ?>

</body>

</html>