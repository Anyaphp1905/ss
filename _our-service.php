<?php
include("config.php");

// Setup
$page_name = "our-service";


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
	<div id="demo-1" data-zs-src='["img/thumb/banner-1200x820--4.jpg"]' data-zs-overlay="dots"></div>
	 
    <div class="banner-caption">
    	<div class="inner">
			<h2 class="wow zoomIn fsize-120" data-wow-duration="3s">Our Services</h2>
		</div>
	</div>
</div><!--section-banner-->

<div class="section section-body has-line-gold p-0">
	<div class="section-title">
		<div class="container">
			<h2 class="wow fadeIn">Our Services</h2>
		</div><!--container-->
	</div><!--section-title-->

	


 	
 	

	 <div class="service-article has-line-gold">
 		<div class="background wow fadeIn" style="background-image: url(img/thumb/banner-1200x820--7.jpg);"></div>
 		<div class="container">
 			<p class="m-0 wow fadeInUp" data-wow-delay="0.1s">
 				<span class="f-fongnam">Set <span class="darkgold"> Menu</span></span> 
 			</p>
 			<p class="m-0 wow fadeInUp" data-wow-delay="0.3s">
			 <?php if($_SESSION['lang']=="th"){ ?>
			
			เซ็ทอาหารหลากสัญชาติให้คุณได้เลือกจานโปรดในชุดอาหารทั้งเมนูคาวหวานและเครื่องดื่ม ออกแบบชุดอาหารเพื่อต้อนรับและให้บริการ มอบประสบการณ์ระดับเอ็กคลูซีฟให้แก่แขกคนพิเศษภายในงานของคุณ และเนรมิตให้งานจัดเลี้ยงของคุณอิ่มอร่อยและน่าประทับใจด้วยเมนูพิเศษระดับซิกเนเจอร์จากวัตถุดิบชั้นยอด หรือจะจัดเป็นโต๊ะสำหรับจัดเลี้ยงให้แขกจำนวนมาก เราก็มีบริการรองรับทุกความต้องการของคุณ
			
             <?php }else{ ?>
				Organizing a successful party can be a REAL headache! Any host
who is planning an event at home or the office, throwing a party or simply out
to impress guests with superb dining and service, should consider our Set & Serve Catering Service
as a catering solution. Our catering team offers custom menus tailored to the needs of each event
that range from traditional Thai dishes to  Thai fusion delicacies and scrumptious western favorites.
						 
			 <?php } ?>
			</p>
 		</div><!--container-->
 	</div><!--service-article-->

	 <div class="about-wrapper has-line-gold" >
	 
 		<div class="container">
			
 			<div class="row">
 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-about wow fadeInUp" data-wow-delay="0.1s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/setmenu-01.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
 							</div>
 						</div>

 						<div class="card-body">
 							

 							 <div class="inner">
 								
 								<p>THAI SET MENU
								 <br>
								 <?php if($_SESSION['lang']=="th"){ ?>
								 เนรมิตเซ็ตเมนูอาหารไทยรสจัดจ้าน ปรุงถึงเครื่องตามตำหรับไทย มีให้เลือกหลากหลาย พร้อมเมนูของหวานขนมไทยและน้ำสมุนไพรเป็นเครื่องดื่มเข้าชุดกัน
								 <?php }else{ ?>
									Flavorful, colorful & authentically Thai<br>
Our set menu includes Thailand’s most beloved dishes from each region, from mouthwatering desserts to herbal drinks to world-famous favorites.
				
				                 <?php } ?>


                                </p>

								<div class="inner-bg"></div>
 							</div> 
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->
 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-about wow fadeInUp" data-wow-delay="0.2s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/setmenu-02.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
 							</div>
 						</div>

 						<div class="card-body">
 							

 							 <div class="inner">
								<p>WESTERN SET MENU
								<br>
								 <?php if($_SESSION['lang']=="th"){ ?>
									เซ็ตอาหารนานาชาติกว่า 100 เมนูทั้งตะวันตกและเอเชี่ยนฟิวชั่นหลากหลายรูปแบบ พร้อมเมนูขนมหวานจากเชฟมาตรฐานระดับโรงแรม 5 ดาว
		 <?php }else{ ?>
			A modern selection of over 100 dishes<br>
Our expert 5-star hotel chef chef recreates international favorites spanning the globe, East-West fusion dishes as well as delectable desserts.
				                 <?php } ?>
								</p>


								<div class="inner-bg"></div>
 							</div>
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->
 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-about wow fadeInUp" data-wow-delay="0.3s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/setmenu-03.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
 							</div>
 						</div>

 						<div class="card-body">
 							

 						 <div class="inner">
 								
								<p>CHINESE SET MENU

								<br>
								 <?php if($_SESSION['lang']=="th"){ ?>
						
									เซ็ทเมนูอาหารจีนหลากหลายรูปแบบ ที่จะเนรมิตโต๊ะจีนของคุณให้มีแต่เมนูอร่อยระดับภัตตาคาร
			 <?php }else{ ?>
				Stunning traditional Chinese delicacies<br>
Set & Serve honors Chinese culture with its bevy of special traditional delicacies, from snacks to main dishes, for an elevated dining experience.

				
				                 <?php } ?>
								</p>

								<div class="inner-bg"></div>
 							</div> 
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->
	
 				
 			</div><!--row-->
 		</div><!--container-->
		
 	</div><!--service-wrapper-->

	 <div class="service-article has-line-gold">
 		<div class="background wow fadeIn" style="background-image: url(img/thumb/photo-1200x530--1.jpg);"></div>
 		<div class="container">
 			<p class="m-0 wow fadeInUp" data-wow-delay="0.1s">
 				<span class="f-fongnam">Set <span class="darkgold">&</span> Serve</span> “เราเป็นผู้ช่วยในการทำให้ปาร์ตี้ หรืองานเลี้ยงของคุณ
 			</p>
 			<p class="m-0 wow fadeInUp" data-wow-delay="0.3s">
				กลายเป็นงานเลี้ยงที่สมบูรณ์แบบ ด้วยบริการสุดแสนพิเศษที่จะทำให้คุณประทับใจ”
			</p>
 		</div><!--container-->
 	</div><!--service-article-->

	


 	<div class="service-wrapper has-line-gold">
 		<div class="container">
 			<div class="row">
 				<div class="col-sm-6 col-lg-4">
 					<div class="service-card-new wow fadeInUp" data-wow-delay="0.1s">
 						<div class="image-wrapper">
 							<img src="img/thumb/photo-800x1195--1.jpg" alt="BUFFET">
 						</div>
 						<div class="content">
 							<h3 class="title">BUFFET</h3>
 							<p class="description">
 							<?php if($_SESSION['lang']=="th"){ ?>
							
							บริการอาหารแบบบุฟเฟต์ที่มีรายการอาหารให้คุณเลือกจัดสรรได้ตามชอบใจกว่า 100 เมนูทั้งเมนูไทยและนานาชาติ เพื่อให้บริการแขกตั้งแต่หลักสิบไปจนถึงหลักร้อยท่าน เหมาะกับงานเลี้ยงทุกรูปแบบ ให้แขกคนพิเศษของท่านได้เลือกอร่อยกับเมนูโปรดอย่างจุใจ

							 
							<?php }else{ ?>
								Make your beloved guests feel special with over 100 favorite dishes from Thailand and across the globe. Tailor your selection to your guests' needs, whether there are a dozen or several hundred guests.
							 
							<?php } ?>
							</p>
 						</div>
 					</div>
 				</div><!--col-sm-6 col-lg-4-->
 				<div class="col-sm-6 col-lg-4">
 					<div class="service-card-new wow fadeInUp" data-wow-delay="0.2s">
 						<div class="image-wrapper">
 							<img src="img/thumb/photo-800x1195--2.jpg" alt="SET MENU">
 						</div>
 						<div class="content">
 							<h3 class="title">SET MENU</h3>
 							<p class="description">
 							<?php if($_SESSION['lang']=="th"){ ?>
							
							เซ็ทอาหารหลากสัญชาติสำหรับให้บริการแขกคนพิเศษ ให้คุณได้เลือกจานโปรดในชุดอาหารทั้งเมนูคาวหวานพร้อมเครื่องดื่ม ออกแบบชุดอาหารต้อนรับแขกภายในงานของคุณได้ด้วยตัวเอง เนรมิตให้งานจัดเลี้ยงของคุณอิ่มอร่อยและน่าประทับใจ

								
							<?php }else{ ?>
								Tailor a progression of delicious offerings, selected specially for honored guests. A set menu of desserts, drinks, entrees, appetizers and more will be offered to your cherished guests - a sure way to impress!
							 
							<?php } ?>
							</p>
 						</div>
 					</div>
 				</div><!--col-sm-6 col-lg-4-->
 				<div class="col-sm-6 col-lg-4">
 					<div class="service-card-new wow fadeInUp" data-wow-delay="0.3s">
 						<div class="image-wrapper">
 							<img src="img/thumb/photo-800x1195--3.jpg" alt="COCKTAIL">
 						</div>
 						<div class="content">
 							<h3 class="title">COCKTAIL</h3>
 							<p class="description">
 							<?php if($_SESSION['lang']=="th"){ ?>
							
							ไม่เพียงรสชาติอร่อยลิ้น แต่เมนูคอกเทลจาก SET & SERVE ยังช่วยประดับประดางานจัดเลี้ยงของคุณให้ดูเก๋ไก๋ หรูหรา น่าประทับใจ พร้อมเมนูอาหารให้เลือกมากกว่า 100 ชนิด ไม่ว่าจะเป็นเมนูคานาเป้แบบตะวันตก เอเชียนฟิวชั่นรสเยี่ยม คอกเทลไทยชิ้นพอดีคำ ไปจนถึงของหวานนานาชนิดจากเชฟของหวานมากฝีมือ

							 
							<?php }else{ ?>
								Presentation is key for cocktail events. Set & Serve's bite-sized creations pack a visual punch. Scrumptious Western canapes, unforgettable Asian fusion hors d'oeuvres, delightful Thai snacks and chef-designed desserts add glamor to your event.
							 
							<?php } ?>
							</p>
 						</div>
 					</div>
 				</div><!--col-sm-6 col-lg-4-->

 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-service wow fadeInUp" data-wow-delay="0.1s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/photo-800x1195--4.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
 							</div>
 						</div>

 						<div class="card-body">
 							<h2 class="before-hover">FOOD STALL</h2>

 							<div class="inner">
 								<h2>FOOD STALL</h2>
								 <p>
								 <?php if($_SESSION['lang']=="th"){ ?>
 								
								 เปลี่ยนบรรยากาศงานปาร์ตี้ของคุณให้สนุกสนานกว่าที่เคยด้วยซุ้มอาหารที่มีเชฟมาโชว์ลีลาในการรังสรรค์อาหารจานโปรดให้ได้ทานกันสดๆ พร้อมกิมมิกสนุกๆที่จะทำให้แขกผู้มาร่วมงานได้รับประสบการณ์การให้บริการที่เยี่ยมยอดจากทีมงานมากประสบการณ์ของเรา

								 
								 <?php }else{ ?>
									Add energy and engagement to your event with food stalls. Guests can observe their dishes prepared fresh by our chefs. Each stall has its own delightful gimmick, conjured by experienced and well-trained Set & Serve employees.
								 <?php } ?>
								 </p>
								<div class="inner-bg"></div>
 							</div>
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->

 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-service wow fadeInUp" data-wow-delay="0.2s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/about-02.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
 							</div>
 						</div>

 						<div class="card-body">
 							<h2 class="before-hover">COFFEE BREAK</h2>

 							<div class="inner">
 								<h2>COFFEE BREAK</h2>
								 <p>
								 <?php if($_SESSION['lang']=="th"){ ?>
 								
								 เติมเต็มงานจัดเลี้ยงและประชุมสัมมนารวมถึงงานมงคลและอวมงคล ด้วยชุดของว่างพักเบรคที่อัพแน่นด้วยคุณภาพ ทั้งเมนู แซนวิช พัฟพ์ พาย โรล และเบเกอรี่ที่คุณเลือกได้เองจากกว่า 60 เมนู อบสดใหม่ทุกวันด้วยสูตรจากเชฟขนมหวานประสบการณ์ระดับโรงแรม 5 ดาว พร้อมเครื่องดื่มเข้าชุดคอยให้บริการแขกผู้มาร่วมงานทั้งในรูปแบบคอกเทลเบรคและแบบจัดชุดเป็นกล่อง Snack Box

								 
								 <?php }else{ ?>
									Over 60 freshly-baked confections from our 5-star hotel dessert expert are sure to delight your guests. Perfect for seminars, parties, ceremonies and memorials, participants and guests can enjoy a variety of delicious sandwiches, puffs, pies, rolls and baked snacks alongside drinks. Barista service is also available for our Cocktail Break version.
								 
								 <?php } ?>
								 </p>
								<div class="inner-bg"></div>
 							</div>
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->

 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-service wow fadeInUp" data-wow-delay="0.3s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/photo-800x1195--6.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
 							</div>
 						</div>

 						<div class="card-body">
 							<h2 class="before-hover">HIGH TEA</h2>

 							<div class="inner">
 								<h2>HIGH TEA</h2>
								 <p>
								 <?php if($_SESSION['lang']=="th"){ ?>
 								
								 เนรมิตปาร์ตี้น้ำชายามบ่ายให้หรูหราด้วยชุดน้ำชาพร้อมของหวานสไตล์ฝรั่งเศสไปจนถึงเบเกอรี่อบใหม่ๆ ที่คุณเลือกจัดเซ็ตได้เอง สร้างบรรยากาศที่น่าประทับใจให้งานเลี้ยงภายในของคุณ

								 
								 <?php }else{ ?>
									Inspired by glamorous afternoon parties, our High Tea format comprises a traditional tea service along with your own choice of French desserts and fresh-baked finger foods. It’s a dazzling experience for your guests!
								 
								 <?php } ?>
								 </p>
								<div class="inner-bg"></div> 
 							</div>
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->

 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-service wow fadeInUp" data-wow-delay="0.1s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/photo-800x1195--7.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
 							</div>
 						</div>

 						<div class="card-body">
 							<h2 class="before-hover">SNACK BOX</h2>

 							<div class="inner">
 								<h2>SNACK BOX</h2>
								 <p>
								 <?php if($_SESSION['lang']=="th"){ ?>
 								
								 บริการความสะดวกและอร่อยสำหรับชุดของว่างพักเบรคแบบบรรจุกล่องที่คัดสรรเบเกอรี่ แซนวิช พัพฟ์ พาย และโรลหลากรสชาติจากกว่า 60 เมนู อบใหม่ทุกวันดัวยสูตรจากเชฟขนมหวานประสบการระดับโรงแรม 5 ดาว ที่จะเติมเต็มงานจัดเลี้ยง ประชุมสัมมนา เปิดตัวสินค้า หรือกิจกรรมนอกสถานที่ของคุณให้สมบูรณ์
								 
								 <?php }else{ ?>
									A perfect final touch for parties, seminars, product launches or outdoor locations! Set & Serve’s curated selection of over 60 sandwiches, puffs, pies, rolls and confections are baked fresh each day using our 5-star hotel chef’s own recipes.
								 <?php } ?>
								 </p>
								<div class="inner-bg"></div> 
 							</div>
 						</div><!--card-body-->
 					</div><!--card-service-->
 				</div><!--col-sm-6 col-lg-4-->

 				<div class="col-sm-6 col-lg-4">
 					<div class="card card-service wow fadeInUp" data-wow-delay="0.2s">
 						<div class="card-photo">
 							<div class="photo" style="background-image: url(img/thumb/photo-800x1195--8.jpg);">
 								<img src="img/thumb/photo-100x149--blank.png" alt="">
 							</div>
 						</div>

 						<div class="card-body">
 							<h2 class="before-hover">LUNCH BOX</h2>

 							<div class="inner">
 								<h2>LUNCH BOX</h2>
								 <p>
								 <?php if($_SESSION['lang']=="th"){ ?>
 								
								 ไม่ว่าจะเป็นมื้อเช้า เที่ยง หรือเย็น SET & SERVE ก็เอาอยู่ ด้วยเมนูอาหารกล่องที่หลากหลาย คัดสรรวัตถุดิบชั้นดี อิ่มคุณภาพเต็มกล่องในทุกมื้อ พร้อมบริการส่งถึงบ้าน ไม่ว่าจะเป็นอาหารกล่องเพื่อการประชุมสัมมนา งานจัดเลี้ยง หรือสั่งมาทานที่บ้าน

								 
								 <?php }else{ ?>
									Set & Serve ensures its tasty, satisfying delivered meals are of the highest quality by using only the best ingredients. A variety of dishes are available for seminars, parties, or even for at-home deliveries.
								 
								 <?php } ?>		
								 </p>
								 <div class="inner-bg"></div>
 							</div>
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