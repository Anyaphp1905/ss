<?php
require_once("BaseModel.php");

class setting extends BaseModel {
    public $name_en;
    public $name_th;
    public $meta_keyword_en;
    public $meta_keyword_th;
    public $meta_description_en;
    public $meta_description_th;
    public $gg_rel_author;
    public $og_title;
    public $og_image;
    public $og_url;
    public $og_site_name;
    public $og_type;
}
?>