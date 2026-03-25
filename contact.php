<?php
include("config.php");
include("_admn/inc/config.php");
require_once("_admn/inc/SCDatabaseOperation.php");
require_once("_admn/inc/model/section.php");

// Setup
$page_name = "contact-us";

$db = getDatabaseOperation();
$id = 2;
$arr = $db->read("section", "id = " . $id);
$arrObj = $arr[0];
?>
<!doctype html>
<html lang="th">

<head> 

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<meta name="apple-mobile-web-app-capable" content="yes"/> 
<meta name="description" content="ติดต่อเราวันนี้เพื่อสอบถามรายละเอียดและจองบริการจัดเลี้ยงระดับพรีเมียมของเรา ไม่ว่าจะเป็นงานบริษัท งานแต่งงาน หรืองานเลี้ยงส่วนตัว ทีมงานมืออาชีพของเราพร้อมให้บริการเพื่อสร้างประสบการณ์สุดหรูและความประทับใจในทุกโอกาส โทรหาเราเพื่อเริ่มต้นการจัดเลี้ยงที่สมบูรณ์แบบสำหรับคุณ!" /> 
<meta name="keywords" content="ติดต่อเรา, บริการจัดเลี้ยง, High Tea, จัดเลี้ยงงานบริษัท, จัดเลี้ยงงานแต่งงาน, จัดเลี้ยงงานเลี้ยงส่วนตัว, บริการระดับพรีเมียม, จัดเลี้ยงหรู, สอบถามรายละเอียด, จองบริการ, ทีมงานมืออาชีพ, ประสบการณ์สุดหรู, สร้างความประทับใจ, งานเลี้ยงพิเศษ, งานเลี้ยงองค์กร, งานเลี้ยงวันสำคัญ, บริการชาอังกฤษ, ขนมหวานสไตล์อังกฤษ, ติดต่อทีมงาน, เริ่มต้นการจัดเลี้ยง" />
<meta name="author" content="Vega Group" />
<link rel="canonical" href="https://www.setandservecatering.com/contact-us" />
<meta name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large"/>
<meta property="og:url"                content="https://www.setandservecatering.com/contact-us" />
<meta property="og:type"               content="article" />
<meta property="og:title"              content="Set and Serve Catering" />
<meta property="og:description"        content="รับจัดงานเลี้ยงนอกสถานที่ทุกรูปแบบ Catering ทั้งอาหารไทยและนานาชาติ บุฟเฟ่ต์ ทำบุญบ้าน ค็อกเทล อาหารเซต โต๊ะไทย อาหารกล่อง คุ้มที่สุด" />
<meta property="og:image"              content="https://www.setandservecatering.com/img/thumb/1920x1080x5.webp" />

<link rel="canonical" href="https://www.setandservecatering.com/contact-us">


<title><?php echo strtoupper(str_replace("-"," ",$page_name)); ?>  </title> 

<?php   
include("css.php");
?>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M7JNJ3S3');</script>
<!-- End Google Tag Manager -->

</head>
 
<body> 
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M7JNJ3S3"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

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
				<div class="navbar-brand"><a href="https://www.setandservecatering.com/"><img src="img/logo.png" alt="logo"></a></div>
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
	<div id="demo-1" data-zs-src='["img/thumb/buffet-2.jpg"]' data-zs-overlay="dots"></div>
	 
    <div class="banner-caption">
    	<div class="inner">
    	   
			<h2 class="wow zoomIn fsize-120" data-wow-duration="3s">Contact Us</h2>
		</div>
	</div>
</div><!--section-banner-->

    <div class="section section-contact has-line-gold p-0">
        <div class="section-title">
            <div class="container">
                <h1 class="title">ติดต่อเรา</h1>
                <p style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px; line-height: 1.2;">ให้ Set and Serve Catering ช่วยเนรมิตงานเลี้ยงของคุณให้สมบูรณ์แบบ<br>หากคุณกำลังมองหา บริการจัดเลี้ยงนอกสถานที่ สำหรับงานเลี้ยงทุกประเภท ไม่ว่าจะเป็น งานแต่งงาน งานเลี้ยงบริษัท งานสังสรรค์ส่วนตัว หรือโต๊ะจีนงานพิธีต่างๆ เราพร้อมให้บริการด้วยความใส่ใจและคุณภาพระดับมืออาชีพ
            
            </p>
    <section>
    <h2 style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 26px; padding: 10px;">ทำไมต้องเลือก Set and Serve Catering สำหรับจัดเลี้ยงนอกสถานที่?</h2>
    <ul style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px; line-height: 1.2;">
      <li>✅ บริการครบวงจร: ตั้งแต่การวางแผนเมนู การจัดอาหาร การตกแต่งสถานที่ ไปจนถึงการดูแลแขก </li>
      <li>✅ เมนูหลากหลาย: รวมถึง โต๊ะจีน อาหารเซ็ตแบบ VIP และขนมไทย</li>
      <li>✅ คุณภาพระดับมืออาชีพ: ทีมงานมากประสบการณ์ในการจัดงานทุกรูปแบบ</li>
      <li>🏆 ได้รับรางวัล <strong><a href="Sustainable-Catering-Tsems.php">TSEMS (Thai Service Excellence Management Standards)</a></strong> ที่สะท้อนถึงมาตรฐานการบริการที่ยอดเยี่ยม</li>
    </ul>
  </section>
            </div><!--container-->
        </div><!--section-title-->
    

    
        <div class="contctus-box">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h4 class="wow fadeIn">Set and Serve Catering Co.,Ltd.</h4>
				</div>
				<div class="col-md-6">
					<div class="contact-item wow fadeIn">
						<span class="icon">
							<a href="https://www.google.com/maps/place/Set+and+Serve+Catering/@13.7495989,100.5919659,21z/data=!4m12!1m6!3m5!1s0x0:0x7797af343faeecbd!2sSet+and+Serve+Catering!8m2!3d13.7496998!4d100.5922057!3m4!1s0x30e29d559d1d498b:0x7797af343faeecbd!8m2!3d13.7496998!4d100.5922057" target="_blank"><img src="img/icons/icon-pin.svg" alt="map"></a>
						</span>
						<div class="info  black">
						<?php if($_SESSION['lang']=="th"){ 
				 echo stripslashes($arrObj->detail_th);
			  }else{ 
				  echo stripslashes($arrObj->detail_en); } 
			 ?>
						</div>
					</div><!--contact-item-->

					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img src="img/icons/icon-phone.svg" alt="th">
						</span>
						<div class="info  black">
						<?php if($_SESSION['lang']=="th"){ ?>
							โทรศัพท์<br>
							<a href="tel:021204564">(02) 120 4564</a><br>
							<a href="tel:0947703030">แผนกเซลล์ (094) 770 3030</a></br>
							<a href="tel:0943070330">แผนกบริการ (094) 307 0330</a></br>
							<?php }else{ ?>
							PHONE<br>
							<a href="tel:021204564">(02) 120 4564</a><br>
							<a href="tel:0947703030">Sales Team (094) 770 3030</a>
<br><a href="tel:0943070330">Khun Kanokrat Chutiwut (094) 307 0330</a></br>
							<?php }	?>
						</div>
					</div><!--contact-item-->
				</div><!--col-md-6-->
				<div class="col-md-6">
					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img src="img/icons/icon-email-2.svg" alt="email">
						</span>
						<div class="info black">
						<?php if($_SESSION['lang']=="th"){ ?>
							อีเมล์<br>
							<a href="mailto:does@setandservecatering.com">DOES@SETANDSERVECATERING.COM</a><br>
							
							<?php }else{ ?>
								E-MAIL<br>
								<a href="mailto:admin@setandservecatering.com">ADMIN@SETANDSERVECATERING.COM</a><br>
							
								<?php }	?>

							
						</div>
					</div><!--contact-item-->

					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img class="lineat" src="img/icons/lineOA.png" alt="line">
						</span>
						<div class="info black">
							LINE@ OFFICIAL<br>
							@SETANDSERVE
						</div>
					</div><!--contact-item-->

					<div class="contact-item wow fadeIn">
						<a href="https://lin.ee/OuiOoWs" target="_blank"><img class="qr-code" src="img/thumb/add-line.gif" alt="line"></a>
					</div>
					
				</div><!--col-md-6-->
			</div><!--row-->
		</div><!--container-->
	</div>
    </div><!--section-contact-->
       
       <div class="contctus-box">
    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15501.933416513772!2d100.5922057!3d13.7496998!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x7797af343faeecbd!2sSet%20and%20Serve%20Catering!5e0!3m2!1sen!2sth!4v1661488695156!5m2!1sen!2sth" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div> 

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