<?php
session_start();
if (isset($_SESSION['cust_array'])) {
    $_SESSION['cust_array'] = [];
}
header("Location: submit.php");
exit();
