<?php
/*
template_edit_start
*/
include "../inc/isLogin.php";
include "../inc/config.php";

require_once("../inc/SCDatabaseOperation.php");
require_once("../inc/model/" . $template_model_name . ".php");

$db = getDatabaseOperation();

$id = addslashes($_REQUEST["id"]);
$arr = $db->read($template_model_name, "id = " . $id);
$editObj = $arr[0];

require('component/header.php');
?>
<div>
    <ul class="breadcrumb">
        <li>
            <a href="<?php echo $path; ?>index.php">Home</a>
        </li>
        <li>
            <a href="<?php echo $path; ?><?php echo $template_model_name; ?>/index.php"><?php echo $template_view_title; ?></a>
        </li>
    </ul>
</div> 