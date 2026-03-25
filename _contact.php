<?php
include("config.php");

// Setup
$page_name = "contact-us";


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
				<div class="navbar-brand"><a href="index.html"><img src="img/logo.png" alt=""></a></div>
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
	<div id="demo-1" data-zs-src='["img/thumb/banner-1200x820--8.jpg"]' data-zs-overlay="dots"></div>
	 
    <div class="banner-caption">
    	<div class="inner">
			<h2 class="wow zoomIn fsize-120" data-wow-duration="3s">Contact Us</h2>
		</div>
	</div>
</div><!--section-banner-->

    <div class="section section-contact has-line-gold p-0">
        <div class="section-title">
            <div class="container">
                <h2 class="wow fadeIn">CONTACT US</h2>
            </div><!--container-->
        </div><!--section-title-->
    
        <div class="contctus-box">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h4 class="wow fadeIn">Vega Hospitality Co.,Ltd.</h4>
				</div>
				<div class="col-md-6">
					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img src="img/icons/icon-pin.svg" alt="">
						</span>
						<div class="info  black">
						<?php if($_SESSION['lang']=="th"){ ?>
							ที่อยู่<br>
							Set & Serve Catering<br>
							41/23 ซอยโชคชัยร่วมมิตร 16/21<br>
							ถนนวิภาวดีรังสิต, แขวงจอมพล,<br>
							เขตจตุจักร, กรุงเทพมหานคร 10900
						<?php }else{ ?>
							ADDRESS<br>
							Set & Serve Catering<br>
							41/23 Soi Chokchairuammit 16/21<br>
							Vipavadi Rangsit Road, Jumpol,<br>
							Chatuchak, Bangkok 10900
						<?php }	?>
						</div>
					</div><!--contact-item-->

					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img src="img/icons/icon-phone.svg" alt="">
						</span>
						<div class="info  black">
						<?php if($_SESSION['lang']=="th"){ ?>
							โทรศัพท์<br>
							<a href="tel:020909235">(02) 090 9235</a><br>
							<a href="tel:021159235">(02) 115 9235</a><br>
							<a href="tel:0936289495">(09) 3628 9495</a>

							<?php }else{ ?>
							PHONE<br>
							<a href="tel:020909235">(02) 090 9235</a><br>
							<a href="tel:021159235">(02) 115 9235</a><br>
							<a href="tel:0936289495">(09) 3628 9495</a>
							<?php }	?>
						</div>
					</div><!--contact-item-->
				</div><!--col-md-6-->
				<div class="col-md-6">
					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img src="img/icons/icon-email-2.svg" alt="">
						</span>
						<div class="info black">
						<?php if($_SESSION['lang']=="th"){ ?>
							อีเมล์<br>
							<a href="mailto:admin@setandservecatering.com">ADMIN@SETANDSERVECATERING.COM</a><br>
							<a href="mailto:sale.setandserve@gmail.com">SALE.SETANDSERVE@GMAIL.COM</a>
							<?php }else{ ?>
								E-MAIL<br>
								<a href="mailto:admin@setandservecatering.com">ADMIN@SETANDSERVECATERING.COM</a><br>
							<a href="mailto:sale.setandserve@gmail.com">SALE.SETANDSERVE@GMAIL.COM</a>
								<?php }	?>

							
						</div>
					</div><!--contact-item-->

					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img class="lineat" src="img/icons/icon-lineat.png" alt="">
						</span>
						<div class="info black">
							LINE@ OFFICIAL<br>
							@SET&SERVE
						</div>
					</div><!--contact-item-->

					<div class="contact-item wow fadeIn">
						<a href="img/thumb/qr-code.jpg" target="_blank"><img class="qr-code" src="img/thumb/qr-code.jpg" alt=""></a>
					</div>
				</div><!--col-md-6-->
			</div><!--row-->
		</div><!--container-->
	</div>
    </div><!--section-contact-->
    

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
  
  
 
</body>
</html>