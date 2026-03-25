<?php
$template_model_name = "portfolio_gallery";
$template_view_name = "portfolio_gallery";
$template_view_title = "Portfolio Gallery";

$template_custom_head = array("Portfolio","Photo","Name","Status", "Actions");
$template_custom_head_width = array("20%","20%","20%", "10%", "");
$template_custom_data = array("#portfolio_id@name_en","@image_path","name_en", "", "");

include "../inc/template/template_index_list_custom.php";

/*
if (!isset($_SESSION["s_user_rule"]['3']) || $_SESSION["s_user_rule"]['3'] != 1) {
    header("Location:../index.php");
	exit();
}
*/

?>