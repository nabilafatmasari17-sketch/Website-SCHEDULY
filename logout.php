<?php
session_start();
require_once 'includes/config.php';
if (isset($_SESSION['user_id'])) {
    logActivity($conn, $_SESSION['user_id'], 'logout', 'Logout');
}
session_unset();
session_destroy();
header('Location: index.php');
exit;
