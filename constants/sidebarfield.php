<!-- START X-NAVIGATION -->
<?php
$id = isset($_GET['id']) ? trim((string) $_GET['id']) : (isset($_SESSION['id']) ? trim((string) $_SESSION['id']) : '');
if ($id !== '') {
    $_SESSION['id'] = $id;
}
?>
<ul class="x-navigation">
    <li class="xn-logo">
        <a href="#">SUPERVISOR</a>
        <a href="#" class="x-navigation-control"></a>
    </li>
    <li class="xn-profile">
        <a href="#" class="profile-mini">
            <img src="assets/images/users/avatar.jpg" alt="Supervisor Avatar"/>
        </a>
    </li>
    <?php include 'fieldsupervisormenu.php'; ?>
</ul>
