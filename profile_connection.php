<?php
session_start();
//connection inclid//
include("config/gbms.php");
include("function.php");
$fetch=profile();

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
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <!-- Search Form -->
                            <form>
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label"> first Name</label>
                                    <div class="col-lg-9">
                                        <input class="form-control" type="text" name="first_name" value="<?php echo $fetch['first_name'] ?>">
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label"> last Name</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="text" name="last_name" value="<?php echo $fetch['last_name'] ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">email</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="email" name="email" value="<?php echo $fetch['email'] ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">phone_no</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="phone_no" name="phone_no" value="<?php echo $fetch['phone_no'] ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">address</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="text" name="address" value="<?php echo $fetch['address'] ?>">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">city</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="text" name="city" value="<?php echo $fetch['city'] ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">state</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="text" name="state" value="<?php echo $fetch['state'] ?>">
                                        </div>
                                    </div>

                            </form>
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
                            