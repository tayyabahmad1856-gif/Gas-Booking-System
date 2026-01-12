<?php
//function insert
function insert($first_name, $last_name, $email, $password, $role){
     include("config/gbms.php");
      $insert_data = "INSERT INTO gbms_signup(`first_name`, `last_name`, `email`, `password`, `role`) value ('$first_name', '$last_name', '$email', '$password', '$role')";
      $run = mysqli_query($connection, $insert_data);
 
                     
        return $run;
}
//function login
function login($email, $role) {
    require("config/gbms.php");
    $email = mysqli_real_escape_string($connection, $email);

    if ($role == 'admin') {
        $select = "SELECT * FROM gbms_admin WHERE `email` = '$email'";
    } elseif ($role == 'customer') {
        $select = "SELECT * FROM gbms_signup WHERE `email` = '$email'";
    } else {
        return null; // invalid role
    }

    $query = mysqli_query($connection, $select);

    if (!$query) {
        // optionally log error
        return null;
    }

    if (mysqli_num_rows($query) == 1) {
        $fetch = mysqli_fetch_array($query);
        return $fetch;
    } else {
        return null;
    }
}


//function insert new connection
function new_connection($first_name, $last_name, $email, $phone_no, $address, $city, $state, $status){
     include("config/gbms.php");
      $insert_data = "INSERT INTO gbms_new_connection(`first_name`, `last_name`, `email`, `phone_no`, `address`, `city`, `state`, `status`) value ('$first_name', '$last_name', '$email', '$phone_no', '$address', '$city', '$state', '$status')";
      $run = mysqli_query($connection, $insert_data);
 
                     
        return $run;
}
//view connection
function view(){
    include("config/gbms.php");
     $select = "select * from `gbms_new_connection`";
     $query = mysqli_query($connection, $select);
     $result = [];
        while($fetch = mysqli_fetch_array($query)){
            $result[] = $fetch;
        }
        return $result;
        
    }

    //function insert book cylinder
function book_cylinder($first_name, $last_name, $email, $phone_no, $address, $connection_number, $booking_number, $status){
     include("config/gbms.php");
      $insert_data = "INSERT INTO gbms_book_cylinder(`first_name`, `last_name`, `email`, `phone_no`, `address`, `connection_number`, `booking_number`, `status`) value ('$first_name', '$last_name', '$email', '$phone_no', '$address', '$connection_number', '$booking_number')";
      $run = mysqli_query($connection, $insert_data);
 
                     
        return $run;
}
// view booking cylinder
function view_book($booking_number){
    include("config/gbms.php");
    //search code
if (isset($_POST['search'])) {
   
    $select = "SELECT * FROM `gbms_book_cylinder` WHERE booking_number like'%" . $booking_number . "%'";
   
} else {
    $select = "SELECT * FROM gbms_book_cylinder";
}
 $query = mysqli_query($connection, $select);
$result = array();
     while($fetch = mysqli_fetch_array($query)){
            $result[] = $fetch;
        }
        return $result;
        
    }
    //fuction change password

      function change(){
       include("config/gbms.php");
       $id=$_SESSION['id'];
        $sql = "SELECT * FROM `gbms_signup` WHERE id = '$id'";
        $sql_run = mysqli_query($connection, $sql);
 
    if (mysqli_num_rows($sql_run) == 1) {
        $run = mysqli_fetch_array($sql_run);
 
    return $run;
    }
    
    }
    //function profile
    function profile(){
        include("config/gbms.php");
        $select ="select * from gbms_new_connection";
        $query = mysqli_query($connection, $select);
        $fetch = mysqli_fetch_array($query);
        return $fetch; 
    }
    //function view reg
    function view_reg(){
    include("config/gbms.php");
     $select = "select * from `gbms_signup`";
     $query = mysqli_query($connection, $select);
     $result = [];
        while($fetch = mysqli_fetch_array($query)){
            $result[] = $fetch;
        }
        return $result;
        
    }

    //function delivery staff
     function delivery($first_name, $phone, $email){
     include("config/gbms.php");
      $insert_data = "INSERT INTO gbms_delivery_staff(`first_name`, `phone`, `email`) value ('$first_name', '$phone', '$email')";
      $run = mysqli_query($connection, $insert_data);
 
                     
        return $run;
}
    //function view reg
    function view_delivery(){
    include("config/gbms.php");
     $select = "select * from `gbms_delivery_staff`";
     $query = mysqli_query($connection, $select);
     $result = [];
        while($fetch = mysqli_fetch_array($query)){
            $result[] = $fetch;
        }
        return $result;
        
    }
      //function update delivery staff
     function update($id){
     include("config/gbms.php");
     $select ="select * from gbms_delivery_staff where id ='$id'";
    $query = mysqli_query($connection, $select); 
     $fetch = mysqli_fetch_array($query);
           
        return $fetch;
}
 //function update cylinder
     function update_cylinder($id){
     include("config/gbms.php");
     $select ="select * from gbms_book_cylinder where id ='$id'";
    $query = mysqli_query($connection, $select); 
     $fetch = mysqli_fetch_array($query);
           
        return $fetch;
     }

     //function home
    
?>