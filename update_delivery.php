<?php
include("config/gbms.php");
include("function.php");
$id = $_GET['id'];
$fetch = update($id);



if (isset($_POST['submit'])) {
    // Personal
    $first_name = mysqli_real_escape_string($connection, $_POST['first_name']);
    $phone = mysqli_real_escape_string($connection, $_POST['phone']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);




       $UPDATE = "UPDATE gbms_delivery_staff SET 
        first_name='$first_name', phone='$phone', email='$email' WHERE id = '$id'";
       $run = mysqli_query($connection, $UPDATE);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title></title>
</head>

<body>
    <form method="POST">
        <h1>Student Table</h1>
        First Name: <input type="text" name="first_name" value="<?php echo $fetch['first_name'] ?>">
        Phone: <input type="text" name="phone" value="<?php echo $fetch['phone'] ?>"><br>

        Email: <input type="text" name="email" value="<?php echo $fetch['email'] ?>">
        <input type="submit" name="submit" value="Submit">
    </form>
</body>

</html>