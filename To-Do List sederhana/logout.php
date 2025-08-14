<?php
include 'config.php';

unset($_SESSION['user_id']);
unset($_SESSION['username']);

$_SESSION['logout_message'] = 'Anda berhasil logout!';

header('Location: login.php');
exit;
?>