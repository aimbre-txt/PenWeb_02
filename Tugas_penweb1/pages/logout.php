<?php
// This page handles logout and redirects to home
session_start();
session_destroy();
echo '<script>window.location.href="index.php?page=home";</script>';
exit();
?>
