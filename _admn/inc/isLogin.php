<?php
include "config.php";
$url = $path."login.php";

if (!isset($_SESSION["s_user_uid"]) && $_SESSION["s_user_uid"] =="") {
    header("location:".$url);
    exit();
}
?>