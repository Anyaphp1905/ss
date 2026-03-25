<?php
include("config.php");
include("_admn/inc/config.php");
require_once("_admn/inc/SCDatabaseOperation.php");
require_once("_admn/inc/model/client.php");


// Setup
$page_name = "our-clients";

$db = getDatabaseOperation();
$arr = $db->read("client", "", "order_index", "", "");
$arrObj = $arr;

?>
<!doctype html>
<html lang="th">

<head> 
<?php   
include("css.php");
?>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=no" />
<meta name="apple-mobile-web-app-capable" content="yes" /> 
  <meta name="description" content="Set and Serve Catering ให้บริการจัดเลี้ยงนอกสถานที่สำหรับลูกค้าชั้นนำ ทั้งองค์กร งานแต่ง และอีเวนต์ต่าง ๆ พร้อมความประทับใจในทุกบริการ">
  <meta name="keywords" content="รับจัดเลี้ยงนอกสถานที่, Catering, จัดเลี้ยงบริษัท, จัดเลี้ยงงานแต่ง, บริการจัดเลี้ยงครบวงจร">
  <meta name="author" content="Set and Serve Catering">
<meta property="og:image" content="https://www.setandservecatering.com/img/thumb/pic/setandserve.webp" />
<title><?php echo strtoupper(str_replace("-", " ", $page_name)); ?> | Set and Serve Catering</title>
 
<link rel="canonical" href="https://www.setandservecatering.com/our-clients"/>
  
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
	<div id="demo-1" data-zs-src='["img/thumb/cover1200x820--2.jpg"]' data-zs-overlay="dots"></div>

    <div class="banner-caption">
    	<div class="inner">
			<h2 class="wow zoomIn fsize-120" data-wow-duration="3s">Our Clients</h2>
		</div>
	</div>
</div><!--section-banner-->

<div class="section section-body has-line-gold p-0">
	<div class="section-title">
		<div class="container">
			<h1 class="title">ลูกค้าของเรา | Set and Serve Catering</h1>
			<p style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px; line-height: 1.2;">Set and Serve Catering ภูมิใจที่ได้เป็นส่วนหนึ่งของความสำเร็จในงานจัดเลี้ยงหลากหลายรูปแบบ ไม่ว่าจะเป็นงานประชุม งานเลี้ยงบริษัท งานแต่งงาน หรืองานอีเวนต์พิเศษต่าง ๆ เราให้บริการด้วยมาตรฐานระดับมืออาชีพ และความใส่ใจในทุกรายละเอียด เพื่อสร้างประสบการณ์ที่ประทับใจให้แก่ลูกค้าของเรา</p>
			    <section>
      <h2 style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 26px; padding: 10px;">ลูกค้าของเราไว้วางใจในบริการจัดเลี้ยงมืออาชีพ</h2>
      <ul style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px; line-height: 1.2;">
        <li>งานเลี้ยงบริษัทและงานประชุม (Corporate Events)</li>
        <li>งานเปิดตัวสินค้า (Product Launches)</li>
        <li>งานแต่งงานและงานเฉลิมฉลองส่วนตัว (Weddings & Private Events)</li>
        <li>งานสังสรรค์เทศกาลและกิจกรรมพิเศษ</li>
      </ul>
      <p style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px; line-height: 1.2;">ด้วยการบริการที่ครบวงจร เราสามารถปรับรูปแบบการจัดเลี้ยงให้ตรงกับความต้องการของลูกค้าได้ ไม่ว่าจะเป็น<a href="portfolio-buffet.php">บุฟเฟต์</a><a href=" chinese-catering.php"> โต๊ะจีน</a> หรือ<a href="portfolio-setmenu.php">เซ็ตเมนูแบบเสิร์ฟส่วนตัว</a></p>
    </section>

    <section>
      <h2 style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 26px; padding: 10px;">บริการที่ลูกค้าชื่นชม</h2>
      <ul style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px; line-height: 1.2;">
        <li><strong>อาหารคุณภาพสูง:</strong> ทุกเมนูคัดสรรวัตถุดิบสดใหม่ พร้อมรสชาติที่ลงตัว</li>
        <li><strong>การจัดงานอย่างมืออาชีพ:</strong> ทีมงานดูแลตั้งแต่การวางแผนจนถึงการจัดเสิร์ฟ</li>
        <li><strong>ความใส่ใจในรายละเอียด:</strong> ตกแต่งและจัดงานให้เหมาะสมกับธีมและความต้องการของลูกค้า</li>
      </ul>
    </section>

    <section>
      <h2 style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 26px; padding: 10px;">เสียงตอบรับจากลูกค้าของเรา</h2>
      <blockquote style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px; line-height: 1.2;">
        <p>&ldquo;อาหารอร่อย บริการดีเยี่ยม เหมาะสำหรับทุกงานสำคัญ&rdquo;</p>
      </blockquote>
      <blockquote style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px; line-height: 1.2;">
        <p>&ldquo;ทีมงานมืออาชีพที่ช่วยให้งานประชุมของเราราบรื่นและประทับใจ&rdquo;</p>
      </blockquote>
    </section>

    <section>
      <h2 style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 26px; padding: 10px;">ต้องการจัดเลี้ยงกับเรา? ติดต่อได้เลย!</h2>
      <p style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px;">โทร: <a href="tel:021204564">02 120 4564</a></p>
      <p style="color:#ffffff; font-family: 'db adman x', sans-serif; font-size: 24px; padding: 10px; ">Line: <a href="https://line.me/R/ti/p/@setandserve">@setandserve</a></p>
    </section>
		</div><!--container-->
	</div><!--section-title-->

	<div class="our-clients has-gray-bg">
		<div class="container">
			<div class="row">
			    <?php
				foreach($arrObj as $key=>$value){  ?>
				<div class="col-md-2 col-4 wow fadeInUp">
					<div class="client-item"><span><img src="<?php echo $site_path."data/".$value->image_path; ?>" alt="client"></span></div>
				</div><!--col-md-3-->
				<?php } ?>

				
				
			</div><!--row-->
		</div><!--container-->
	</div><!--our-clients-->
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