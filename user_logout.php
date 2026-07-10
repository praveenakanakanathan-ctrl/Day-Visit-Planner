<?php
require_once 'config.php';

unset(
    $_SESSION['user_logged_in'],
    $_SESSION['user_id'],
    $_SESSION['user_name'],
    $_SESSION['visit_plan']
);

$_SESSION['flash'] = ['type' => 'success', 'msg' => 'You have been logged out successfully.'];
redirect('index.php');
?>
