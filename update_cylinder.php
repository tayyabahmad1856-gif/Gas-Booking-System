<?php
include("config/gbms.php");
include("function.php");
$id = $_GET['id'];
$fetch = update_cylinder($id);



if (isset($_POST['submit'])) {
    // Personal
            $first_name = trim(mysqli_real_escape_string($connection, $_POST['first_name']));
             $last_name = trim(mysqli_real_escape_string($connection, $_POST['last_name']));
            $email = trim(mysqli_real_escape_string($connection, $_POST['email']));
            $phone_no = trim(mysqli_real_escape_string($connection, $_POST['phone_no']));
            $address = trim(mysqli_real_escape_string($connection, $_POST['address']));
            $connection_number = trim(mysqli_real_escape_string($connection, $_POST['connection_number']));
            $booking_number = rand(9999, 99999);



       $UPDATE = "UPDATE gbms_book_cylinder SET 
        first_name='$first_name', last_name='$last_name', email='$email', phone_no='$phone_no', address='$address', connection_number='$connection_number', booking_number='$booking_number' WHERE id = '$id'";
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
       
         <div class="col-span-12 sm:col-span-6">
                    <input type="text" class="form-control" placeholder="First Name" name="first_name" value="<?php echo $fetch['first_name'] ?>">
                  </div>
                  <div class="col-span-12 sm:col-span-6">
                    <input type="text" class="form-control" placeholder="Last Name" name="last_name" value="<?php echo $fetch['last_name'] ?>">
                  </div>
                </div>
                <div class="mb-3">
                  <input type="email" class="form-control" placeholder="Email Address" name="email" value="<?php echo $fetch['email'] ?>">
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="Phone_no" name="phone_no" value="<?php echo $fetch['phone_no'] ?>">
                </div>
                 <div class="mb-3">
                  <input type="text" class="form-control" placeholder="Address" name="address" value="<?php echo $fetch['address'] ?>">
                </div>
                 <div class="mb-3">
                  <input type="text" class="form-control" placeholder="connection_number" name="connection_number" value="<?php echo $fetch['connection_number'] ?>">
                </div>
                 <div class="mb-3">
                  <input type="text" class="form-control" placeholder="booking_number" name="booking_number" value="<?php echo $fetch['booking_number'] ?>">
                </div>
                
        <input type="submit" name="submit" value="Submit">
    </form>
</body>

</html>