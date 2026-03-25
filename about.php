<?php
include("config.php");
include("_admn/inc/config.php");
require_once("_admn/inc/SCDatabaseOperation.php");
require_once("_admn/inc/model/section.php");

// Setup
$page_name = "about-us";

$db = getDatabaseOperation();
$id = 1;
$arr = $db->read("section", "id = " . $id);
$arrObj = $arr[0];


?>
<!doctype html>
<html lang="th">

<head> 
<?php

include("meta.php");
include("css.php");
?>
 
</head>
 
<body> 

<div class="preload"></div>
 
<div class="page wow fadeIn"> 

<!--=====================[Start]====================--> 

<header class="header">
	<div class="container">
		<div class="row align-items-center nav-pc"> 
			<div class="col-12">
				<div class="header-group d-none d-lg-block">
					<?php include("langnav.php"); ?>
				</div><!--header-group-->
			</div>
			<div class="col-12">
				<div class="navbar-main align-items-center">
					
					<!--div class="navbar-brand d-block d-lg-none"><a href="index.html"><img src="img/logo.png" alt=""></a></div-->

					<?php include("navbar-main.php"); ?>                                              
				</div><!--navbar-main-->
			</div><!--col-12-->
		</div><!--row-->

		<div class="row align-items-center nav-mobile">
			<div class="col-5">
				<div class="header-group">
					<div class="lang">
						<a href="#" id="lang-en2">EN</a> 
						<a href="#" id="lang-th2">TH</a>
					</div>
				</div><!--header-group-->
			</div>
			<div class="col-2">
				<div class="navbar-brand"><a href="<?php echo $site_path; ?>"><img src="img/logo.svg" loading="lazy" width="100px" height="auto" alt="Set and Serve Catering"></a></div>
			</div>
			<div class="col-5">
				<button class="btn btn-icon navbar-toggle" type="button">
					<span class="group">
						<span class="bar"></span>
						<span class="bar"></span>
						<span class="bar"></span>
					</span>
				</button>
			</div>
		</div>
	</div><!--container-->
</header>

<div class="section section-banner has-line-gold">
	<div id="demo-1" data-zs-src='["img/thumb/banner-1200x820--2.jpg"]' data-zs-overlay="dots"></div>
	 
    <div class="banner-caption">
    	<div class="inner">
			<h2 class="wow zoomIn fsize-120" data-wow-duration="3s">About US</h2>
		</div>
	</div>
</div><!--section-banner-->

<div class="section has-line-gold p-0">
 	<div class="about-article has-line-gold" >
 		<div class="background wow fadeIn" style="background: url(img/thumb/photo-1200x800--6.jpg); background-size:cover;" ></div>
 		<div class="container">
 			<p class="m-0 wow fadeInUp" data-wow-delay="0.1s">
 				<span>Set <span class="darkgold">&</span> Serve Catering</span> 
 			</p>
 			<p class="m-0 wow fadeInUp" data-wow-delay="0.3s">
			 <?php if ($_SESSION['lang'] == "th") {
	echo stripslashes($arrObj->detail_th);
}
else {
	echo stripslashes($arrObj->detail_en);
}
?>
			</p>
 		</div><!--container-->
 	</div><!--about-article-->

 	<div class="about-wrapper has-line-gold">
 		<div class="container">
 			<div class="row">
 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-about wow fadeInUp" data-wow-delay="0.1s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/about-01.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="blank">
 							</div>
 						</div>

 						<div class="card-body">
 							

 							<!-- <div class="inner">
 								
								<p>Set No.1</p>

								<div class="inner-bg"></div>
 							</div> -->
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->
 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-about wow fadeInUp" data-wow-delay="0.2s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/about-02.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="blank">
 							</div>
 						</div>

 						<div class="card-body">
 							

 							<!-- <div class="inner">
								<p>Set No.2</p>
								<div class="inner-bg"></div>
 							</div> -->
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->
 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-about wow fadeInUp" data-wow-delay="0.3s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/about-03.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="blank">
 							</div>
 						</div>

 						<div class="card-body">
 							

 							<!-- <div class="inner">
 								
								<p>Set No.3</p>

								<div class="inner-bg"></div>
 							</div> -->
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->

 				
 				
 			</div><!--row-->
 		</div><!--container-->
 	</div><!--service-wrapper-->
</div><!--section-body-->

<?php
include("footer-nav.php");
?>

<?php
include("footer.php");
?>
 
</div><!--page-->
 

<?php
include("jsscript.php");
?>


<!-- GetButton.io widget -->
<script type="text/javascript">
    (function () {
        var options = {
            facebook: "152337752266576", // Facebook page ID
            line: "//page.line.me/setandserve", // Line QR code URL
            call_to_action: "ติดต่อเรา", // Call to action
            button_color: "#E74339", // Color of button
            position: "right", // Position may be 'right' or 'left'
            order: "line,facebook", // Order of buttons
        };
        var proto = document.location.protocol, host = "getbutton.io", url = proto + "//static." + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();
</script>
<!-- /GetButton.io widget -->  
 
</body>
</html>