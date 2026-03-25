<?php
$template_model_name = "setmenu";
$template_view_name = "setmenu";
$template_view_title = "Setmenu";

$template_custom_head = array("Name","Photo","Status", "Actions");
$template_custom_head_width = array("20%","20%", "10%", "");
$template_custom_data = array("name_en","@image_path", "", "");






include "../inc/template/template_reorder_list_custom.php";

?>