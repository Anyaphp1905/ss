<?php
$template_model_name = "setmenu";
$template_view_name = "setmenu";
$template_view_title = "Setmenu";

$template_custom_head = array("Name","Photo","Status", "Actions");
$template_custom_head_width = array("20%","20%", "10%", "");
$template_custom_data = array("name_en","@image_path", "", "");





include "../inc/template/template_index_list_custom.php";
/*
if (!isset($_SESSION["s_user_rule"]['3']) || $_SESSION["s_user_rule"]['3'] != 1) {
    header("Location:../index.php");
	exit();
}
*/

?>