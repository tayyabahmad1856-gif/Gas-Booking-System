<?php
session_start();
 
// Connection
require("config/gbms.php");
 include("function.php");

 
 
// Assign session value
$run=change(); 
 
if (isset($_POST['submit'])) {
    
    $password = md5($_POST['password']);
    $new_password = md5($_POST['new_password']);
      // Compare password
        if ($run['password'] == $password) {
 
            // Update to new password
            $id=$_SESSION['id'];
            $update = "UPDATE `gbms_signup` SET password = '$new_password' WHERE id = '$id'";
            $query = mysqli_query($connection, $update);
        }
 
    // Find user in DB
   
}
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
            
            <!-- [ breadcrumb ] end -->
            <!-- Page Heading -->
            <div class="card-title text-uppercase text-center py-3">Change password</div>
		    <form method="post">
			  <div class="form-group">
			  <label for="exampleInputUsername" class="sr-only">corrent password</label>
			   <div class="position-relative has-icon-right">
				  <input type="text" id="exampleInputUsername" class="form-control input-shadow" name="password" placeholder="Enter corrent_password">
				  <div class="form-control-position">
					  <i class="icon-user"></i>
				  </div>
			   </div>
			  </div>
			  <div class="form-group">
			  <label for="exampleInputPassword" class="sr-only">New Password</label>
			   <div class="position-relative has-icon-right">
				  <input type="password" id="exampleInputPassword" class="form-control input-shadow" name="new_password" placeholder="Enter new_Password">
				  <div class="form-control-position">
					  <i class="icon-lock"></i>
				  </div>
			   </div>

			  </div>
                
               <button type="submit" class="btn btn-light btn-block" name="submit">submit</button>
</form>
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











