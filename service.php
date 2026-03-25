<?php
include("config.php");
include("_admn/inc/config.php");
require_once("_admn/inc/SCDatabaseOperation.php");
require_once("_admn/inc/model/setmenu.php");

// Setup
$page_name = "our-service";

$db = getDatabaseOperation();
$arr = $db->read("setmenu", "", "order_index", "", "");
$arrObj = $arr;

?>
<!doctype html>
<html lang="th">

<head>
<?php include("css.php"); ?>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
<meta name="apple-mobile-web-app-capable" content="yes"/>
<meta name="description" content="บริการรับจัดเลี้ยงนอกสถานที่ครบวงจร อาหารไทยและนานาชาติ บุฟเฟ่ต์ ค็อกเทล อาหารเซต ทำบุญบ้าน และให้เช่าอุปกรณ์จัดงาน ครบ จบในที่เดียว" />
<meta name="keywords" content="รับจัดเลี้ยงนอกสถานที่, catering in Bangkok, อาหารไทย, บุฟเฟ่ต์, ค็อกเทล, อาหารกล่อง, งานแต่งงาน, ทำบุญบ้าน, งานเลี้ยง, Thai catering, private catering" />
<meta name="author" content="Set and Serve Catering" />
<meta name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large" />
<meta property="og:url" content="https://www.setandservecatering.com/our-service" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Set and Serve Catering | รับจัดงานเลี้ยงนอกสถานที่ อาหารไทย-นานาชาติ" />
<meta property="og:description" content="บริการจัดเลี้ยงนอกสถานที่ครบวงจร อาหารไทยและนานาชาติ บุฟเฟ่ต์ ค็อกเทล อาหารกล่อง และอีกมากมาย บริการระดับมืออาชีพ" />
<meta property="og:image" content="https://www.setandservecatering.com/img/thumb/pic/setandserve.webp" />
<link rel="canonical" href="https://www.setandservecatering.com/our-service"/>
<title>บริการรับจัดเลี้ยงนอกสถานที่ ครบวงจร อาหารไทย-นานาชาติ | Set and Serve Catering</title>

<!-- Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "บริการจัดเลี้ยงนอกสถานที่ - Set and Serve Catering",
  "description": "Set and Serve Catering ให้บริการจัดเลี้ยงนอกสถานที่ครบวงจร รวมถึงจัดโต๊ะจีน บุฟเฟ่ต์ ค็อกเทล และเซตเมนู ด้วยคุณภาพอาหารและบริการที่ยอดเยี่ยม เหมาะสำหรับทุกโอกาสพิเศษ",
  "provider": {
    "@type": "Organization",
    "name": "Set and Serve Catering",
    "url": "https://www.setandservecatering.com",
    "logo": "https://www.setandservecatering.com/img/logo.png",
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+66-2-120-4564",
      "contactType": "customer service",
      "areaServed": "TH",
      "availableLanguage": ["Thai", "English"]
    }
  },
  "url": "https://www.setandservecatering.com/service",
  "serviceType": "Catering Services"
}
</script>
<!-- End Schema -->

<style>
/* ============================================================
   service.php — Scoped responsive font overrides
   (Overrides any large values from global.css)
   ============================================================ */

/* ── Banner title ── */
.svc-page .banner-caption h2 {
  font-size: clamp(1.8rem, 6vw, 3.6rem) !important;
}

/* ── Service-article section (hero text blocks) ── */
.svc-page .service-article {
  font-size: clamp(1.05rem, 1.8vw, 1.32rem) !important;
  padding: 80px 0 !important;
  line-height: 1.8 !important;
}

.svc-page .service-article .f-fongnam {
  font-size: clamp(1.5rem, 3.6vw, 2.4rem) !important;
  display: block;
  margin-bottom: 0.5rem;
}

/* ── Section title ── */
.svc-page .section-title h2 {
  font-size: clamp(1.2rem, 3vw, 1.56rem) !important;
}

/* ── Card inner text (about-wrapper / service-wrapper cards) ── */
.svc-page .card-about .card-body .inner {
  font-size: clamp(0.9rem, 1.44vw, 1.14rem) !important;
  line-height: 1.5 !important;
  padding: 15px 12px !important;
}

/* ── Service-card-new ── */
.svc-page .service-card-new .content h3.title {
  font-size: clamp(1.05rem, 1.8vw, 1.32rem) !important;
  font-weight: 700;
  margin-bottom: 0.4rem;
}

.svc-page .service-card-new .content p.description {
  font-size: clamp(0.9rem, 1.44vw, 1.08rem) !important;
  line-height: 1.6 !important;
}


/* ── Image-wrapper for service cards (maintain portrait ratio) ── */
.svc-page .service-card-new {
  border-radius: 8px;
  overflow: hidden;
  background: #111;
  margin-bottom: 24px;
}

.svc-page .service-card-new .image-wrapper {
  position: relative;
  padding-bottom: 133%;  /* 3:4 portrait */
  background-size: cover;
  background-position: center;
}

.svc-page .service-card-new .image-wrapper img {
  position: absolute;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.svc-page .service-card-new .content {
  padding: 14px 16px 18px;
  color: #fff;
}

.svc-page .service-card-new .content h3.title {
  color: var(--color-gold, #e8d384);
  text-transform: uppercase;
  letter-spacing: 0.04em;
  margin-bottom: 6px;
}

.svc-page .service-card-new .content p.description {
  color: #ddd;
  margin: 0;
}

/* ── Responsive tweaks ── */
@media (max-width: 768px) {
  .svc-page .service-article {
    padding: 50px 0 !important;
  }
}

@media (max-width: 480px) {
  .svc-page .banner-caption h2 {
    font-size: 1.3rem !important;
  }
  .svc-page .service-article {
    padding: 36px 0 !important;
  }
}
</style>

</head>

<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M7JNJ3S3"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div class="preload"></div>

<div class="page wow fadeIn svc-page">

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
				<div class="navbar-brand"><a href="https://www.setandservecatering.com/"><img src="img/logo.png" alt="Set and Serve Catering Logo"></a></div>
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

<!-- ── Banner ── -->
<div class="section section-banner has-line-gold">
	<div id="demo-1" data-zs-src='["img/thumb/banner-1200x820--4.jpg"]' data-zs-overlay="dots"></div>
	<div class="banner-caption">
		<div class="inner">
			<h2 class="wow zoomIn" data-wow-duration="3s">Our Services</h2>
		</div>
	</div>
</div><!--section-banner-->

<div class="section section-body has-line-gold p-0">

	<!-- Section title -->
	<div class="section-title">
		<div class="container">
			<h2 class="wow fadeIn">Our Services</h2>
		</div>
	</div>

	<!-- ── Service Article 1 : Set Menu ── -->
	<div class="service-article has-line-gold">
		<div class="background wow fadeIn" style="background-image: url(img/thumb/banner-1200x820--7.jpg);"></div>
		<div class="container">
			<p class="m-0 wow fadeInUp" data-wow-delay="0.1s">
				<span class="f-fongnam">Set <span class="darkgold">Menu</span></span>
			</p>
			<p class="m-0 wow fadeInUp" data-wow-delay="0.3s">
			<?php if ($_SESSION['lang'] == "th") { ?>
			เซ็ทอาหารหลากสัญชาติให้คุณได้เลือกจานโปรดในชุดอาหารทั้งเมนูคาวหวานและเครื่องดื่ม ออกแบบชุดอาหารเพื่อต้อนรับและให้บริการ มอบประสบการณ์ระดับเอ็กคลูซีฟให้แก่แขกคนพิเศษภายในงานของคุณ และเนรมิตให้งานจัดเลี้ยงของคุณอิ่มอร่อยและน่าประทับใจด้วยเมนูพิเศษระดับซิกเนเจอร์จากวัตถุดิบชั้นยอด หรือจะจัดเป็นโต๊ะสำหรับจัดเลี้ยงให้แขกจำนวนมาก เราก็มีบริการรองรับทุกความต้องการของคุณ
			<?php
}
else { ?>
			Organizing a successful party can be a REAL headache! Any host who is planning an event at home or the office, throwing a party or simply out to impress guests with superb dining and service, should consider our Set &amp; Serve Catering Service as a catering solution. Our catering team offers custom menus tailored to the needs of each event that range from traditional Thai dishes to Thai fusion delicacies and scrumptious western favorites.
			<?php
}?>
			</p>
		</div>
	</div><!--service-article-->

	<!-- ── About Wrapper : Set Menu Cards ── -->
	<div class="about-wrapper has-line-gold">
		<div class="container">
			<div class="row">
				<div class="col-sm-6 col-lg-4">
					<div class="card card-about wow fadeInUp" data-wow-delay="0.1s">
						<div class="card-photo">
							<div class="photo" style="background-image: url(img/thumb/setmenu-01.jpg);">
								<img src="img/thumb/photo-100x149--blank.png" alt="Thai Set Menu">
							</div>
						</div>
						<div class="card-body">
							<div class="inner">
								<p>THAI SET MENU<br>
								<?php if ($_SESSION['lang'] == "th") { ?>
								เนรมิตเซ็ตเมนูอาหารไทยรสจัดจ้าน ปรุงถึงเครื่องตามตำหรับไทย มีให้เลือกหลากหลาย พร้อมเมนูของหวานขนมไทยและน้ำสมุนไพรเป็นเครื่องดื่มเข้าชุดกัน
								<?php
}
else { ?>
								Flavorful, colorful &amp; authentically Thai. Our set menu includes Thailand's most beloved dishes from each region, from mouthwatering desserts to herbal drinks to world-famous favorites.
								<?php
}?>
								</p>
								<div class="inner-bg"></div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-lg-4">
					<div class="card card-about wow fadeInUp" data-wow-delay="0.2s">
						<div class="card-photo">
							<div class="photo" style="background-image: url(img/thumb/setmenu-02.jpg);">
								<img src="img/thumb/photo-100x149--blank.png" alt="Western Set Menu">
							</div>
						</div>
						<div class="card-body">
							<div class="inner">
								<p>WESTERN SET MENU<br>
								<?php if ($_SESSION['lang'] == "th") { ?>
								เซ็ตอาหารนานาชาติกว่า 100 เมนู หลากหลายรูปแบบ พร้อมเมนูขนมหวานจากเชฟมาตรฐานระดับโรงแรม 5 ดาว
								<?php
}
else { ?>
								A modern selection of over 100 dishes. Our expert 5-star hotel chef recreates international favorites spanning the globe, East-West fusion dishes as well as delectable desserts.
								<?php
}?>
								</p>
								<div class="inner-bg"></div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-lg-4">
					<div class="card card-about wow fadeInUp" data-wow-delay="0.3s">
						<div class="card-photo">
							<div class="photo" style="background-image: url(img/thumb/setmenu-03.jpg);">
								<img src="img/thumb/photo-100x149--blank.png" alt="Chinese Set Menu">
							</div>
						</div>
						<div class="card-body">
							<div class="inner">
								<p>CHINESE SET MENU<br>
								<?php if ($_SESSION['lang'] == "th") { ?>
								เซ็ทเมนูอาหารจีนหลากหลายรูปแบบ ที่จะเนรมิตโต๊ะจีนของคุณให้มีแต่เมนูอร่อยระดับภัตตาคาร 5 ดาว
								<?php
}
else { ?>
								Stunning traditional Chinese delicacies. Set &amp; Serve honors Chinese culture with its bevy of special traditional delicacies, from snacks to main dishes, for an elevated dining experience.
								<?php
}?>
								</p>
								<div class="inner-bg"></div>
							</div>
						</div>
					</div>
				</div>
			</div><!--row-->
		</div><!--container-->
	</div><!--about-wrapper-->

	<!-- ── Service Article 2 : Set & Serve ── -->
	<div class="service-article has-line-gold">
		<div class="background wow fadeIn" style="background-image: url(img/thumb/photo-1200x530--1.jpg);"></div>
		<div class="container">
			<p class="m-0 wow fadeInUp" data-wow-delay="0.1s">
				<span class="f-fongnam">Set <span class="darkgold">&amp;</span> Serve</span> "เราเป็นผู้ช่วยในการทำให้ปาร์ตี้ หรืองานเลี้ยงของคุณ
			</p>
			<p class="m-0 wow fadeInUp" data-wow-delay="0.3s">
				กลายเป็นงานเลี้ยงที่สมบูรณ์แบบ ด้วยบริการสุดแสนพิเศษที่จะทำให้คุณประทับใจ"
			</p>
		</div>
	</div><!--service-article-->

	<!-- ── Service Wrapper : Dynamic cards from DB ── -->
	<div class="service-wrapper has-line-gold">
		<div class="container">
			<div class="row">
			<?php foreach ($arrObj as $key => $value) { ?>
				<div class="col-sm-6 col-lg-4">
					<div class="service-card-new wow fadeInUp" data-wow-delay="0.1s">
						<div class="image-wrapper" style="background-image: url('<?php echo $site_path . "data/" . $value->image_path; ?>');">
							<img src="img/thumb/photo-100x149--blank.png" alt="<?php echo $_SESSION['lang'] == "th" ? htmlspecialchars($value->name_th) : htmlspecialchars($value->name_en); ?>">
						</div>
						<div class="content">
							<h3 class="title">
								<?php echo $_SESSION['lang'] == "th" ? htmlspecialchars($value->name_th) : htmlspecialchars($value->name_en); ?>
							</h3>
							<p class="description">
								<?php echo $_SESSION['lang'] == "th" ? $value->description_th : $value->description_en; ?>
							</p>
						</div>
					</div>
				</div>
			<?php
}?>
			</div><!--row-->
		</div><!--container-->
	</div><!--service-wrapper-->


</div><!--section-body-->

<?php include("footer-nav.php"); ?>
<?php include("footer.php"); ?>

</div><!--page-->

<?php include("jsscript.php"); ?>

<!-- GetButton.io widget -->
<script type="text/javascript">
    (function () {
        var options = {
            facebook: "152337752266576",
            line: "//page.line.me/setandserve",
            call_to_action: "ส่งข้อความถึงเรา",
            button_color: "#E74339",
            position: "right",
            order: "line,facebook",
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
