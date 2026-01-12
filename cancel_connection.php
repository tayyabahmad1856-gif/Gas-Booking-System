<?php
session_start();
include("config/gbms.php");

 $id = $_GET['id']; 
    $select ="select * FROM `gbms_new_connection` where id ='$id'";
    $query = mysqli_query($connection, $select);

    $fetch = mysqli_fetch_array($query);   
          $UPDATE = "UPDATE gbms_new_connection SET  status ='cancalled'  WHERE id = '$id'";
           $run = mysqli_query($connection, $UPDATE);
            if ($run) {
        echo "<script>alert('cancalled successfully'); window.location.href = 'view_connection.php';</script>";
    } else {
        echo "<script>alert('Error in approval. Please try again.'); window.location.href = 'view_connection.php';</script>";
    


}

    
       
?>