<?php
$template_model_name = "tempfile";
$template_view_name = "tempfile";
$template_view_title = "Upload File";

$template_custom_head = array("Name","File",  "Status", "Actions");
$template_custom_head_width = array("20%","20%", "10%", "");
$template_custom_data = array("name","@image_path", "", "");

include "../inc/template/template_reorder_list_custom.php";

?>