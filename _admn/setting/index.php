<?php
$template_model_name = "setting";
$template_view_name = "settinge";
$template_view_title = "Setting";

$template_custom_head = array("Title", "Description","Keyword", "Status", "Actions");
$template_custom_head_width = array("15%", "15%", "15%","15%", "10%", "");
$template_custom_data = array("name", "description","keyword", "", "");

include "../inc/template/template_index_list.php";
/*
if (!isset($_SESSION["s_user_rule"]['3']) || $_SESSION["s_user_rule"]['3'] != 1) {
    header("Location:../index.php");
	exit();
}
*/
?>