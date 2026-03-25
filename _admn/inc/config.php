<?php
@session_start();
@define("TITLE","Content Management System");
@define("CHARSET","utf-8");

$site_path = "https://www.setandservecatering.com/";
$path = $site_path."_admn/";
$image_path = $site_path."data/";



$hash = "ux01kt53";
// f2ae43d1b4df4d1bc9f81ac634cb5360aab9bbdd

/* Keyword for search engines */
$content_description = "Set and Serve Catering";
$content_keywords = "cms";
$content_author = "Set and Serve Catering";

/*Template Congiguration*/
$cms_header = "Content Management System";
$cms_txthead ="#666";
$cms_bghead ="#bcbec5";
$cms_bgover = "#ced1d4";
$cms_bgout = "#e9ecee";
$cms_bgsearch = "#bcbec5";
$cms_txt_footer = "copyright&copy;2020,All right reserved.";
$page_size = 20;
$perpage_txt = $page_size;
$max_query = 1000;
$min_query = 20;


/*Event Configuration*/
$prod_photo_w = 600;
$prod_photo_h = 456; 
$prod_photo_bgcolor = "#ffffff";
$prod_photot_w = 70;
$prod_photot_h = 50;  
$prod_photot_bgcolor = "#ffffff";

/*Banner Configuration*/
$banner_photo_w = 230;
$banner_photo_h = 100; 
$banner_photo_bgcolor = "#ffffff";

?>