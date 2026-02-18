<?php
session_start();
error_reporting(~E_WARNING);
if (isset($_SESSION["adminInfo"]["isAdminAuthenticated"]) != true) {
    header("Location: ./login.php");
}
if (isset($_SESSION["userInfo"]["isUserAuthenticated"]) != true) {
    header("Location: ./login.php");
}
?>