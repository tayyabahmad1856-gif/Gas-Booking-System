<?php
session_start();


//connection
include("config/gbms.php");
$role = $_SESSION['role'];
$email = $_SESSION['email'];
 
      if($role=='admin'){
        $select = "SELECT * FROM gbms_admin WHERE role ='$role' AND `email`='$email'";
      }
      elseif ($role=='customer'){
         $select = "SELECT * FROM gbms_signup WHERE role ='$role' AND `email`='$email'";
      }
     
	$query = mysqli_query($connection, $select);

        //select query to count number of rows
    $total_new_connection = mysqli_query($connection, "SELECT * FROM gbms_new_connection");
     $total_approved_connection = mysqli_query($connection, "SELECT * FROM gbms_new_connection where status='approved'");
     $total_cancelled_connection = mysqli_query($connection, "SELECT * FROM gbms_new_connection where status='cancelled'");
     $total_new_booking = mysqli_query($connection, "SELECT * FROM gbms_book_cylinder");
     $total_approved_booking = mysqli_query($connection, "SELECT * FROM gbms_book_cylinder where status='approved'");
     $total_cancelled_booking = mysqli_query($connection, "SELECT * FROM gbms_book_cylinder where status='cancelled'");
     $total_delivery_staff = mysqli_query($connection, "SELECT * FROM gbms_delivery_staff");
    $total_signup = mysqli_query($connection, "SELECT * FROM gbms_signup");

    
 
$role = $_SESSION['role'];




?>

<!doctype html>
<html lang="en" data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-direction="ltr" dir="ltr" data-pc-theme="light">
  <!-- [Head] start -->

  <head>
    <?php
         include('include/link.php');
         ?>
  </head>
  <!-- [Head] end -->
  <!-- [Body] Start -->

  <body>
    <!-- [ Pre-loader ] start -->
<div class="loader-bg fixed inset-0 bg-white dark:bg-themedark-cardbg z-[1034]">
  <div class="loader-track h-[5px] w-full inline-block absolute overflow-hidden top-0">
    <div class="loader-fill w-[300px] h-[5px] bg-primary-500 absolute top-0 left-0 animate-[hitZak_0.6s_ease-in-out_infinite_alternate]"></div>
  </div>
</div>
<!-- [ Pre-loader ] End -->
 <!-- [ Sidebar Menu ] start -->
  <?php
  include('include/sidebar.php');
  ?>
<!-- [ Sidebar Menu ] end -->
 <!-- [ Header Topbar ] start -->
  <?php
  include('include/header.php');
  ?>
<!-- [ Header ] end -->



    <!-- [ Main Content ] start -->
    <div class="pc-container">
      <div class="pc-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
          <div class="page-block">
            <div class="page-header-title">
              <h5 class="mb-0 font-medium">Default</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="dashboard/index.html">Home</a></li>
              <li class="breadcrumb-item"><a href="javascript: void(0)">Dashboard</a></li>
              <li class="breadcrumb-item" aria-current="page">Default</li>
            </ul>
          </div>
        </div>
        <!-- [ breadcrumb ] end -->

        <!-- [ Main Content ] start -->
        <div class="grid grid-cols-12 gap-x-6">
          <div class="col-span-12 xl:col-span-4 md:col-span-6">
            <div class="card">
              <div class="card-header !pb-0 !border-b-0">
                <h5>total new connection</h5>
                 <h6 class="mb-0"><?php echo mysqli_num_rows($total_new_connection )?></h6>
              </div>
              <div class="card-body">
                
              </div>
            </div>
          </div>
          <div class="col-span-12 xl:col-span-4 md:col-span-6">
            <div class="card">
              <div class="card-header !pb-0 !border-b-0">
                <h5>total approved connection</h5>
                 <h6 class="mb-0"><?php echo mysqli_num_rows($total_approved_connection)?></h6>
              </div>
              <div class="card-body">
                
              </div>
            </div>
          </div>
          <div class="col-span-12 xl:col-span-4">
            <div class="card">
              <div class="card-header !pb-0 !border-b-0">
                <h5>total rejected connection</h5>
                 <h6 class="mb-0"><?php echo mysqli_num_rows($total_cancelled_connection)?></h6>
              </div>
              <div class="card-body">
               
              </div>
            </div>
          </div>
          <div class="col-span-12 xl:col-span-4">
            <div class="card">
              <div class="card-header !pb-0 !border-b-0">
                <h5>total new booking</h5>
                 <h6 class="mb-0"><?php echo mysqli_num_rows($total_new_booking)?></h6>
              </div>
              <div class="card-body">
               
              </div>
            </div>
          </div>
          <div class="col-span-12 xl:col-span-4">
            <div class="card">
              <div class="card-header !pb-0 !border-b-0">
                <h5>total confirmed booking</h5>
                 <h6 class="mb-0"><?php echo mysqli_num_rows($total_approved_booking)?></h6>
              </div>
              <div class="card-body">
               
              </div>
            </div>
          </div>
          <div class="col-span-12 xl:col-span-4">
            <div class="card">
              <div class="card-header !pb-0 !border-b-0">
                <h5>total canceled booking</h5>
                 <h6 class="mb-0"><?php echo mysqli_num_rows($total_cancelled_booking)?></h6>
              </div>
              <div class="card-body">
               
              </div>
            </div>
          </div>
          <div class="col-span-12 xl:col-span-4">
            <div class="card">
              <div class="card-header !pb-0 !border-b-0">
                <h5>total staff</h5>
                 <h6 class="mb-0"><?php echo mysqli_num_rows($total_delivery_staff)?></h6>
              </div>
              <div class="card-body">
               
              </div>
            </div>
          </div>
           <div class="col-span-12 xl:col-span-4">
            <div class="card">
              <div class="card-header !pb-0 !border-b-0">
                <h5>total registered users</h5>
                 <h6 class="mb-0"><?php echo mysqli_num_rows($total_signup)?></h6>
              </div>
              <div class="card-body">
               
              </div>
            </div>
          </div>
          
         
                
         
        <!-- [ Main Content ] end -->
      </div>
    </div>
    <!-- [ Main Content ] end -->
   
 
    <!-- Required Js -->
    <script src="assets/js/plugins/simplebar.min.js"></script>
    <script src="assets/js/plugins/popper.min.js"></script>
    <script src="assets/js/icon/custom-icon.js"></script>
    <script src="assets/js/plugins/feather.min.js"></script>
    <script src="assets/js/component.js"></script>
    <script src="assets/js/theme.js"></script>
    <script src="assets/js/script.js"></script>

    <div class="floting-button fixed bottom-[50px] right-[30px] z-[1030]">
    </div>

    
    <script>
      layout_change('false');
    </script>
     
    
    <script>
      layout_theme_sidebar_change('dark');
    </script>
    
     
    <script>
      change_box_container('false');
    </script>
     
    <script>
      layout_caption_change('true');
    </script>
     
    <script>
      layout_rtl_change('false');
    </script>
     
    <script>
      preset_change('preset-1');
    </script>
     
    <script>
      main_layout_change('vertical');
    </script>
    

  </body>
  <!-- [Body] end -->
</html>
