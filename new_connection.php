<?php
session_start();
       include("config/gbms.php");
       

        if (isset($_POST['submit'])) {
             $first_name = trim(mysqli_real_escape_string($connection, $_POST['first_name']));
             $last_name = trim(mysqli_real_escape_string($connection, $_POST['last_name']));
            $email = trim(mysqli_real_escape_string($connection, $_POST['email']));
            $phone_no = trim(mysqli_real_escape_string($connection, $_POST['phone_no']));
            $address = trim(mysqli_real_escape_string($connection, $_POST['address']));
            $city = trim(mysqli_real_escape_string($connection, $_POST['city']));
            $state = trim(mysqli_real_escape_string($connection, $_POST['state']));
             $status = 'Pending';
        
        
            
                  include("function.php");

                new_connection($first_name, $last_name, $email, $phone_no, $address, $city, $state, $status);

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    include('include/link.php');
    ?>
</head>
<body>
      <?php
    include('include/sidebar.php');
    ?>
      <?php
    include('include/header.php');
    ?>
     <!-- [ Pre-loader ] start -->
    <div class="loader-bg fixed inset-0 bg-white dark:bg-themedark-cardbg z-[1034]">
      <div class="loader-track h-[5px] w-full inline-block absolute overflow-hidden top-0">
        <div class="loader-fill w-[300px] h-[5px] bg-primary-500 absolute top-0 left-0 animate-[hitZak_0.6s_ease-in-out_infinite_alternate]"></div>
      </div>
    </div>
    <!-- [ Pre-loader ] End -->

    <div class="auth-main relative">
      <div class="auth-wrapper v1 flex items-center w-full h-full min-h-screen">
        <div class="auth-form flex items-center justify-center grow flex-col min-h-screen relative p-6 ">
          <div class="w-full max-w-[350px] relative">
            <div class="auth-bg ">
              <span class="absolute top-[-100px] right-[-100px] w-[300px] h-[300px] block rounded-full bg-theme-bg-1 animate-[floating_7s_infinite]"></span>
              <span class="absolute top-[150px] right-[-150px] w-5 h-5 block rounded-full bg-primary-500 animate-[floating_9s_infinite]"></span>
              <span class="absolute left-[-150px] bottom-[150px] w-5 h-5 block rounded-full bg-theme-bg-1 animate-[floating_7s_infinite]"></span>
              <span class="absolute left-[-100px] bottom-[-100px] w-[300px] h-[300px] block rounded-full bg-theme-bg-2 animate-[floating_9s_infinite]"></span>
            </div>
            
            <div class="card sm:my-12  w-full shadow-none">
              <div class="card-body !p-10">
                <form method ='post'>
                <h4 class="text-center font-medium mb-4">New Connection</h4>
                <div class="grid grid-cols-12 gap-3 mb-3">
                  <div class="col-span-12 sm:col-span-6">
                    <input type="text" class="form-control" placeholder="First Name" name="first_name">
                  </div>
                  <div class="col-span-12 sm:col-span-6">
                    <input type="text" class="form-control" placeholder="Last Name" name="last_name">
                  </div>
                </div>
                <div class="mb-3">
                  <input type="email" class="form-control" placeholder="Email Address" name="email">
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="Phone_no" name="phone_no">
                </div>
                 <div class="mb-3">
                  <input type="text" class="form-control" placeholder="Address" name="address">
                </div>
                 <div class="mb-3">
                  <input type="text" class="form-control" placeholder="City" name="city">
                </div>
                 <div class="mb-3">
                  <input type="text" class="form-control" placeholder="State" name="state">
                </div>
                
                
                <div class="flex mt-1 justify-between items-center flex-wrap">
                  <div class="form-check">
                    <input class="form-check-input input-primary" type="checkbox" id="customCheckc1" checked="" />
                    <label class="form-check-label text-muted" for="customCheckc1">I agree to all the Terms &amp; Condition</label>
                  </div>
                </div>
                <div class="mt-4 text-center">
                  <button type="submit" class="btn btn-primary mx-auto shadow-2xl" name="submit">Submit</button>
                </div>
                <div class="flex justify-between items-end flex-wrap mt-4">
                  <h6 class="font-medium mb-0">Already have an Account?</h6>
                  <a href="index.php" class="text-primary-500">Login</a>
                </div>
  </form>
              </div>
            </div>
       
          </div>
        </div>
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
</html>