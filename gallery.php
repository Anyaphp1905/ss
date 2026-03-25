<?php 

include "_admn/inc/config.php";
require_once("_admn/inc/SCDatabaseOperation.php");
require_once("_admn/inc/model/section.php");
require_once("_admn/inc/model/album.php");


/* Parameter */
$section_id = 9;
$section_name = "Gallery";

$db = getDatabaseOperation();
$content_array = $db->read("section", "  id='$section_id' AND status='1'  ", "order_index", "", "");
$album_array = $db->read("album", " status='1'  ", "order_index", "", "");


// Main Content
$main_name = $content_array[0]->name;
$main_content = $content_array[0]->detail;
$main_banner = $content_array[0]->image_path;



?>
<!doctype html>
<html lang="en">

<head>
<title><?php echo $main_name; ?>  | The Printing House Bangkok</title> 
<?php include 'meta.php'; ?>
<?php include 'link.php'; ?>
</head>
 
<body>
  
<div class="page wow fadeIn">
<div class="header-blend-mode"></div>
<?php include 'header.php'; ?>

<div class="section section-banner">
  <div class="background parallax wow fadeIn" style="background-image: url(<?php echo $image_path.$main_banner; ?>"></div>
  <div class="banner-caption wow fadeInUp">
    
    <div class="div-table">
      <div class="div-table-cell">
        <h2 class="wow fadeInUp" wow-data-delay="1s"><?php echo $main_name; ?></h2>
      </div>
    </div>
    
  </div><!--banner-caption-->
  <img class="photo-hidden" src="<?php echo $site_path; ?>img/thumb/photo-100x42--blank.png" alt="">
</div>

<div class="section section-body section-gallery">
  <div class="container"> 
    <div class="gallery-wrap">
      <div class="row">
      
       <?php 
       foreach($album_array as $key=>$val){
         $path = str_replace(" ","-",$val->name);
       ?>
        <div class="col-sm-4">
          <a class="gallery-item fancybox wow fadeIn" href="photo.php?id=<?php echo $val->id; ?>&name=<?php echo $path; ?>">
            <div class="photo-group">
              <img src="<?php echo $image_path.$val->image_path; ?>" alt="<?php echo $val->name; ?>">
              <div class="caption">
                <p> <strong><?php echo $val->name; ?></strong></p>
              </div>
            </div>
          </a>
        </div><!--col-sm-4-->
       <?php } ?>
        
      </div><!--row-->
    </div><!--gallery-wrap-->

    <div class="gallery-content wow fadeIn"> 
      <h4 class="top wow fadeIn">FOR AN ENJOYABLE STAY</h4>

      <span class="line wow fadeInLeft" data-wow-delay="0.6s"></span>
      <h3 class="wow fadeIn" data-wow-delay="0.4s">THE PRINTINGHOUSE POSHTEL </h3>
      <span class="line wow fadeInRight" data-wow-delay="0.6s"></span>

      <h4 class="bottom wow fadeIn" data-wow-delay="0.8s">www.printinghouseposhtelbkk.com</h4>
  
    </div><!--gallery-content-->

    
  </div><!--container-->
</div><!--section-body-->

<?php require('footer.php'); ?>

</div><!--page-->

<?php include 'jsscript.php'; ?>
 
 
</body>
</html>