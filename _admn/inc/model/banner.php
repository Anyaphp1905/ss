<?php
require_once("BaseModel.php");

class banner extends BaseModel {
	public $section_id;
	public $image_path;
	public $image_mobile_path;
	public $label_alt;
	public $description;
    public $url;
	public $url_target;
    public $status;
}
?>