<?php
$template_model_name = "product_type";
$template_view_name = "product_type";
$template_view_title = "Product Type";

$template_custom_head = array("Name", "Description", "Status", "Actions");
$template_custom_head_width = array("20%", "20%",  "10%", "");
$template_custom_data = array("name", "description", "", "");

include "../inc/template/template_reorder_list_custom.php";

?>