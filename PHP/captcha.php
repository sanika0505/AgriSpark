<?php
session_start();
if (isset($_GET['captcha'])) {
    $_SESSION['captcha'] = $_GET['captcha'];
}
?>
