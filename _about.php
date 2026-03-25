<?php
include("config.php");

// Setup
$page_name = "about-us";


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
	<div id="demo-1" data-zs-src='["img/thumb/banner-1200x820--2.jpg"]' data-zs-overlay="dots"></div>
	 
    <div class="banner-caption">
    	<div class="inner">
			<h2 class="wow zoomIn fsize-120" data-wow-duration="3s">About US</h2>
		</div>
	</div>
</div><!--section-banner-->

<div class="section  has-line-gold p-0" s>
 	<div class="about-article has-line-gold" >
 		<div class="background wow fadeIn" style="background: url(img/thumb/photo-1200x800--6.jpg); background-size:cover;" ></div>
 		<div class="container">
 			<p class="m-0 wow fadeInUp" data-wow-delay="0.1s">
 				<span class="f-fongnam">Set <span class="darkgold">&</span> Serve Catering</span> 
 			</p>
 			<p class="m-0 wow fadeInUp" data-wow-delay="0.3s">
			 <?php if($_SESSION['lang']=="th"){ ?>
				เพราะกองทัพต้องเดินด้วยท้อง หนึ่งองค์ประกอบที่นับเป็นส่วนสำคัญในทุกการจัดงานในโอกาสพิเศษคงหนีไม่พ้นอาหารรสเยี่ยมที่จะช่วยให้การจัดงานเป็นไปอย่างราบรื่น แต่ความยุ่งยากในการจัดเตรียมอาหารรวมถึงจัดการสถานที่อาจทำให้คุณเป็นกังวล หากคุณกำลังมองหาผู้ช่วยที่จะแบ่งเบาความวุ่นวายในงานจัดเลี้ยง Set & Serve Catering พร้อมเสิร์ฟความสุขให้คุณในทุกโอกาส ไม่ว่าจะเป็นงานแต่งงาน งานเลี้ยงพระ ทำบุญขึ้นบ้านใหม่ งานเปิดตัวสินค้า ประชุมสัมมนา รวมไปถึง Lunch Box และ Snack Box สำหรับงานอีเว้นท์ งานมงคล และงานอวมงคลต่างๆ ด้วยเมนูเลิศรสจากเชฟมาตรฐานระดับโรงแรม 5 ดาว และทีมงานมากประสบการณ์ผู้เชี่ยวชาญในงานจัดเลี้ยงนอกสถานที่ พร้อมตอบโจทย์ให้ทุกงานเลี้ยงของคุณเป็นไปอย่างราบรื่น
				<br/><br/>
Set & Serve Catering คัดสรรหลากหลายเมนูทั้งไทยและเทศไว้คอยให้บริการในลักษณะต่างๆ เพื่อเนรมิตทุกมื้อพิเศษและงานจัดเลี้ยงให้สมบูรณ์ ไม่ว่าจะเป็นอาหารไทยรสจัดจ้านมีเอกลักษณ์ รังสรรค์จากวัตถุดิบชั้นดีตามตำรับไทยแท้กว่าร้อยเมนู อย่างเป็ดอบยอดผัดเนื้อนุ่ม มัสมั่นน่องไก่รสชาติถึงเครื่อง แกงคั่วสับปะรดหอยแมลงภู่ที่คัดหอยแมลงภู่สดอย่างดีมาปรุงอย่างพิถีพิถัน ไปจนถึงเมนูง่ายๆอย่างน้ำพริกกะปิพร้อมผักสดเข้าชุด หรือจะเลือกอาหารเมนูนานาชาติมาตรฐานระดับโรงแรม 5 ดาวจากเชฟมากประสบการณ์ของ Set & Serve Catering ที่ปรุงด้วยวัตถุดิบระดับนำเข้าระดับพรีเมียม พร้อมฟู๊ดสไตลิ่งชั้นเยี่ยม เพื่อรังสรรค์เมนูอาหารหลากหลายรูปแบบให้ตรงกับทุกความต้องการของคุณ ไม่ว่าจะเมนูบุฟเฟต์ หรือ คอกเทล ที่ไม่เพียงรสชาติอร่อยลิ้น แต่ยังเป็นอาหารตาที่ช่วยประดับประดาให้งานเลี้ยง งานปาร์ตี้ และงานอีเวนท์ของคุณดูเก๋ไก๋ หรูหรา เราเสิร์ฟเมนูคอกเทลเอเชียนฟิวชั่น คอกเทลแบบไทยๆ ไปจนถึง westurn canapes ทั้งร้อนและเย็นมากกว่า 100 ชนิด คัดสรรวัตถุดิบอย่างดี ปรุงและตบแต่งเป็นชิ้นพอดีคำ พร้อมบริการสุดพิเศษที่จะช่วยแบ่งเบาการจัดงานเลี้ยงของคุณให้ง่ายกว่าที่เคย ไม่ว่าจะงานแต่งงานหรู งานแถลงข่าวหรือเปิดตัวสินค้าที่ต้องรองรับสื่อมวลชนหรือแขกเป็นจำนวนมาก Set & Serve Catering ก็เอาอยู่
<br/><br/>
นอกจากนี้ Set & Serve Catering ยังอาสาช่วยคุณแบ่งเบาภาระในงานจัดเลี้ยง ประชุมสัมมนา งานแต่งงาน งานเปิดตัวสินค้า รวมถึงการจัดแสดงนิทรรศการต่างๆ ด้วยชุดอาหารกล่อง เบนโตะ ชุดอาหารเช้า ที่มีเมนูให้เลือกมากกว่า60เมนู รองรับมื้ออาหารได้ตั้งแต่มื้อเช้า มื้อกลางวัน มื้อเย็น ไปจนถึงของว่างพักเบรคในรูปแบบของ Snack Box ให้บริการเค้ก เบเกอรี่ พัฟฟ์ พาย โรล แซนวิช และของว่างที่มีให้คุณเลือกมากกว่า 60 ชนิดที่อบกันสดๆจากครัวของเราโดยเชฟมากฝีมือ ทำใหม่ใส่ใจทุกออเดอร์ เพื่อสร้างความประทับใจให้แขกคนพิเศษของคุณ หรือหากใครใช้เวลากักตัวอยู่ที่บ้านในช่วง Covid-19 ต้องการจะสั่งอาหารกล่องไปทาน ไม่ว่าจะเป็นเมนูอาหารเช้าง่ายๆอย่างข้าวต้มปลาบะเต็ง หรือมื้อเที่ยงเมนูไทยๆอย่างแกงส้มไหลบัวกุ้งเสิร์ฟพร้อมข้าวสวยร้อนๆ เรามีบริการส่งความอร่อยล้นกล่องดิลิเวอรี่ให้ถึงบ้าน
<br/><br/>
Set & Serve Catering มีเมนูไอศครีมโฮมเมดหลากรสชาติ คัดสรรวัตถุดิบจากธรรมชาติ ไม่ผสมแป้งหรือสารปรุงแต่ง เพื่อให้ได้ไอศครีมโฮมเมดที่อร่อยเต็มรสผลไม้ ไม่ว่าจะเป็นไอศครีมเชอร์เบ็ต ซอร์เบต์ หรือไอศครีมเบสนม พร้อมไอศครีมผลไม้ตามฤดูกาลและท็อปปิ้ง ไม่ว่าจะเป็นไอศครีมข้าวเหนียวมะม่วง หรือไอศครีมมะม่วงซอร์เบต์ที่เสิร์ฟคู่พริกเกลือหรือท็อปปิ้งน้ำปลาหวาน ให้เลือกมากกว่า50รสชาติ
<br/><br/>
นอกจากนี้ Set & Serve Catering ยังมีบริการ Outside Catering จากทีมงานและเชฟมากประสบการณ์ ด้วยอุปกรณ์ระดับมาตรฐานโรงแรมห้าดาว พร้อมด้วยเมนูจากวัตถุดิบชั้นเลิศ ให้ซุ้มอาหารและการจัดเลี้ยงนอกสถานที่ของคุณไม่ใช่เรื่องยากอีกต่อไป พร้อมบริการเสิร์ฟเครื่องดื่มหลากหลายชนิดสำหรับงานเลี้ยงทั่วไปและงานประชุมสัมมนา ไม่ว่าจะเป็นชา กาแฟ น้ำผลไม้หลากชนิด อิตาเลียนโซดา ไปจนถึงเครื่องดื่มประเภท mocktail ต่างๆ รวมถึงบริการเสิร์ฟเครื่องดื่มแอลกอล์ฮอลล์ เหล้า Wine Cocktail จากบาร์เทนเดอร์มืออาชีพ เพียงคุณไว้วางใจเรา

             <?php }else{ ?>
				Need someone to tame the chaos of an event? Set & Serve Catering takes the burden of food and drinks off your hands with our professional team and delicious dishes.
<br/><br/>
Whether you are organizing a wedding, a religious ceremony, a ceremony for a new home, a product launch or a seminar, Set & Serve Catering can help make your event run smoothly.
<br/><br/>
For social events, celebrations and memorials we also offer lunch boxes and snack boxes.
<br/><br/>
Set & Serve Catering guarantees five-star hospitality excellence for your event. Our team of experienced and skillful professionals offers solutions to each catering need, no matter what size and what type of event.

			 
			 <?php } ?>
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
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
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
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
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
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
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
  
 
</body>
</html>