<?php
$current_page = basename($_SERVER['PHP_SELF']);
$id = isset($id) ? trim($id) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');

function adminNavUrl($path, $id) {
   return $id !== '' ? $path.'?id='.urlencode($id) : $path;
}
?>

<aside class="sidebar admin-shared-menu" id="sidebar">
   <ul class="sidebar-menu">
      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('adminhome-modern.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminhome-modern.php' || $current_page === 'adminhome.php') ? 'active' : ''; ?>">
                <i class="fa fa-line-chart sidebar-icon"></i>
            <span>Dashboard</span>
         </a>
      </li>

      <li class="sidebar-section-title">MANAGEMENT</li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('adminregistration.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminregistration.php') ? 'active' : ''; ?>">
                <i class="fa fa-user-plus sidebar-icon"></i>
            <span>Create Account</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('adminstudents.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminstudents.php') ? 'active' : ''; ?>">
                <i class="fa fa-graduation-cap sidebar-icon"></i>
            <span>Students</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('admin-edit-students.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-edit-students.php') ? 'active' : ''; ?>">
                <i class="fa fa-pencil-square-o sidebar-icon"></i>
            <span>Edit Student Details</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('adminsupervisors.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminsupervisors.php') ? 'active' : ''; ?>">
                <i class="fa fa-university sidebar-icon"></i>
            <span>University Supervisors</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('adminfieldsupervisors.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminfieldsupervisors.php') ? 'active' : ''; ?>">
                <i class="fa fa-briefcase sidebar-icon"></i>
            <span>Field Supervisors</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('assignsupervisors.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'assignsupervisors.php') ? 'active' : ''; ?>">
                <i class="fa fa-random sidebar-icon"></i>
            <span>Student Allocation</span>
         </a>
      </li>

      <li class="sidebar-section-title">ACTIVITIES</li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('admin-evaluations.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-evaluations.php') ? 'active' : ''; ?>">
                <i class="fa fa-star sidebar-icon"></i>
            <span>Evaluations</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('marks.php', $id); ?>" class="sidebar-link <?php echo (strcasecmp($current_page, 'Marks.php') === 0 || strcasecmp($current_page, 'marks.php') === 0) ? 'active' : ''; ?>">
                <i class="fa fa-check-circle sidebar-icon"></i>
            <span>Marks</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('resultsadminview.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'resultsadminview.php') ? 'active' : ''; ?>">
                <i class="fa fa-line-chart sidebar-icon"></i>
            <span>Internship Marks</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('admin-placements-dashboard.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-placements-dashboard.php') ? 'active' : ''; ?>">
                <i class="fa fa-map-marker sidebar-icon"></i>
            <span>Placements Dashboard</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('admin-chat-audit.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-chat-audit.php') ? 'active' : ''; ?>">
                <i class="fa fa-comments sidebar-icon"></i>
            <span>Chat Audit</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('admin-supervisor-budget-report.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-supervisor-budget-report.php') ? 'active' : ''; ?>">
                <i class="fa fa-money sidebar-icon"></i>
            <span>Supervisor Budget Report</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('admin-bulk-email.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-bulk-email.php') ? 'active' : ''; ?>">
                <i class="fa fa-envelope sidebar-icon"></i>
            <span>Bulk Email</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('adminstudents.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminstudents.php') ? 'active' : ''; ?>">
                <i class="fa fa-file-pdf-o sidebar-icon"></i>
            <span>Placement Letters & Reports</span>
         </a>
      </li>

      <li class="sidebar-section-title">SETTINGS</li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('profile.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'profile.php') ? 'active' : ''; ?>">
                <i class="fa fa-user sidebar-icon"></i>
            <span>Profile</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('admin-google-auth.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-google-auth.php') ? 'active' : ''; ?>">
                <i class="fa fa-google sidebar-icon"></i>
            <span>Google Login</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="<?php echo adminNavUrl('admin-user-management.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-user-management.php') ? 'active' : ''; ?>">
                <i class="fa fa-users sidebar-icon"></i>
            <span>User Management</span>
         </a>
      </li>

      <li class="sidebar-item">
         <a href="logout.php" class="sidebar-link">
                <i class="fa fa-sign-out sidebar-icon"></i>
            <span>Logout</span>
         </a>
      </li>
   </ul>
</aside>

<style>
.admin-shared-menu {
   position: fixed;
   left: 0;
   top: 70px;
   width: 260px;
   height: calc(100vh - 70px);
   overflow-y: auto;
   z-index: 999;
   background: #ffffff;
   border-right: 1px solid #e1e5eb;
}

.admin-shared-menu .sidebar-menu {
   list-style: none;
   margin: 0;
   padding: 20px 0;
}

.admin-shared-menu .sidebar-link {
   display: flex;
   align-items: center;
   gap: 12px;
   padding: 12px 20px;
   color: #6b7e99;
   text-decoration: none;
   font-size: 14px;
   font-weight: 500;
   border-left: 3px solid transparent;
}

.admin-shared-menu .sidebar-link:hover {
   background: #f5f6f8;
   color: #1a2332;
}

.admin-shared-menu .sidebar-link.active {
   background: linear-gradient(90deg, rgba(196, 30, 58, 0.1) 0%, transparent 100%);
   color: #c41e3a;
   border-left-color: #c41e3a;
}

.admin-shared-menu .sidebar-icon {
   width: 20px;
   font-size: 16px;
   text-align: center;
}

.admin-shared-menu .sidebar-section-title {
   padding: 16px 20px 8px;
   font-size: 12px;
   font-weight: 700;
   text-transform: uppercase;
   color: #6b7e99;
   letter-spacing: 0.5px;
}

.page-container {
   background: #f5f6f8;
}

.page-sidebar {
   position: fixed !important;
   left: 0 !important;
   top: 70px !important;
   bottom: 0 !important;
   width: 260px !important;
   background: transparent !important;
   border-right: 0 !important;
   box-shadow: none !important;
   overflow-y: auto !important;
   z-index: 999 !important;
}

.page-content {
   margin-left: 260px !important;
   width: calc(100% - 260px) !important;
   background: #f5f6f8 !important;
   min-height: 100vh;
}

.page-content-wrap {
   padding-top: 88px !important;
}

.x-navigation.x-navigation-horizontal.x-navigation-panel {
   position: fixed !important;
   left: 0 !important;
   right: 0 !important;
   top: 0 !important;
   margin: 0 !important;
   border-radius: 0 !important;
   z-index: 1100 !important;
   border-bottom: 0 !important;
   box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12) !important;
}

.page-sidebar .admin-shared-menu {
   position: static;
   top: 0;
   width: 100%;
   height: auto;
   border-right: 0;
   z-index: 1;
}

.page-sidebar .admin-shared-menu .sidebar-menu {
   padding: 12px 0;
}

.page-sidebar .admin-shared-menu .sidebar-link {
   padding: 11px 16px;
   font-size: 13px;
}

.page-sidebar .admin-shared-menu .sidebar-section-title {
   padding: 14px 16px 8px;
}

@media (max-width: 991px) {
   .admin-shared-menu {
      transform: translateX(-100%);
      transition: transform 0.25s ease;
   }

   .admin-shared-menu.open {
      transform: translateX(0);
   }

   .page-content {
      margin-left: 0 !important;
      width: 100% !important;
   }
}
</style>