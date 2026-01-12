
<?php
 
 $role = $_SESSION['role'];

?>
<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header flex items-center py-4 px-6 h-header-height">
      <a href="dashboard/index.html" class="b-brand flex items-center gap-3">
        <!-- ========   Change your logo from here   ============ -->
        <img src="assets/images/logo-white.svg" class="img-fluid logo logo-lg" alt="logo" />
        <img src="assets/images/favicon.svg" class="img-fluid logo logo-sm" alt="logo" />
      </a>
    </div>
    <div class="navbar-content h-[calc(100vh_-_74px)] py-2.5">
      <ul class="pc-navbar">
        <li class="pc-item pc-caption">
          <label>Navigation</label>
        </li>
        <li class="pc-item">
        <li class="pc-item">
          <a href="home.php" class="pc-link">
            <span class="pc-micon">
              <i data-feather="home"></i>
            </span>
            <span class="pc-mtext">Dashboard</span>
          </a>
        </li>
  <?php
if($role=='admin'){
?>       
        <li class="pc-item pc-caption">
          <label>Pages</label>
          <i data-feather="monitor"></i>
        </li>
        <li class="pc-item pc-hasmenu">
          <a href="index.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="lock"></i></span>
            <span class="pc-mtext">Login</span>
          </a>
        </li>
        <li class="pc-item pc-hasmenu">
          <a href="register.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="user-plus"></i></span>
            <span class="pc-mtext">Register</span>
          </a>
        </li>
         <li class="pc-item pc-hasmenu">
          <a href="view_reg.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="user-plus"></i></span>
            <span class="pc-mtext">view_reg</span>
          </a>
        </li>
        
         <li class="pc-item pc-hasmenu">
          <a href="delivery_staff.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="user-plus"></i></span>
            <span class="pc-mtext">Delivery Staff</span>
          </a>
        </li>
        <li class="pc-item pc-hasmenu">
          <a href="view_delivery.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="user-plus"></i></span>
            <span class="pc-mtext"> View Delivery Staff</span>
          </a>
        </li>
          <li class="pc-item pc-hasmenu">
          <a href="view_connection.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="user-plus"></i></span>
            <span class="pc-mtext">View new Connection</span>
          </a>
        </li>
         <li class="pc-item pc-hasmenu">
          <a href="view_cylinder.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="user-plus"></i></span>
            <span class="pc-mtext">View book Cylinder</span>
          </a>
        </li>
        <li class="pc-item pc-hasmenu">
          <a href="change_password.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="lock"></i></span>
            <span class="pc-mtext">Change Password</span>
          </a>
        </li>
         <li class="pc-item pc-hasmenu">
          <a href="logout.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="lock"></i></span>
            <span class="pc-mtext">logout</span>
          </a>
        </li>
      </ul>
      <?php
}
?>
<?php
if($role=='customer'){
?>  
 <li class="pc-item pc-hasmenu">
          <a href="new_connection.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="user-plus"></i></span>
            <span class="pc-mtext">New Connection</span>
          </a>
        </li>
       
         <li class="pc-item pc-hasmenu">
          <a href="profile_connection.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="user-plus"></i></span>
            <span class="pc-mtext">profile Connection</span>
          </a>
        </li>
         <li class="pc-item pc-hasmenu">
          <a href="book_cylinder.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="user-plus"></i></span>
            <span class="pc-mtext">Book Cylinder</span>
          </a>
        </li>
        
         <li class="pc-item pc-hasmenu">
          <a href="change_password.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="lock"></i></span>
            <span class="pc-mtext">Change Password</span>
          </a>
        </li>
         <li class="pc-item pc-hasmenu">
          <a href="logout.php" class="pc-link" target="_blank">
            <span class="pc-micon"> <i data-feather="lock"></i></span>
            <span class="pc-mtext">logout</span>
          </a>
        </li>
        
<?php
}
?>
    </div>
  </div>
</nav>
