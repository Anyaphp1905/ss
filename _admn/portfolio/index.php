<?php
$template_model_name = "portfolio";
$template_view_name = "portfolio";
$template_view_title = "Portfolio";

$template_custom_head = array("Name","Photo","Status", "Actions");
$template_custom_head_width = array("20%","20%", "10%", "");
$template_custom_data = array("name_en","@image_path", "", "");


$template_customer_action = array("Gallery");
$template_customer_action_btn = array("btn btn-success");
$template_customer_action_link = array("../portfolio_gallery/index.php?");
$template_customer_action_icon = array("icon-signal icon-white");


include "../inc/template/template_index_list_custom.php";
/*
if (!isset($_SESSION["s_user_rule"]['3']) || $_SESSION["s_user_rule"]['3'] != 1) {
    header("Location:../index.php");
	exit();
}
*/

?>