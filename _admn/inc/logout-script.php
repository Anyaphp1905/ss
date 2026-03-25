<?php
include "config.php";

$path = $_SERVER['HTTP_REFERER'];
session_start();
unset($_SESSION["s_user_id"]);
unset($_SESSION["s_user_username"] );
unset($_SESSION["s_user_uid"]);
unset($_SESSION["s_user_rule"]);
session_destroy();
session_commit();
header("Location:../login.php");
exit();
?>