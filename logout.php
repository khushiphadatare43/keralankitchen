<?php
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_email']);
    session_destroy();
}

header("Location: index.php?logout=success");
exit();
?>
