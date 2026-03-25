<?php
include("config.php");

// ==========================================
// ส่วนที่ต้องแก้ไขสำหรับแต่ละงาน (SEO SETUP)
// ==========================================
$page_name = "รับจัดงานแต่ง Thai Individual Set ณ The Halls Bangkok | อาหารเซตไทย 5 คอร์ส";

$meta_description = "รับจัดงานแต่งครบวงจร ณ The Halls Bangkok บริการอาหารเซตไทย 5 คอร์ส (Thai Individual Set) เสิร์ฟรายบุคคล จัดเลี้ยงงานแต่ง พิธีเช้า งานฉลองมงคลสมรส อาหารงานแต่ง จัดเลี้ยงนอกสถานที่";
$meta_keywords = "รับจัดงานแต่ง, จัดงานแต่ง, งานแต่งงาน, จัดเลี้ยงงานแต่ง, อาหารงานแต่ง, บุฟเฟต์งานแต่ง, จัดเลี้ยงนอกสถานที่, งานแต่งในโรงแรม, The Halls Bangkok, งานฉลองมงคลสมรส, พิธีเช้าแต่งงาน, อาหารเซตงานแต่ง, Thai Individual Set, จัดเลี้ยงรายบุคคล, เมนูไทยงานแต่ง, wedding catering, งานแต่งราคาถูก, จัดงานแต่งครบวงจร";
$canonical_url = "https://www.setandservecatering.com/portfolio-wedding-thai-set-the-halls-bangkok.php"; // เปลี่ยนเป็น URL ของหน้านี้จริงๆ
$og_image = "https://www.setandservecatering.com/img/thumb/portfolio/wedding/the-hall-bangkok/1.jpg"; // รูปหน้าปกของงานนี้

// ข้อมูลสรุปของงาน
$event_type = "งานฉลองมงคลสมรส (Wedding Party)";
$event_location = "The Halls Bangkok";
$event_guests = "200 ท่าน";
$event_service = "บริการอาหารเซตไทย 5 คอร์ส (Thai Individual Set) เสิร์ฟรายบุคคล";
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
  "description": "<?php echo $meta_description; ?>",
  "about": {
    "@type": "Event",
    "name": "งานฉลองมงคลสมรส รูปแบบอาหารเซตไทย 5 คอร์ส (Wedding Thai Individual Set)",
    "description": "<?php echo $meta_description; ?>",
    "image": "<?php echo $og_image; ?>",
    "startDate": "2023-12-09T11:30:00+07:00",
    "endDate": "2023-12-09T14:00:00+07:00",
    "eventStatus": "https://schema.org/EventScheduled",
    "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
    "location": {
      "@type": "Place",
      "name": "Naga Hall 1, The Halls Bangkok",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Bangkok",
        "addressCountry": "TH"
      }
    },
    "organizer": {
      "@type": "Organization",
      "name": "Set and Serve Catering",
      "url": "https://www.setandservecatering.com"
    }
  }
}
</script>
<!-- End Schema -->

<?php include("css.php"); ?>

<!-- Font Awesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 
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

/* Fancybox Custom Styles - แก้ไขปัญหาลูกศรปิดและ icon */
.fancybox-slide {
    padding: 44px 0;
}

.fancybox-navigation .fancybox-button {
    background: rgba(0, 0, 0, 0.6) !important;
    border: none !important;
    color: #fff !important;
    width: 44px !important;
    height: 44px !important;
    border-radius: 50% !important;
    opacity: 0.8 !important;
    transition: all 0.3s ease !important;
    font-size: 18px !important;
}

.fancybox-navigation .fancybox-button:hover {
    background: rgba(212, 175, 55, 0.8) !important;
    opacity: 1 !important;
}

.fancybox-button--arrow_right {
    right: 44px !important;
}

.fancybox-button--arrow_right::before {
    content: '❯' !important;
    font-weight: bold !important;
}

.fancybox-button--arrow_left {
    left: 44px !important;
}

.fancybox-button--arrow_left::before {
    content: '❮' !important;
    font-weight: bold !important;
}

.fancybox-button--close {
    background: rgba(212, 175, 55, 0.8) !important;
    color: #000 !important;
    border-radius: 50% !important;
    width: 40px !important;
    height: 40px !important;
    top: 20px !important;
    right: 20px !important;
    font-size: 16px !important;
}

.fancybox-button--close::before {
    content: '×' !important;
    font-weight: bold !important;
}

.fancybox-button--close:hover {
    background: #d4af37 !important;
}

.fancybox-infobar {
    background: rgba(0, 0, 0, 0.8) !important;
    color: #fff !important;
    border-radius: 20px !important;
    padding: 5px 15px !important;
    font-size: 14px !important;
}

/* ซ่อนปุ่มที่ไม่ต้องการและป้องกันปุ่มซ้ำ */
.fancybox-button--zoom,
.fancybox-button--slideshow,
.fancybox-button--thumbs,
.fancybox-button--fullscreen,
.fancybox-button--download {
    display: none !important;
}

/* ซ่อนปุ่มปิดเดิมที่อาจถูกสร้างขึ้นมาใหม่ */
.fancybox-content .fancybox-button--close,
.fancybox-slide .fancybox-button--close:not(:first-of-type) {
    display: none !important;
}

/* แสดงเฉพาะปุ่มปิดหลัก */
.fancybox-button--close:first-of-type {
    display: block !important;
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
            <?php echo $page_name; ?>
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
                    <h2>งานวิวาห์สุดเอ็กซ์คลูซีฟ พร้อมบริการเหนือระดับ ณ The Halls Bangkok</h2>
                    <p>Set and Serve Catering ขอร่วมเป็นส่วนหนึ่งในการสร้างความทรงจำอันงดงามในงานฉลองมงคลสมรส ณ Naga Hall 1, The Halls Bangkok งานนี้ออกแบบมาเพื่อรองรับแขกคนสำคัญกว่า 130 ท่าน โดยทางเราได้รับความไว้วางใจให้ดูแลมื้ออาหารมงคลในรูปแบบการจัดเลี้ยงแบบรายบุคคล (Individual Set) ที่เน้นความพิถีพิถัน สวยงาม และการบริการที่ดูแลแขกทุกท่านอย่างใกล้ชิดถึงโต๊ะอาหาร</p>
                
                    <h3>พิถีพิถันกับเมนูอาหารไทย 5 คอร์สสุดพิเศษ (Pork-Free Menu)</h3>
                    <p>เพื่อตอบโจทย์ความต้องการของคู่บ่าวสาวและแขกผู้ร่วมงาน ทีมเชฟของเราได้รังสรรค์เมนูอาหารไทย 5 คอร์สสุดพิเศษ โดยเป็นเมนูที่ปราศจากเนื้อหมู (No Pork) ทั้งหมด และจัดเสิร์ฟในภาชนะที่สวยงามตามความต้องการของบ่าวสาว ประกอบด้วย</p>

                    <ul>
                        <li><strong>Appetizer:</strong>รียกน้ำย่อยด้วยของว่างมงคลอย่าง ปอเปี๊ยะทอด และ ถุงทอง</li>
                        <li><strong>Salad:</strong>ยำสามมะ เสิร์ฟพร้อมหอยเชลล์ฮอกไกโด เนื้อปู ผักพื้นบ้าน ราดด้วยซอสเสาวรสและซอสพริกมะนาว</li>
                        <li><strong>Soup:</strong>ซดน้ำซุปรสกลมกล่อมกับ แกงนอกหม้อ เนื้อปลาสลิด ไก่ฉีก และกุ้ง</li>
                        <li><strong>Main Course:</strong>ฉู่ฉี่ปูปลากะพงรสจัดจ้าน เสิร์ฟพร้อมข้าวหอมมะลิหุงน้ำดอกอัญชันสีสวยงาม</li>
                        <li><strong>Desserts:</strong>ปิดท้ายความหวานด้วย ลอดช่องน้ำกะทิอบควันเทียนหอมกรุ่น</li>
                    </ul>

                    <h3>ความใส่ใจในพิธีการและรายละเอียดของงานแต่ง</h3>
                    <p>นอกจากรสชาติอาหารที่สมบูรณ์แบบ เรายังให้ความสำคัญกับลำดับพิธีการของงานแต่งงาน โดยจัดเตรียมแชมเปญสำหรับแขกทุกท่านเพื่อร่วมดื่มอวยพร (Toast) พร้อมกันก่อนช่วงเวลาสปีชบนเวที และหลังจากพิธีตัดเค้กแต่งงาน ทีมพนักงานของเราพร้อมบริการเดินเสิร์ฟคัพเค้กของบ่าวสาวให้กับแขกถึงโต๊ะทุกท่าน นอกจากนี้ยังมีการจัดทำป้ายเมนูแผ่นยาวที่ออกแบบพิเศษโดยใส่โลโก้ของคู่บ่าวสาว สะท้อนให้เห็นถึงความใส่ใจในทุกรายละเอียดเพื่อวันที่ดีที่สุดของคุณ</p>
                   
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
    "img/thumb/portfolio/wedding/the-hall-bangkok/1.jpg",
    "img/thumb/portfolio/wedding/the-hall-bangkok/2.jpg",
    "img/thumb/portfolio/wedding/the-hall-bangkok/3.jpg",
    "img/thumb/portfolio/wedding/the-hall-bangkok/4.jpg",
    "img/thumb/portfolio/wedding/the-hall-bangkok/5.jpg",
    "img/thumb/portfolio/wedding/the-hall-bangkok/6.jpg",
    "img/thumb/portfolio/wedding/the-hall-bangkok/7.jpg",
    "img/thumb/portfolio/wedding/the-hall-bangkok/8.jpg",
    "img/thumb/portfolio/wedding/the-hall-bangkok/9.jpg"
];

foreach ($event_images as $index => $img_src) {
    $delay = ($index % 3) * 0.1;
    echo '<a href="' . $img_src . '" 
           data-fancybox="event-gallery" 
           data-caption="ภาพบรรยากาศ ' . $page_name . ' - ภาพที่ ' . ($index + 1) . '"
           class="modern-gallery-item wow fadeInUp" 
           data-wow-delay="' . $delay . 's"
           data-options=\'{"infobar": true, "buttons": ["close"]}\'>
            <img src="' . $img_src . '" loading="lazy" alt="ภาพบรรยากาศ ' . $page_name . ' - ภาพที่ ' . ($index + 1) . '">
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
                    <a href="index.php" class="btn btn-outline-white" style="border-color: var(--color-gold); color: var(--color-gold); margin-right: 15px; margin-bottom: 10px;">
                        <span>ดูแพ็กเกจงานเลี้ยง</span>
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

<!-- Fix Fancybox Duplicate Buttons -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // แก้ไขปัญหาปุ่มปิดซ้ำใน Fancybox
    Fancybox.bind('[data-fancybox="event-gallery"]', {
        // ซ่อนปุ่มที่ไม่ต้องการ
        buttons: ["close"],
        infobar: true,
        
        // หลังจาก Fancybox โหลดเสร็จ
        afterLoad: function(instance, slide) {
            // ลบปุ่มปิดที่ซ้ำกัน
            setTimeout(function() {
                const closeButtons = document.querySelectorAll('.fancybox-button--close');
                if (closeButtons.length > 1) {
                    // ซ่อนปุ่มปิดทั้งหมดยกเว้นตัวแรก
                    for (let i = 1; i < closeButtons.length; i++) {
                        closeButtons[i].style.display = 'none';
                    }
                }
            }, 100);
        }
    });
});
</script>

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
