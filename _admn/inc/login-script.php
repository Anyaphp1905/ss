<?php
include "config.php";

require_once("SCDatabaseOperation.php");
require_once("model/user.php");
require_once("model/permission.php");

$path = $_SERVER['HTTP_REFERER'];

$username = trim(strtolower($_POST["username"]));
$password = trim($_POST["password"]);
$password = md5($password.$hash);

$db = getDatabaseOperation();

$loginUser = new user();
$loginUser->username = $username;
$loginUser->password = $password;

$result = $db->read(get_class($loginUser), "username = '$loginUser->username' AND password = '$loginUser->password' AND status = 1");

if (count($result) > 0) {
    $loginUser = $result[0];

    @session_start();
    $_SESSION["s_user_id"] = $loginUser->id;
    $_SESSION["s_user_username"] = $loginUser->username;
    $_SESSION["s_user_uid"] = date("YmdHis");
    $permissionResult = $db->read("permission", "user_id = $loginUser->id");
    $ruleArray = array();
    foreach($permissionResult as $k=>$v) {
        $ruleArray[$v->rule] = $v->status;
    }
    $_SESSION["s_user_rule"] = $ruleArray;
                         
    header("Location:../index.php");
	exit();
} else {
    header("Location:../login.php");
    exit();
}
?>