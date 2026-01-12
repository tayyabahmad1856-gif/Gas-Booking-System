<?php
session_start();
error_reporting(0);
//connection inclid/
include('function.php');
$data = view_book($_POST['booking_number']);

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
            <h1 class="h3 mb-2 text-gray-800">View Booking Cylinder Table</h1>
            <!-- DataTales Example -->
            <form method="POST">
                <input type="text" name="booking_number" placeholder="Enter booking number">
                <input type="submit" name="search" value="Search">
            </form>
            <table class="table table-bordered" id="dataTable" width="" cellspacing="">

                <tr>
                    <th>first_name</th>
                    <th>last_name</th>
                    <th>email</th>
                    <th>phone_no</th>
                    <th>address</th>
                    <th>connection_number</th>
                    <th>booking_number</th>
                    <th>status</th>
                     <th>Approve</th>
                     <th>cancelled</th>
       
                </tr>

                <?php
                
                
                foreach ($data as $fetch){
                ?>
                    <tr>
                        <td><?php echo $fetch['first_name'] ?></td>
                        <td><?php echo $fetch['last_name'] ?></td>
                        <td><?php echo $fetch['email'] ?></td>
                        <td><?php echo $fetch['phone_no'] ?></td>
                        <td><?php echo $fetch['address'] ?></td>
                        <td><?php echo $fetch['connection_number'] ?></td>
                        <td><?php echo $fetch['booking_number'] ?></td>
                        <td><?php echo $fetch['status']?></td>
                         <td><a href="approve.php?id=<?php echo $fetch['id'] ?>">approve</a></td>
                       <td><a href="cancal.php?id=<?php echo $fetch['id'] ?>">cancelled</a></td>
            
                    </tr>
                <?php
                }
                ?>
            </table>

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