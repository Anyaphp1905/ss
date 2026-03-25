<?php
include("config.php");

// ==========================================
// ส่วนที่ต้องแก้ไขสำหรับแต่ละงาน (SEO SETUP)
// ==========================================
$page_name = "จัดเลี้ยง Thai Fusion Set ระดับพรีเมียม 1,000 ท่าน พารากอน ฮอลล์";

$meta_description = "ผลงานจัดเลี้ยงสเกลใหญ่ 1,000 ท่าน ณ พารากอน ฮอลล์ โดย Set and Serve Catering บริการเสิร์ฟอาหารแบบ Individual Set เมนู Thai Fusion 4 คอร์ส (ฮาลาล) สุดหรูหราและประทับใจ";
$meta_keywords = "รับจัดเลี้ยง, จัดเลี้ยงค็อกเทล, Food Station, สถานีรถไฟหัวลำโพง, จัดเลี้ยงหัวลำโพง, Set and Serve Catering, อาหารจัดเลี้ยงนอกสถานที่";
$canonical_url = "https://www.setandservecatering.com/portfolio-paragon-hall-thai-fusion.php"; // เปลี่ยนเป็น URL ของหน้านี้จริงๆ
$og_image = "https://www.setandservecatering.com/img/thumb/portfolio/thai-set/1.jpg"; // รูปหน้าปกของงานนี้

// ข้อมูลสรุปของงาน
$event_type = "Thai Individual Set (Fusion)";
$event_location = "พารากอน ฮอลล์ (Paragon Hall)";
$event_guests = "1,000 ท่าน ";
$event_service = "อาหารเซตไทยฟิวชัน 4 คอร์ส (ฮาลาลทุกเมนู) เสิร์ฟรายบุคคล พร้อมเครื่องดื่มเต็มรูปแบบ";
?>
<!doctype html>
<html lang="th">

<head> 
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=no" />
<meta name="apple-mobile-web-app-capable" content="yes"/> 
<meta name="description" content="<?php echo $meta_description; ?>">
<meta name="keywords" content="<?php echo $meta_keywords; ?>">
<meta name="author" content="Set and Serve Catering">
<meta name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large"/>
<link rel="canonical" href="<?php echo $canonical_url; ?>" />

<!-- Open Graph Metadata -->
  <meta property="og:url" content="<?php echo $canonical_url; ?>">
  <meta property="og:type" content="article">
  <meta property="og:title" content="<?php echo $page_name; ?> - Set & Serve">
  <meta property="og:description" content="<?php echo $meta_description; ?>">
  <meta property="og:image" content="<?php echo $og_image; ?>">
  
<title><?php echo $page_name; ?> | Set & Serve Catering</title>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M7JNJ3S3');</script>
<!-- End Google Tag Manager -->

<!-- Schema for Event/Article -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "<?php echo $page_name; ?>",
  "image": "<?php echo $og_image; ?>",
  "author": {
    "@type": "Organization",
    "name": "Set and Serve Catering"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Set and Serve Catering",
    "logo": {
      "@type": "ImageObject",
      "url": "https://www.setandservecatering.com/img/logo.png"
    }
  },
  "description": "<?php echo $meta_description; ?>"
}
</script>
<!-- End Schema -->

<?php include("css.php"); ?>
 
<style>
/* Custom Styles เฉพาะหน้านี้ (เพิ่มจาก global.css) */
.event-summary-box {
    background: #1a1a1a;
    border-radius: 12px;
    padding: 30px;
    margin-top: -60px; /* ดึงขึ้นไปทับ Hero banner เล็กน้อย */
    position: relative;
    z-index: 10;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    border: 1px solid rgba(212, 175, 55, 0.2);
}
.summary-item {
    margin-bottom: 15px;
    font-family: 'Prompt', sans-serif;
    color: #fff;
    font-size: 16px;
}
.summary-item strong {
    color: var(--color-gold);
    display: block;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 5px;
}
.story-content {
    font-family: 'Sarabun', sans-serif;
    color: #e0e0e0;
    font-size: 18px;
    line-height: 1.8;
}
.story-content h2, .story-content h3 {
    font-family: 'Prompt', sans-serif;
    color: var(--color-gold);
    margin-top: 30px;
    margin-bottom: 15px;
}
.cta-box {
    background: linear-gradient(45deg, #111 0%, #222 100%);
    border: 1px solid var(--color-gold);
    border-radius: 16px;
    padding: 40px;
    text-align: center;
    margin-top: 50px;
}
</style>
</head>
 
<body> 
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M7JNJ3S3"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div class="preload"></div>
 
<div class="page wow fadeIn"> 

<!-- Header -->
<header class="header">
	<div class="container">
		<div class="row align-items-center nav-pc"> 
			<div class="col-12">
				<div class="header-group d-none d-lg-block">
				    <?php include("langnav.php"); ?>
				</div>
			</div>
			<div class="col-12">
				<div class="navbar-main align-items-center">
					<?php include("navbar-main.php"); ?>                                                    
				</div>
			</div>
		</div>

		<div class="row align-items-center nav-mobile">
			<div class="col-5">
				<div class="header-group">
					<div class="lang">
					    <a href="#" id="lang-en2">EN</a> 
						<a href="#" id="lang-th2">TH</a>
					</div>
				</div>
			</div>
			<div class="col-2">
				<div class="navbar-brand"><a href="index.php"><img src="img/logo.png" alt="set and serve"></a></div>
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
	</div>
</header>

<!-- Hero Section (รูปภาพหน้าปก) -->
<div class="hero-section" style="position: relative; color: #ffffff; background-image: url('<?php echo $og_image; ?>'); background-size: cover; background-position: center; height: 500px; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.6);"></div> <!-- Overlay ดำกันหน้ามืด -->
    <div class="container position-relative text-center" style="z-index: 2;">
        <h1 style="color: #ffffff; font-family: 'Prompt', sans-serif; font-size: 42px; font-weight: 600; text-shadow: 0 4px 10px rgba(0,0,0,0.8); line-height: 1.3;">
            อลังการงานจัดเลี้ยง Thai Fusion Individual Set ระดับพรีเมียม รองรับแขก 1,000 ท่าน ณ พารากอน ฮอลล์
        </h1>
    </div>
</div>

<!-- เนื้อหาหลักของงาน -->
<div class="section-body p-0" style="background-color: #0a0a0a; padding-bottom: 60px !important;">
	<div class="container">
        
        <div class="row">
            <!-- Sidebar: Event Summary -->
            <div class="col-lg-4 wow fadeInUp">
                <div class="event-summary-box">
                    <h3 style="font-family: 'Prompt', sans-serif; color: #fff; font-size: 22px; margin-bottom: 25px; border-bottom: 1px solid #333; padding-bottom: 15px;">สรุปข้อมูลงาน</h3>
                    
                    <div class="summary-item">
                        <strong>📌 ประเภทงาน (Event)</strong>
                        <?php echo $event_type; ?>
                    </div>
                    <div class="summary-item">
                        <strong>📍 สถานที่ (Location)</strong>
                        <?php echo $event_location; ?>
                    </div>
                    <div class="summary-item">
                        <strong>👥 ผู้ร่วมงาน (Guests)</strong>
                        <?php echo $event_guests; ?>
                    </div>
                    <div class="summary-item">
                        <strong>🍽️ บริการ (Service)</strong>
                        <?php echo $event_service; ?>
                    </div>

                    <!-- ปุ่มแชร์ลงโซเชียล (ช่วยเพิ่ม Traffic) -->
                    <div class="mt-4 pt-3" style="border-top: 1px solid #333;">
                        <span style="color: #888; font-size: 14px; margin-right: 10px;">แชร์ผลงานนี้:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($canonical_url); ?>" target="_blank" style="color: #1877F2; font-size: 20px; margin-right: 10px;"><i class="fab fa-facebook-square"></i> FB</a>
                        <a href="https://social-plugins.line.me/lineit/share?url=<?php echo urlencode($canonical_url); ?>" target="_blank" style="color: #00B900; font-size: 20px;"><i class="fab fa-line"></i> LINE</a>
                    </div>
                </div>
            </div>

            <!-- Main Content: Storytelling -->
            <div class="col-lg-8 pt-5 pt-lg-4 pl-lg-5 wow fadeIn" data-wow-delay="0.2s">
                <div class="story-content">
                    <!-- ========================================== -->
                    <!-- เล่าเรื่องราวของงาน (เปลี่ยน Text ได้เลยตามใจชอบ) -->
                    <!-- ========================================== -->
                    <h2>ที่สุดแห่งความหรูหรา งานจัดเลี้ยงสเกลยักษ์ ณ พารากอน ฮอลล์</h2>
                    <p>Set and Serve Catering ตอกย้ำความเป็นมืออาชีพด้วยการเนรมิตงานจัดเลี้ยงสเกลใหญ่ ณ พารากอน ฮอลล์ ชั้น 5 เพื่อรองรับแขกผู้มีเกียรติกว่า 1,000 ท่าน รูปแบบงานถูกออกแบบมาเพื่อมอบประสบการณ์ที่เหนือระดับผ่านการเสิร์ฟอาหารแบบรายบุคคล (Individual Set) โดยเราใส่ใจในทุกรายละเอียดความสวยงามและภาพลักษณ์ที่ดูหรูหรา ตั้งแต่การจัดเตรียมแก้ว Goblet และอุปกรณ์ภาชนะครบทั้ง 1,000 ชุด ไปจนถึงการจัดวางการ์ดเมนูอาหารบนโต๊ะทุกที่นั่ง</p>
                    
                    <h3>รังสรรค์เมนู Thai Fusion 4 คอร์ส (Halal 100%)</h3>
                    <p>โจทย์สำคัญของงานนี้คือการนำเสนอเมนูอาหารไทยฟิวชันที่ทุกคนทานได้ โดยทุกเมนูผ่านการรับรองมาตรฐานฮาลาล (Halal) ทีมเชฟของเราได้พิถีพิถันในการออกแบบรสชาติให้มีความกลมกล่อม ไม่เผ็ดจัด พร้อมยกระดับการตกแต่งจานให้สวยงามดูแพง ประกอบด้วย:</p>

                    <ul>
                        <li><strong>Appetizer:</strong>เปิดต่อมรับรสด้วยอาหารว่างไทยประยุกต์ ได้แก่ ม้าฮ่อ, สะเต๊ะไก่, ปั้นขลิบนึ่งไส้ปลา และถุงทอง</li>
                        <li><strong>Soup:</strong>ต้มข่าไก่เห็ดฟาง หอมกลิ่นเครื่องสมุนไพรไทยและกะทิสด</li>
                        <li><strong>Main Course:</strong>เสิร์ฟความอร่อยแบบแพ็กคู่ด้วย สเต็กปลาแซลมอนซอสแกงเขียวหวาน และสเต็กไก่ซอสสามรส ทานคู่กับมันหวานและผักอาเซียน</li>
                        <li><strong>Dessert:</strong>ปิดท้ายความสดชื่นด้วย พานาคอตต้าบลูเบอร์รี่ และผลไม้ตามฤดูกาลเสียบไม้</li>
                    </ul>

                    <h3>บรรยากาศสง่างามด้วยธีมสีม่วง-แดง</h3>
                    <p>เพื่อเติมเต็มความสมบูรณ์แบบให้กับค่ำคืนพิเศษ ภายในฮอลล์ได้ถูกตกแต่งด้วยแจกันดอกไม้ถึง 125 แจกัน ในธีม "สีม่วงและสีแดง" ซึ่งสะท้อนความหรูหราและมีพลัง พร้อมจุดบริการเครื่องดื่มที่จัดเตรียมภาชนะอย่างพิถีพิถันสำหรับเสิร์ฟ Red Punch และเครื่องดื่มยอดนิยม สร้างความประทับใจไม่รู้ลืมให้แก่ผู้ร่วมงานทุกคน</p>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- รูปภาพ Gallery (ใส่รูปภาพของงานนี้ลงไป) -->
        <!-- ========================================== -->
        <div class="row mt-5 pt-4">
            <div class="col-12">
                <h3 style="font-family: 'Prompt', sans-serif; color: var(--color-gold); font-size: 28px; text-align: center; margin-bottom: 30px;">ประมวลภาพบรรยากาศงาน</h3>
            </div>
            
            <div class="col-12">
                <div class="modern-gallery wow fadeIn">
                    <?php
// เปลี่ยนรายชื่อไฟล์รูปภาพให้เป็นของงานนั้นๆ (ข้อควรระวัง: อย่าลืมตั้งชื่อไฟล์ภาพสื่อความหมายเพื่อ SEO)
$event_images = [
    "img/thumb/portfolio/thai-set/1.jpg",
    "img/thumb/portfolio/thai-set/5.jpg",
    "img/thumb/portfolio/thai-set/2.jpg",
    "img/thumb/portfolio/thai-set/3.jpg",
    "img/thumb/portfolio/thai-set/4.jpg",
    "img/thumb/portfolio/thai-set/6.jpg",
    "img/thumb/portfolio/thai-set/7.jpg",
    "img/thumb/portfolio/thai-set/8.jpg",
    "img/thumb/portfolio/thai-set/9.jpg"


];

foreach ($event_images as $index => $img_src) {
    $delay = ($index % 3) * 0.1;
    echo '
                            <a href="' . $img_src . '" data-fancybox="event-gallery" class="modern-gallery-item wow fadeInUp" data-wow-delay="' . $delay . 's">
                                <img src="' . $img_src . '" loading="lazy" alt="ภาพบรรยากาศ ' . $page_name . '">
                            </a>';
}
?>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- Call To Action (ชักชวนให้เขาจ้างเรา) -->
        <!-- ========================================== -->
        <div class="row">
            <div class="col-12">
                <div class="cta-box wow fadeInUp">
                    <h3 style="font-family: 'Prompt', sans-serif; color: #fff; font-size: 28px; margin-bottom: 15px;">กำลังมองหาทีมงานจัดเลี้ยงมืออาชีพสำหรับงานของคุณอยู่ใช่ไหม?</h3>
                    <p style="font-family: 'Sarabun', sans-serif; color: #ccc; font-size: 18px; margin-bottom: 30px;">
                        สร้างความประทับใจไม่รู้ลืมให้แขกคนสำคัญของคุณด้วยบริการอาหารรสเลิศระดับโรงแรม จาก Set & Serve Catering<br>
                        เรารับจัดเลี้ยงนอกสถานที่ทุกรูปแบบ พร้อมให้คำปรึกษาฟรี!
                    </p>
                    
                    <!-- ลิงก์ทำ Internal Link กลับไปยังหน้า Service หลัก (ส่งพลัง SEO) -->
                    <a href="portfolio-buffet.php" class="btn btn-outline-white" style="border-color: var(--color-gold); color: var(--color-gold); margin-right: 15px; margin-bottom: 10px;">
                        <span>ดูแพ็กเกจอาหาร</span>
                    </a>
                    
                    <!-- ลิงก์ติดต่อ -->
                    <a href="https://lin.ee/OuiOoWs" target="_blank" class="btn" style="background-color: #00B900; color: #fff; margin-bottom: 10px;">
                        <span><i class="fab fa-line"></i> คุยกับทีมงานผ่าน LINE</span>
                    </a>
                </div>
            </div>
        </div>

	</div><!--container-->
</div><!--section-body-->

<?php include("footer-nav.php"); ?>
<?php include("footer.php"); ?>
 
</div><!--page-->
 
<?php include("jsscript.php"); ?>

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
