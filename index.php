<?php
include("config.php");
include("_admn/inc/SCDatabaseOperation.php");
require_once("certifications-data.php");
require_once("portfolio-showcase-data.php");
require_once("_admn/inc/model/client.php");
$db = getDatabaseOperation();
$arr = $db->read("client", "", "id DESC", "", "");
$arrObj = $arr;

// ==========================================
// ส่วนที่ต้องแก้ไขสำหรับ index page (SEO SETUP)
// ==========================================
$page_name = t(
  'รับจัดเลี้ยงนอกสถานที่ บุฟเฟ่ต์ โต๊ะจีน เซ็ตเมนู',
  'Outdoor Catering Buffet, Chinese Banquet, Set Menus'
);

$meta_description = t(
  'บริการรับจัดเลี้ยงนอกสถานที่ บุฟเฟต์ โต๊ะจีน ค็อกเทล อาหารรสเลิศมาตรฐานโรงแรม พร้อมบริการรับจัดงานดูแลสถานที่และการตกแต่งครบจบในที่เดียว โดย Set and Serve Catering',
  'Full-service outdoor catering with buffet, Chinese banquet, cocktails, and premium hotel-standard cuisine, including event setup and decoration by Set and Serve Catering.'
);
$meta_keywords = t(
  'รับจัดเลี้ยงนอกสถานที่, แคทเทอริ่งกรุงเทพ, บุฟเฟ่ต์, โต๊ะจีน, ค็อกเทล, เซ็ตเมนู, อาหารกล่อง, snack box, จัดเลี้ยงงานแต่ง, จัดเลี้ยงองค์กร',
  'outdoor catering bangkok, catering service thailand, buffet catering, chinese banquet catering, cocktail catering, set menu catering, snack box, wedding catering, corporate catering, luxury catering'
);

$current_lang = $lang ?? 'th';
$is_english = $current_lang === 'en';
$canonical_url = $is_english ? 'https://www.setandservecatering.com/?lang=en' : 'https://www.setandservecatering.com/';
$alternate_th_url = 'https://www.setandservecatering.com/?lang=th';
$alternate_en_url = 'https://www.setandservecatering.com/?lang=en';
$og_locale = $is_english ? 'en_US' : 'th_TH';
$meta_language = $is_english ? 'en' : 'th';
$twitter_title = $page_name . ' | Set & Serve Catering';
$twitter_description = $meta_description;
$og_image = "https://www.setandservecatering.com/img/thumb/1920x1080x5.webp";
$home_portfolio_items = array_values(array_filter(get_portfolio_showcase_items(), static function ($item) {
  return !empty($item['show_home']);
}));

$hero_certifications = array();
foreach (get_certifications_data() as $certification) {
  $certification['href'] = 'certifications.php#' . $certification['id'];
  $hero_certifications[] = $certification;
}

$certifications_kicker = t('มาตรฐานระดับสากล', 'International Standards');
$hero_certifications_heading = t('มาตรฐานรับรองระดับสากล', 'Certified global standards');
$certifications_section_heading = t('มาตรฐานการรับรองสากล', 'International Certifications');
$certifications_description = t(
  'เราได้รับการรับรองมาตรฐานด้านความปลอดภัยอาหารและการจัดงานอย่างยั่งยืน เพื่อสร้างความมั่นใจในทุกงานจัดเลี้ยง',
  'We are certified in international food safety and sustainable event standards to build confidence in every catering experience.'
);
$hero_certifications_cta = t('ดูมาตรฐานทั้งหมด', 'View All');
$certification_card_cta = t('ดูรายละเอียด', 'Learn More');
$certifications_page_cta = t('ดูรายละเอียดมาตรฐานการรับรอง', 'View Certification Details');

function render_certification_cards(array $certifications, string $site_path, array $options = array()): void
{
  $article_class = $options['articleClass'] ?? '';
  $icon_wrap_class = $options['iconWrapClass'] ?? 'flex h-24 w-24 items-center justify-center overflow-hidden rounded-full bg-white shadow-lg transition-transform duration-500 group-hover:scale-110';
  $icon_class = $options['iconClass'] ?? 'h-12 w-12 max-h-12 max-w-12 object-contain';
  $title_class = $options['titleClass'] ?? 'mt-5 text-xl font-semibold text-white';
  $description_class = $options['descriptionClass'] ?? 'mt-3 text-sm leading-relaxed text-white/70';
  $cta_wrapper_class = $options['ctaWrapperClass'] ?? 'mt-8 pt-6 text-center';
  $cta_class = $options['ctaClass'] ?? 'inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-yellow-400 transition-all duration-500 group-hover:translate-x-2 group-hover:text-yellow-300';
  $cta_label = $options['ctaLabel'] ?? '';
  $default_href = $options['defaultHref'] ?? ($site_path . 'certifications.php');
  $cta_aria_prefix = $options['ctaAriaPrefix'] ?? t('ดูรายละเอียดมาตรฐาน', 'View certification details for');
  $delay_start = $options['delayStart'] ?? null;
  $delay_step = $options['delayStep'] ?? 0.1;

  foreach ($certifications as $index => $certification) {
    $delay_attr = '';
    if ($delay_start !== null) {
      $delay_attr = ' data-wow-delay="' . htmlspecialchars(number_format($delay_start + ($index * $delay_step), 1), ENT_QUOTES, 'UTF-8') . 's"';
    }
    $certification_href = $certification['href'] ?? $default_href;
    if (strpos($certification_href, 'http') !== 0) {
      $certification_href = $site_path . ltrim($certification_href, '/');
    }
    $cta_aria_label = trim($cta_aria_prefix . ' ' . ($certification['title'] ?? ''));

    echo '<article class="' . htmlspecialchars($article_class, ENT_QUOTES, 'UTF-8') . '"' . $delay_attr . '>';
    echo '<div class="flex h-full flex-col">';
    echo '<div class="flex justify-center">';
    echo '<div class="' . htmlspecialchars($icon_wrap_class, ENT_QUOTES, 'UTF-8') . '">';
    echo '<img src="' . htmlspecialchars($certification['logo'], ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($certification['title'], ENT_QUOTES, 'UTF-8') . ' certification" class="' . htmlspecialchars($icon_class, ENT_QUOTES, 'UTF-8') . '" width="48" height="48" loading="lazy">';
    echo '</div>';
    echo '</div>';
    echo '<div class="mt-8 text-center">';
    echo '<h3 class="' . htmlspecialchars($title_class, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($certification['title'], ENT_QUOTES, 'UTF-8') . '</h3>';
    echo '<p class="' . htmlspecialchars($description_class, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($certification['description'], ENT_QUOTES, 'UTF-8') . '</p>';
    echo '</div>';
    echo '<div class="' . htmlspecialchars($cta_wrapper_class, ENT_QUOTES, 'UTF-8') . '">';
    echo '<a href="' . htmlspecialchars($certification_href, ENT_QUOTES, 'UTF-8') . '" class="' . htmlspecialchars($cta_class, ENT_QUOTES, 'UTF-8') . '" aria-label="' . htmlspecialchars($cta_aria_label, ENT_QUOTES, 'UTF-8') . '">';
    echo '<span>' . htmlspecialchars($cta_label, ENT_QUOTES, 'UTF-8') . '</span>';
    echo '<span aria-hidden="true">&rarr;</span>';
    echo '</a>';
    echo '</div>';
    echo '</div>';
    echo '</article>';
  }
}

function build_client_logo_placeholder(string $client_name): string
{
  $label = trim($client_name) !== '' ? $client_name : 'CLIENT';
  $label = mb_substr($label, 0, 24);

  $compact_label = $label;
  if (mb_strlen($label) > 10 || strpos($label, ' ') !== false) {
    $parts = preg_split('/\s+/', $label);
    $initials = '';
    foreach ($parts as $part) {
      $part = trim((string) $part);
      if ($part === '') {
        continue;
      }
      $initials .= mb_substr($part, 0, 1);
      if (mb_strlen($initials) >= 3) {
        break;
      }
    }
    $compact_label = $initials !== '' ? mb_strtoupper($initials) : mb_strtoupper(mb_substr($label, 0, 3));
  }

  $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="220" height="220" viewBox="0 0 220 220">'
    . '<defs><radialGradient id="g" cx="32%" cy="20%" r="78%"><stop offset="0%" stop-color="#1f2430"/><stop offset="100%" stop-color="#0f131a"/></radialGradient></defs>'
    . '<circle cx="110" cy="110" r="106" fill="url(#g)"/>'
    . '<circle cx="110" cy="110" r="104" fill="none" stroke="#3b4252" stroke-width="2"/>'
    . '<text x="110" y="116" text-anchor="middle" dominant-baseline="middle" fill="#f8fafc" font-size="44" font-family="Arial, sans-serif" font-weight="700" letter-spacing="1.4">'
    . htmlspecialchars($compact_label, ENT_QUOTES, 'UTF-8')
    . '</text></svg>';

  return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

function resolve_client_logo_src(string $image_path, string $site_path, string $client_name = ''): string
{
  $normalized_path = trim(str_replace('\\', '/', $image_path));
  $brand_fallbacks = array(
    'pandora' => $site_path . 'img/thumb/logo-pandora.png',
    'paragon hall' => $site_path . 'img/thumb/logo-siam-paragon.png',
  );

  $normalized_name = strtolower(trim($client_name));
  if ($normalized_path === '') {
    foreach ($brand_fallbacks as $keyword => $fallback_src) {
      if ($normalized_name !== '' && strpos($normalized_name, $keyword) !== false) {
        return $fallback_src;
      }
    }

    return build_client_logo_placeholder($client_name);
  }

  if (preg_match('#^https?://#i', $normalized_path) === 1) {
    return $normalized_path;
  }

  $normalized_path = ltrim($normalized_path, '/');
  if (strpos($normalized_path, 'data/') !== 0) {
    $normalized_path = 'data/' . $normalized_path;
  }

  $local_file_path = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized_path);
  if (is_file($local_file_path)) {
    return $site_path . $normalized_path;
  }

  foreach ($brand_fallbacks as $keyword => $fallback_src) {
    if ($normalized_name !== '' && strpos($normalized_name, $keyword) !== false) {
      return $fallback_src;
    }
  }

  return build_client_logo_placeholder($client_name);
}
?>
<!doctype html>
<html lang="<?php echo htmlspecialchars($_SESSION['lang'] ?? 'th', ENT_QUOTES, 'UTF-8'); ?>">

<head> 
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=no" />
<meta name="apple-mobile-web-app-capable" content="yes"/> 
<meta name="description" content="<?php echo htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="language" content="<?php echo $meta_language; ?>">
<meta name="author" content="Set and Serve Catering">
<meta name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large"/>
<link rel="canonical" href="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>" />
<link rel="alternate" href="<?php echo $alternate_th_url; ?>" hreflang="th" />
<link rel="alternate" href="<?php echo $alternate_en_url; ?>" hreflang="en" />
<link rel="alternate" href="<?php echo $alternate_th_url; ?>" hreflang="x-default" />

<!-- Open Graph Metadata -->
  <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Set and Serve Catering">
  <meta property="og:locale" content="<?php echo $og_locale; ?>">
  <meta property="og:locale:alternate" content="<?php echo $is_english ? 'th_TH' : 'en_US'; ?>">
  <meta property="og:title" content="<?php echo htmlspecialchars($twitter_title, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:image" content="<?php echo htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8'); ?>">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($twitter_title, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($twitter_description, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:image" content="<?php echo htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8'); ?>">
  
<title><?php echo htmlspecialchars($page_name, ENT_QUOTES, 'UTF-8'); ?> | Set & Serve Catering</title>

<!-- Schema for Catering Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CateringService",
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
  "inLanguage": "<?php echo $meta_language; ?>",
  "name": "Set and Serve Catering",
  "url": "<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>",
  "telephone": "02-120-4564",
  "priceRange": "฿฿฿-฿฿฿฿",
  "servesCuisine": ["Thai", "Chinese", "International"],
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "<?php echo t('51, 51/1 ซอยศูนย์วิจัย 8 แขวงบางกะปิ เขตห้วยขวาง', '51, 51/1 Soi Soonvijai 8, Bangkapi, Huai Khwang'); ?>",
    "addressLocality": "<?php echo t('กรุงเทพมหานคร', 'Bangkok'); ?>",
    "addressRegion": "<?php echo t('กรุงเทพมหานคร', 'Bangkok'); ?>",
    "postalCode": "10310",
    "addressCountry": "TH"
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
      "opens": "08:00",
      "closes": "18:00"
    }
  ]
}
</script>
<!-- End Schema -->

<?php include("css.php"); ?>
 
<style>
/* Custom Styles เฉพาะหน้านี้ (เพิ่มจาก global.css) */
.hero-content {
    position: relative;
    z-index: 2;
}
.hero-main-title {
  max-width: 18ch;
  margin: 0 0 0.55rem;
  font-size: clamp(3rem, 5vw, 4.6rem);
  line-height: 1.15;
  letter-spacing: 0;
  word-spacing: 0.02em;
  text-wrap: balance;
}
.hero-main-subtext {
  margin: 0 0 0.78rem;
  font-size: clamp(1rem, 1.15vw, 1.1rem);
  line-height: 1.85;
  text-wrap: pretty;
}
.section-quote .quote h2 {
  color: #fff;
  font-family: 'Sarabun', sans-serif;
  font-size: clamp(2rem, 3.6vw, 3.4rem);
  line-height: 1.18;
  font-weight: 700;
  letter-spacing: 0.01em;
  text-shadow: 0 12px 30px rgba(0, 0, 0, 0.48);
  margin: 0 0 1rem;
}
html[lang="th"] .hero-main-title {
  line-height: 1.2;
  letter-spacing: 0.005em;
  word-spacing: 0.08em;
}
html[lang="en"] .hero-main-title {
  line-height: 1.12;
  letter-spacing: 0.01em;
  word-spacing: 0.03em;
}
@media (max-width: 767px) {
  :root {
    --hero-kicker-size-mobile: 0.64rem;
    --hero-title-size-mobile: clamp(1.72rem, 7.5vw, 2.24rem);
    --hero-subtext-size-mobile: 0.9rem;
    --hero-button-size-mobile: 0.8rem;
    --index-title-size-mobile: clamp(1.4rem, 5.8vw, 1.85rem);
    --index-heading-size-mobile: clamp(1.28rem, 5.1vw, 1.55rem);
    --index-body-size-mobile: 0.95rem;
    --index-small-size-mobile: 0.82rem;
    --index-button-size-mobile: 0.86rem;
  }
  .hero-main-title {
    max-width: 13ch;
    margin-bottom: 0.55rem;
    font-size: var(--hero-title-size-mobile);
    line-height: 1.18;
    word-spacing: 0.04em;
  }
  html[lang="th"] .hero-main-title {
    line-height: 1.24;
  }
  .hero-slider #demo-1,
  .hero-slider .zs-enabled .zs-slideshow,
  .hero-slider .zs-enabled .zs-slides,
  .hero-slider .zs-enabled .zs-slide {
    height: 76vh;
    min-height: 640px;
    max-height: none;
  }
  .hero-mobile-overlay {
    background:
      linear-gradient(90deg, rgba(0, 0, 0, 0.82) 0%, rgba(0, 0, 0, 0.58) 44%, rgba(0, 0, 0, 0.12) 78%, rgba(0, 0, 0, 0.22) 100%),
      linear-gradient(180deg, rgba(0, 0, 0, 0.08) 0%, rgba(0, 0, 0, 0.18) 52%, rgba(0, 0, 0, 0.68) 100%);
  }
  .hero-video-toggle {
    right: 14px;
    bottom: 14px;
  }
  .hero-mobile-content {
    align-items: flex-end;
    padding: 84px 14px 22px;
  }
  .hero-mobile-panel {
    width: min(92vw, 520px);
    max-width: none;
    background: rgba(5, 9, 14, 0.56);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 1rem 1rem 0.95rem;
    backdrop-filter: blur(6px);
  }
  .hero-mobile-panel span.inline-flex {
    margin-bottom: 0.45rem;
    font-size: var(--hero-kicker-size-mobile);
    letter-spacing: 0.18em;
  }
  .hero-mobile-panel .hero-main-title {
    max-width: 11.5ch;
  }
  .hero-mobile-panel .hero-main-subtext {
    margin-bottom: 0.78rem;
    font-size: var(--hero-subtext-size-mobile);
    line-height: 1.55;
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  html {
    scroll-padding-top: 84px;
  }
  [id] {
    scroll-margin-top: 84px;
  }
  .hero-main-actions {
    margin-bottom: 0;
    gap: 0.65rem;
  }
  .hero-main-actions a {
    min-width: 132px;
    padding: 0.64rem 0.9rem;
    font-size: var(--hero-button-size-mobile);
  }
  .section-quote .quote h1 {
    font-size: var(--index-title-size-mobile) !important;
    line-height: 1.36 !important;
  }
  .section-quote .quote h2 {
    font-size: var(--index-title-size-mobile) !important;
    line-height: 1.28 !important;
    margin-bottom: 0.95rem;
  }
  .section-quote .quote {
    font-size: var(--index-body-size-mobile);
    line-height: 1.78;
  }
  .section-quote2 .welcome-text h2,
  .section-client-logos .section-title .title,
  .section-certifications--premium .cert-heading,
  .section-pslider .text-center h2[style],
  .yt-text h2 {
    font-size: var(--index-title-size-mobile) !important;
    line-height: 1.34 !important;
  }
  .section-client-logos .section-title p,
  .section-certifications--premium .cert-description,
  .cert-card__description,
  .ps-desc,
  .yt-text p,
  .section-pslider .text-center p[style],
  .foodmenu-info .info,
  .faq-item p,
  .ts-quote {
    font-size: var(--index-body-size-mobile) !important;
    line-height: 1.72 !important;
  }
  .cert-card__title,
  .ps-title,
  .section-food-menu .inner[style],
  .section-faq h2,
  .ts-title {
    font-size: var(--index-heading-size-mobile) !important;
    line-height: 1.34 !important;
  }
  .faq-item h3 {
    font-size: 1.02rem !important;
    line-height: 1.55 !important;
  }
  .ts-name {
    font-size: 1rem !important;
    line-height: 1.45 !important;
  }
  .section-quote2 .buttons2 .btn span,
  .logo-more-btn,
  .ps-btn,
  .yt-cta,
  .cert-section-cta,
  .ts-prev,
  .ts-next {
    font-size: var(--index-button-size-mobile) !important;
    line-height: 1.35;
  }
  .ps-tag,
  .yt-text .yt-label {
    font-size: var(--index-small-size-mobile) !important;
  }
  .section-quote {
    padding-top: 2.5rem;
    padding-bottom: 2.5rem;
  }
  .section-quote .quote {
    margin-bottom: 1.25rem;
  }
  .section-quote2 {
    padding-top: 2.75rem;
    padding-bottom: 2.75rem;
  }
  .section-quote2 .welcome-text h2 {
    margin-bottom: 1.15rem;
  }
  .section-client-logos {
    padding-top: 2.8rem;
    padding-bottom: 2.8rem;
  }
  .section-client-logos .section-title {
    margin-bottom: 1.2rem !important;
  }
  .section-certifications {
    padding-top: 2.8rem;
    padding-bottom: 2.8rem;
  }
  .section-pslider,
  .yt-section,
  #testimonials {
    padding-top: 2.8rem !important;
    padding-bottom: 2.8rem !important;
  }
  .section-faq {
    padding: 2.8rem 1rem;
  }
  .faq-item {
    margin-bottom: 1.05rem;
    padding-bottom: 0.85rem;
  }
  .ts-item {
    padding: 1.05rem;
  }
  .ts-controls {
    margin-top: 0.95rem;
  }
  .section-food-menu {
    padding: 2.3rem 1rem;
  }
  .foodmenu-info {
    padding-top: 1.15rem;
  }
  .foodmenu-info .info {
    margin-top: 0.7rem;
    border-radius: 10px;
  }
}
.cta-box {
    background: linear-gradient(45deg, #111 0%, #222 100%);
    border: 1px solid var(--color-gold);
    border-radius: 16px;
    padding: 40px;
    text-align: center;
    margin-top: 50px;
}

html {
  scroll-padding-top: 112px;
}
[id] {
  scroll-margin-top: 112px;
}
.hero-slider {
    position: relative;
    overflow: hidden;
}
.hero-mobile-overlay {
    background: linear-gradient(90deg, rgba(0, 0, 0, 0.88) 0%, rgba(0, 0, 0, 0.68) 34%, rgba(0, 0, 0, 0.24) 62%, rgba(0, 0, 0, 0.08) 100%);
}
.hero-main-title {
    display: -webkit-box;
    overflow: hidden;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}
.hero-main-subtext {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.hero-main-actions .hero-cta-primary {
    background: var(--ss-gold);
    color: #16181D;
    border: 1px solid var(--ss-gold);
}
.hero-main-actions .hero-cta-primary:hover {
    background: var(--ss-gold-hover);
    border-color: var(--ss-gold-hover);
}
.hero-line-label {
    border-left: 1px solid rgba(22,24,29,.28);
    padding-left: .55rem;
    font-size: .68rem;
    letter-spacing: .08em;
}
.catering-intro {
  background: #F2EFE9;
  padding: 56px 24px;
  color: #1A1D24;
}
.catering-intro__copy {
  max-width: 820px;
  margin: 0 auto;
}
.catering-intro__kicker {
  margin: 0 0 8px;
  color: #C59B27;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: .12em;
  text-transform: uppercase;
}
.catering-intro h2 {
  margin: 0 0 18px;
  font-size: clamp(28px, 4vw, 42px);
  line-height: 1.25;
  color: #1A1D24;
}
.catering-intro ul {
  display: grid;
  gap: 8px;
  margin: 0 0 24px;
  padding-left: 20px;
  color: #5A606E;
  line-height: 1.65;
}
.catering-intro__cta {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  min-height: 48px;
  border-radius: 999px;
  background: #C59B27;
  color: #16181D;
  padding: 12px 18px;
  font-weight: 700;
  text-decoration: none;
}
.catering-intro__cta:hover {
  background: #B0881E;
  color: #16181D;
  text-decoration: none;
}
.catering-intro__cta span {
  border-left: 1px solid rgba(22,24,29,.28);
  padding-left: 12px;
  font-size: 12px;
}
.hero-main-actions .hero-cta-secondary {
    background: rgba(255,255,255,.10);
    color: #fff;
    border: 1px solid rgba(255,255,255,.40);
}
.hero-slider #demo-1.hero-video-stage {
    position: relative;
    height: min(calc(100vh - 110px), 760px);
    min-height: 520px;
    max-height: 820px;
    overflow: hidden;
}
.hero-background-video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}
.hero-video-toggle {
    position: absolute;
    right: 24px;
    bottom: 24px;
    z-index: 30;
    width: 44px;
    height: 44px;
    border: 1px solid rgba(255,255,255,.55);
    border-radius: 999px;
    background: rgba(0,0,0,.58);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .08em;
}
.hero-video-toggle:focus-visible {
    outline: 2px solid #d4af37;
    outline-offset: 3px;
}
.hero-slider .zs-enabled .zs-slideshow,
.hero-slider .zs-enabled .zs-slides,
.hero-slider .zs-enabled .zs-slide {
    position: relative;
    height: min(calc(100vh - 110px), 760px);
    min-height: 520px;
    max-height: 820px;
    background-position: center center;
    background-size: cover;
}
.hero-slider__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,.45) 0%, rgba(0,0,0,.75) 65%, rgba(0,0,0,.9) 100%);
    pointer-events: none;
    z-index: 1;
}
.hero-slider__content {
    position: absolute;
    inset: 0;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 110px 24px 48px;
}
.hero-slider__copy {
    max-width: 720px;
    width: min(100%, 720px);
    color: #fff;
    background: rgba(0, 0, 0, 0.42);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 28px;
    padding: 2rem 2.2rem;
    box-shadow: 0 30px 70px rgba(0,0,0,0.35);
    backdrop-filter: blur(12px);
}
.hero-slider__copy .eyebrow {
    display: inline-flex;
    margin-bottom: 1rem;
    color: #f9e7a3;
    letter-spacing: .26em;
    text-transform: uppercase;
    font-size: .88rem;
    font-weight: 700;
}
.hero-slider__copy h1 {
    margin: 0 0 1rem;
    font-size: clamp(2.2rem, 5vw, 4.2rem);
    line-height: 1.1;
    letter-spacing: .02em;
    text-transform: unset;
    text-shadow: 0 20px 40px rgba(0,0,0,0.35);
    white-space: normal;
    word-break: break-word;
    overflow-wrap: anywhere;
}
.hero-slider__copy p {
    margin: 0 0 1.75rem;
    max-width: 100%;
    color: rgba(255,255,255,.94);
    font-size: clamp(1rem, 1.05vw, 1.05rem);
    line-height: 1.85;
    word-break: break-word;
    overflow-wrap: anywhere;
}
.hero-slider__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 2rem;
}
.hero-slider__btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 170px;
    width: auto;
    padding: 0.95rem 1.65rem;
    border-radius: 999px;
    font-weight: 700;
    text-decoration: none;
    transition: transform .25s ease, box-shadow .25s ease, background .25s ease, color .25s ease;
}

@media (max-width: 991px) {
    .hero-slider__content {
        padding: 70px 16px 32px;
    }
    .hero-slider__copy {
        padding: 1.75rem 1.75rem;
    }
    .hero-slider__copy h1 {
        font-size: clamp(2.2rem, 8vw, 3rem);
        line-height: 1.1;
    }
    .hero-slider__copy p {
        font-size: 1rem;
        line-height: 1.8;
    }
}

@media (max-width: 576px) {
    .hero-slider__copy h1 {
        font-size: clamp(1.8rem, 10vw, 2.6rem);
    }
    .hero-slider__copy p {
        font-size: 0.95rem;
    }
    .nav-mobile .navbar-brand img,
    .navbar-brand img {
        width: 60px;
        max-width: 100%;
        height: auto;
    }
}
.hero-slider__btn:hover {
    transform: translateY(-1px);
}
.hero-slider__btn--primary {
    background: #d4af37;
    color: #000;
    border: 1px solid #d4af37;
}
.hero-slider__btn--secondary {
    background: rgba(255,255,255,.12);
    color: #fff;
    border: 1px solid rgba(255,255,255,.35);
}
.hero-slider__stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1rem;
    margin-top: 2rem;
}
.hero-slider__stat {
    background: rgba(0,0,0,.45);
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 20px;
    padding: 22px 24px;
}
.hero-slider__stat strong {
    display: block;
    color: #fff;
    font-size: 2rem;
    line-height: 1;
    margin-bottom: .4rem;
}
.hero-slider__stat span {
    display: block;
    color: rgba(255,255,255,.76);
    font-size: .98rem;
    line-height: 1.6;
}
.section-client-logos {
    background: var(--ss-ivory);
    color: var(--ss-text);
    overflow: hidden;
}
.section-client-logos .section-title .title {
    color: var(--ss-text);
}
.section-client-logos .section-title p {
    color: var(--ss-muted);
    font-size: 18px;
    max-width: 760px;
    margin: 0 auto;
}
.client-logo-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
}
.client-logo-grid .logo-slide {
    flex: 0 1 calc((100% - 60px) / 6);
}
.client-logo-grid .client-logo-extra {
    display: none;
}
.client-logo-grid.is-expanded .client-logo-extra {
    display: flex;
}
.logo-more-wrap {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}
.logo-more-btn {
    cursor: pointer;
}
.logo-slider {
    position: relative;
    overflow: hidden;
    padding: 1.5rem 0 2rem;
}
.logo-track {
    display: flex;
    gap: 1rem;
    align-items: center;
    animation: logo-scroll 25s linear infinite;
    min-width: 100%;
    padding: 0 1.5rem;
}
.client-logo-grid .logo-slide {
    width: 100%;
    min-width: 0;
    height: 118px;
    padding: .65rem;
    border-radius: 8px;
    background: #fff;
    border: 1px solid rgba(22,24,29,.10);
    box-shadow: 0 8px 22px rgba(22,24,29,.06);
}
.logo-slide {
    flex: 0 0 auto;
  width: clamp(112px, 10vw, 148px);
  height: clamp(112px, 10vw, 148px);
  min-width: 112px;
  padding: 0.7rem;
  position: relative;
  background: radial-gradient(circle at 30% 20%, rgba(255,255,255,.14), rgba(255,255,255,.05) 65%);
  border: 1px solid rgba(255,255,255,.16);
  border-radius: 999px;
  overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
  transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}
.logo-slide:hover {
  transform: translateY(-2px);
  border-color: rgba(212, 175, 55, 0.45);
  box-shadow: 0 14px 28px rgba(0, 0, 0, 0.32);
}
.logo-slide img {
  position: relative;
  z-index: 1;
}
.logo-media {
  width: 94%;
  height: 94%;
  border-radius: 999px;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  z-index: 1;
}
.logo-media img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  object-position: center;
}
@keyframes logo-scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
@media (max-width: 991px) {
    .client-logo-grid .logo-slide {
        flex-basis: calc((100% - 36px) / 4);
    }
    .client-logo-grid:not(.is-expanded) .logo-slide:nth-child(n+13) {
        display: none;
    }
}
@media (max-width: 600px) {
    .client-logo-grid {
        gap: 8px;
    }
    .client-logo-grid .logo-slide {
        flex-basis: calc((100% - 16px) / 3);
        height: 92px;
    }
    .client-logo-grid:not(.is-expanded) .logo-slide:nth-child(n+10) {
        display: none;
    }
}
@media (max-width: 900px) {
    .logo-track {
        animation: none;
        flex-wrap: wrap;
        justify-content: center;
        padding: 0 1rem;
    }
    .logo-slide {
        flex: 1 1 calc(50% - 1rem);
        width: auto;
        height: auto;
        aspect-ratio: 1 / 1;
        min-width: 120px;
    }
}
@media (max-width: 600px) {
  .logo-track {
    animation: none;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    justify-content: stretch;
    gap: 0.55rem;
    padding: 0 0.75rem;
  }
  .logo-slide {
    flex: 1 1 auto;
    min-width: 0;
    width: 100%;
    aspect-ratio: 1 / 1;
    padding: 0.7rem;
  }
  .logo-slide img {
    max-height: none;
  }
  .logo-track .logo-slide:nth-child(n+5) {
    display: none;
  }
  .logo-more-wrap {
    display: flex;
    justify-content: center;
    margin-top: 0.75rem;
  }
  .logo-more-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 140px;
    padding: 0.75rem 1.25rem;
    border-radius: 999px;
    border: 1px solid rgba(212, 175, 55, 0.5);
    background: rgba(212, 175, 55, 0.14);
    color: #f3d678;
    font-size: 0.86rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    text-decoration: none;
  }
  .logo-more-btn:hover {
    background: rgba(212, 175, 55, 0.24);
    color: #ffe8a2;
  }
  .logo-more-btn:focus-visible {
    outline: 2px solid #f3d678;
    outline-offset: 2px;
  }
}

@media (min-width: 601px) {
  .logo-more-wrap {
    display: none;
  }
}
@media (max-width: 1200px) {
    .hero-slider .zs-enabled .zs-slideshow,
    .hero-slider .zs-enabled .zs-slides,
    .hero-slider .zs-enabled .zs-slide {
        height: 72vh;
        min-height: 520px;
    }
    .hero-slider__content {
        padding: 90px 20px 32px;
    }
    .hero-slider__stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 991px) {
    .hero-slider .zs-enabled .zs-slideshow,
    .hero-slider .zs-enabled .zs-slides,
    .hero-slider .zs-enabled .zs-slide {
        height: 68vh;
        min-height: 460px;
    }
    .hero-slider__content {
        padding: 78px 18px 24px;
    }
    .hero-slider__copy {
        border-radius: 22px;
        padding: 1.8rem 1.8rem;
    }
    .hero-slider__copy h1 {
        font-size: clamp(2.4rem, 7vw, 3.8rem);
    }
    .hero-slider__stats {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 680px) {
    .hero-slider .zs-enabled .zs-slideshow,
    .hero-slider .zs-enabled .zs-slides,
    .hero-slider .zs-enabled .zs-slide {
        height: 62vh;
        min-height: 420px;
    }
    .hero-slider__content {
        padding: 52px 16px 22px;
        justify-content: center;
        align-items: flex-start;
    }
    .hero-slider__copy {
        width: 100%;
        max-width: 100%;
        padding: 1.6rem 1.4rem;
        border-radius: 18px;
    }
    .hero-slider__copy h1 {
        font-size: clamp(2.2rem, 9vw, 3.2rem);
    }
    .hero-slider__copy p {
        font-size: 0.98rem;
    }
    .hero-slider__btn {
        width: 100%;
        justify-content: center;
    }
}
@media (max-width: 520px) {
    .hero-slider .zs-enabled .zs-slideshow,
    .hero-slider .zs-enabled .zs-slides,
    .hero-slider .zs-enabled .zs-slide {
        height: auto;
        min-height: 380px;
        padding-bottom: 20px;
    }
    .hero-slider__content {
        position: relative;
        padding: 40px 14px 20px;
        justify-content: center;
        align-items: flex-start;
    }
    .hero-slider__copy {
        box-shadow: none;
        background: rgba(0,0,0,0.55);
    }
    .hero-slider__copy h1 {
        font-size: clamp(2rem, 10vw, 2.8rem);
    }
    .hero-slider__copy p {
        font-size: 0.95rem;
        line-height: 1.75;
    }
    .hero-slider__actions {
        flex-direction: column;
        gap: 0.85rem;
    }
    .hero-slider__stats {
        grid-template-columns: 1fr;
        gap: 0.85rem;
    }
}

@media (max-width: 420px) {
    .hero-slider .zs-enabled .zs-slideshow,
    .hero-slider .zs-enabled .zs-slides,
    .hero-slider .zs-enabled .zs-slide {
        min-height: 340px;
    }
    .hero-slider__content {
        padding: 30px 12px 18px;
    }
    .hero-slider__copy {
        padding: 1.25rem 1rem;
        border-radius: 16px;
    }
    .hero-slider__copy h1 {
        font-size: clamp(1.9rem, 13vw, 2.4rem);
    }
    .hero-slider__copy p {
        font-size: 0.9rem;
        line-height: 1.75;
    }
    .hero-slider__actions {
        gap: 0.75rem;
    }
    .hero-slider__btn {
        padding: 0.9rem 1.2rem;
        min-width: 0;
    }
    .hero-slider__stat {
        padding: 18px 18px;
    }
    .logo-slider {
        padding: 1rem 0 1.5rem;
    }
    .logo-track {
        padding: 0 0.75rem;
        gap: 0.75rem;
    }
    .logo-slide {
        flex: 1 1 100%;
    }
}

/* Enhanced Food Menu Image Styles */
.section-food-menu .img-container {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.section-food-menu .img-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.4);
}

.section-food-menu .img-main {
    width: 100%;
    height: 400px;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.section-food-menu .img-container:hover .img-main {
    transform: scale(1.05);
}

.section-food-menu .img-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, 
        rgba(0,0,0,0.1) 0%, 
        rgba(0,0,0,0.3) 50%, 
        rgba(0,0,0,0.5) 100%
    );
    opacity: 0;
    transition: opacity 0.3s ease;
}

.section-food-menu .img-container:hover .img-overlay {
  opacity: 1;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .section-food-menu .img-main {
        height: 300px;
    }
    
    .section-food-menu .img-container {
        border-radius: 8px;
        margin: 0 15px;
    }
}

@media (max-width: 480px) {
    .section-food-menu .img-main {
        height: 250px;
    }
}

/* Layout budget cascade (keep the index inline styles predictable) */
.hero-slider #demo-1.hero-video-stage {
    height: min(calc(100vh - 150px), 680px);
    min-height: 500px;
    max-height: 680px;
}
.section-client-logos {
    padding-top: 44px !important;
    padding-bottom: 44px !important;
}
.catering-intro {
    padding-top: 40px;
    padding-bottom: 40px;
}
.section-certifications,
.section-pslider,
.yt-section,
#testimonials {
    padding-top: 40px !important;
    padding-bottom: 40px !important;
}
.food-showcase-grid {
    margin-top: 40px;
    margin-bottom: 40px;
}
.contctus-box {
    padding-top: 18px;
    padding-bottom: 32px;
}
.contctus-box iframe {
    height: 340px !important;
}
.section-faq {
    padding-top: 48px;
    padding-bottom: 48px;
}
@media (max-width: 991px) {
    .hero-slider #demo-1.hero-video-stage {
        height: 68vh;
        min-height: 460px;
        max-height: 680px;
    }
}
@media (max-width: 767px) {
    .hero-slider #demo-1.hero-video-stage {
        height: 76vh;
        min-height: 640px;
        max-height: 760px;
    }
}
#services {
    padding-top: 32px !important;
    padding-bottom: 32px !important;
}
#services .welcome-text {
    max-width: 1180px;
    margin: 0 auto;
}
#services .welcome-text h2 {
    margin-bottom: 18px;
}
#services .buttons2 {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 8px;
}
#services .buttons2 .btn {
    width: 100%;
    min-height: 44px;
    height: 44px;
    margin: 0 !important;
    padding: 8px 10px !important;
}
#services .buttons2 .btn span {
    font-size: 15px !important;
    line-height: 1.25;
}
@media (max-width: 991px) {
    #services .buttons2 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
@media (max-width: 575px) {
    .section-client-logos,
    .catering-intro,
    .section-certifications,
    .section-pslider,
    .yt-section,
    #testimonials,
    .section-faq {
        padding-top: 32px !important;
        padding-bottom: 32px !important;
    }
    #services .buttons2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .contctus-box iframe {
        height: 300px !important;
    }
}
</style>

<!-- Critical CSS: Inlined to prevent FOUC while external CSS loads asynchronously -->
<style>
  :root {
    --ss-ivory: #FAFAF8;
    --ss-champagne: #F2EFE9;
    --ss-charcoal: #16181D;
    --ss-gold: #C59B27;
    --ss-gold-hover: #B0881E;
    --ss-text: #1A1D24;
    --ss-muted: #5A606E;
  }
  body { background-color: var(--ss-ivory); color: var(--ss-text); font-family: 'Sarabun', 'Open Sans', sans-serif; margin: 0; padding:0; overflow-x: hidden; }
  .header { position: fixed; top: 0; left: 0; right: 0; z-index: 1020; background: rgba(22, 24, 29, 0.82); border-bottom: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(16px); min-height: 80px; transition: all 0.3s; }
  .page { position: relative; display: block; padding: 120px 0 0; }
  .preload { position: fixed; top:0; left:0; width:100%; height:100%; background:#000; z-index:9999; pointer-events:none; }
  @media (max-width: 991px) { .header { min-height: 60px; } .page { padding-top: 80px; } }
</style>

<!-- LCP image preload for above-the-fold banner -->
<link rel="preload" as="image" href="img/thumb/banner/5.jpg" fetchpriority="high">
<!-- Open Sans: non-blocking load using print trick -->
<link rel="preload" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet"></noscript>
<link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
<link rel="preconnect" href="https://connect.facebook.net" crossorigin>
<link rel="preconnect" href="https://analytics.ahrefs.com" crossorigin>
<link rel="preconnect" href="https://d.line-scdn.net" crossorigin>
<link rel="dns-prefetch" href="//www.googletagmanager.com">
<link rel="dns-prefetch" href="//connect.facebook.net">
<link rel="dns-prefetch" href="//analytics.ahrefs.com">
<link rel="dns-prefetch" href="//d.line-scdn.net">

<!-- Google Tag Manager -->
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M7JNJ3S3');
</script>
<!-- End Google Tag Manager -->

<!-- LINE Tag Base Code -->
<!-- Do Not Modify -->
<script>
(function(g,d,o){
  g._ltq=g._ltq||[];g._lt=g._lt||function(){g._ltq.push(arguments)};
  var h=location.protocol==='https:'?'https://d.line-scdn.net':'http://d.line-cdn.net';
  var s=d.createElement('script');s.async=1;
  s.src=o||h+'/n/line_tag/public/release/v1/lt.js';
  var t=d.getElementsByTagName('script')[0];t.parentNode.insertBefore(s,t);
    })(window, document);
_lt('init', {
  customerType: 'lap',
  tagId: 'd9820078-1abc-4e44-b0a6-6974dabce28f'
});
_lt('send', 'pv', ['d9820078-1abc-4e44-b0a6-6974dabce28f']);
</script>
<noscript>
  <img height="1" width="1" style="display:none" alt="line"
       src="https://tr.line.me/tag.gif?c_t=lap&t_id=d9820078-1abc-4e44-b0a6-6974dabce28f&e=pv&noscript=1" />
</noscript>
<!-- End LINE Tag Base Code -->

<script>
_lt('send', 'cv', {
  type: 'Conversion'
},['d9820078-1abc-4e44-b0a6-6974dabce28f']);
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CateringService",
  "name": "Set and Serve Catering",
  "image": "https://www.setandservecatering.com/img/thumb/1920x1080x5.webp",
  "logo": "https://www.setandservecatering.com/img/logo.png",
  "@id": "https://www.setandservecatering.com",
  "url": "https://www.setandservecatering.com",
  "telephone": "02-120-4564",
  "priceRange": "฿฿฿-฿฿฿฿",
  "servesCuisine": ["Thai", "Chinese", "International"],
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "51, 51/1 ซอยศูนย์วิจัย 8 แขวงบางกะปิ เขตห้วยขวาง",
    "addressLocality": "กรุงเทพมหานคร",
    "addressRegion": "กรุงเทพมหานคร",
    "postalCode": "10310",
    "addressCountry": "TH"
  },
  "description": <?php echo json_encode(t('อันดับ 1 บริการรับจัดเลี้ยงนอกสถานที่ และรับจัดงานครบวงจร อาหารอร่อย พรีเมียม ทั้งบุฟเฟ่ต์ ค็อกเทล โต๊ะจีน พร้อมทีมงานดูแลการตกแต่งสถานที่', 'Thailand\'s leading full-service outdoor catering and event organizer with premium buffet, cocktail, and Chinese banquet menus plus venue decoration support.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
      "opens": "08:00",
      "closes": "18:00"
    }
  ],
  "menu": "https://drive.google.com/file/d/1I-s8efbpBW6a_3F-3EMwydjpmGWPxb65/view?usp=sharing",
  "sameAs": [
    "https://www.facebook.com/setandservecatering/",
    "https://www.instagram.com/setandservecatering/"
  ],
  "areaServed": {
    "@type": "City",
    "name": "Bangkok"
  },
  "makesOffer": [
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": <?php echo json_encode(t('บริการรับจัดเลี้ยงนอกสถานที่ (Catering Service)', 'Outdoor Catering Service'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        "description": <?php echo json_encode(t('บริการรับจัดเลี้ยงครบวงจร อาหารไทย นานาชาติ บุฟเฟ่ต์ ค็อกเทล โต๊ะจีน และ Snack Box รสชาติระดับโรงแรม', 'Full-service catering with Thai and international cuisine, buffet, cocktail, Chinese banquet, and snack box menus with hotel-standard taste.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    },
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": <?php echo json_encode(t('บริการรับจัดงานและตกแต่งสถานที่ (Event Organizing)', 'Event Organizing and Venue Decoration'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        "description": <?php echo json_encode(t('รับจัดงานแต่งงาน งานทำบุญบ้าน และงานอีเว้นท์ ดูแลอุปกรณ์จัดงาน แสง สี เสียง และการตกแต่งสถานที่', 'Wedding, house blessing, and event organization with equipment, lighting, sound, and venue decoration services.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://www.setandservecatering.com"
  },
  "headline": <?php echo json_encode(t('Set and Serve Catering: บริการรับจัดเลี้ยงนอกสถานที่ ครบวงจร', 'Set and Serve Catering: Full-Service Outdoor Catering'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
  "description": <?php echo json_encode(t('รับจัดเลี้ยงนอกสถานที่ ครบวงจร ทั้งอาหารไทย นานาชาติ บุฟเฟ่ต์ ค็อกเทล เซ็ตเมนู โต๊ะจีน และอาหารกล่อง พร้อมบริการเช่าอุปกรณ์ โทร 02 120 4564', 'Complete outdoor catering with Thai and international cuisine, buffet, cocktail, set menus, Chinese banquet, and meal boxes, plus equipment rental. Call 02 120 4564.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
  "image": "https://www.setandservecatering.com/img/thumb/1920x1080x5.webp",
  "author": {
    "@type": "Organization",
    "name": "Set and Serve Catering",
    "url": "https://www.setandservecatering.com"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Set and Serve Catering",
    "logo": {
      "@type": "ImageObject",
      "url": "https://www.setandservecatering.com/img/logo.png"
    }
  },
  "datePublished": "2025-01-08",
  "dateModified": "2025-01-08"
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": <?php echo json_encode(t('คิดราคาค่าจัดเลี้ยงอย่างไร?', 'How is catering priced?'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode(t('ราคาขึ้นอยู่กับรูปแบบงาน จำนวนแขก เมนูที่เลือก และบริการเพิ่มเติม เช่น อุปกรณ์ โต๊ะ เก้าอี้ และการตกแต่ง', 'Pricing depends on the event format, number of guests, selected menu, and additional services such as equipment, tables, chairs, and decoration.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    },
    {
      "@type": "Question",
      "name": <?php echo json_encode(t('มีขั้นต่ำในการสั่งกี่ที่นั่ง?', 'What is the minimum order size?'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode(t('โดยทั่วไปการจัดเลี้ยงเริ่มต้นที่ประมาณ 50 ท่านขึ้นไป ทั้งนี้ขึ้นอยู่กับประเภทของงานและแพ็กเกจที่เลือก', 'Catering generally starts at around 50 guests, depending on the event type and selected package.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    },
    {
      "@type": "Question",
      "name": <?php echo json_encode(t('บริการจัดเลี้ยงครอบคลุมพื้นที่ไหนบ้าง?', 'Which areas do your catering services cover?'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode(t('เรามีบริการจัดเลี้ยงทั้งในกรุงเทพฯ และพื้นที่ใกล้เคียง หากต้องการจัดเลี้ยงต่างจังหวัดสามารถติดต่อเพื่อสอบถามรายละเอียดเพิ่มเติมได้', 'We provide catering across Bangkok and nearby areas. For upcountry events, please contact us for more details.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    },
    {
      "@type": "Question",
      "name": <?php echo json_encode(t('ต้องจองล่วงหน้านานแค่ไหน?', 'How far in advance should I book?'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode(t('แนะนำให้จองล่วงหน้าอย่างน้อย 2–4 สัปดาห์ โดยเฉพาะในช่วงเทศกาลหรืองานแต่งงาน', 'We recommend booking at least 2–4 weeks in advance, especially during festivals or wedding season.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    },
    {
      "@type": "Question",
      "name": <?php echo json_encode(t('มีเมนูสำหรับมังสวิรัติ / อิสลาม / เจ หรือไม่?', 'Do you provide vegetarian, halal, or vegan menus?'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode(t('เรามีเมนูที่สามารถปรับให้เหมาะกับความต้องการพิเศษ เช่น มังสวิรัติ อิสลาม ฮาลาล หรือเมนูเจ', 'Yes. We can adapt menus for special dietary requirements including vegetarian, halal, or vegan preferences.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    },
    {
      "@type": "Question",
      "name": <?php echo json_encode(t('มีบริการอุปกรณ์ โต๊ะ เก้าอี้ และการตกแต่งด้วยหรือไม่?', 'Do you provide equipment, tables, chairs, and decoration?'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode(t('ใช่ครับ เรามีบริการครบวงจร รวมทั้งอุปกรณ์ โต๊ะ เก้าอี้ ผ้าปู อุปกรณ์อาหาร และการตกแต่งสถานที่ตามธีมงาน', 'Yes. We provide full-service support including equipment, tables, chairs, linens, food service items, and theme-based venue decoration.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    },
    {
      "@type": "Question",
      "name": <?php echo json_encode(t('ถ้ามีแขกเพิ่มหรือลด จะปรับได้หรือไม่?', 'Can the guest count be adjusted later?'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode(t('สามารถปรับจำนวนแขกได้ หากแจ้งล่วงหน้าก่อนถึงวันงาน โดยทีมงานจะทำการปรับราคาและเมนูให้เหมาะสม', 'Yes. If you notify us before the event date, we can adjust the guest count, pricing, and menu accordingly.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    },
    {
      "@type": "Question",
      "name": <?php echo json_encode(t('สามารถชำระเงินแบบไหนได้บ้าง?', 'Which payment methods do you accept?'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode(t('รองรับการชำระเงินหลายช่องทาง เช่น โอนผ่านบัญชีธนาคาร บัตรเครดิต และพร้อมเพย์', 'We accept multiple payment methods including bank transfer, credit card, and PromptPay.'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
      }
    }
  ]
}
</script>


<!-- Ahrefs analytics moved to end of body for better LCP -->

<style>
/* Unified typography scale - final cascade */
:root {
  --type-hero-h1: clamp(2rem, 3.5vw, 3rem);
  --type-section-h2: clamp(1.5rem, 2.5vw, 2rem);
  --type-card-h3: clamp(1.125rem, 1.5vw, 1.25rem);
  --type-body: clamp(0.9375rem, 1vw, 1rem);
  --type-badge: clamp(0.75rem, 0.13vw + 0.74rem, 0.875rem);
}
.hero-main-title { font-size: var(--type-hero-h1) !important; line-height: 1.25 !important; font-weight: 700 !important; }
.section:not(.hero-slider):not(.footer) h2,
section:not(.hero-slider):not(.footer) h2,
.section-title h2,
.cert-heading,
.pslider-container h2,
.yt-head h2,
.section-faq h2,
.ts-title,
.catering-intro h2 {
  font-size: var(--type-section-h2) !important;
  line-height: 1.3 !important;
  font-weight: 700 !important;
  letter-spacing: 0 !important;
}
.section:not(.hero-slider):not(.footer) h3,
.ps-title,
.yt-card-body h3,
.cert-card__title,
.corporate-readiness h3,
.foodmenu-info h2,
.faq-item h3,
.ts-name {
  font-size: var(--type-card-h3) !important;
  line-height: 1.4 !important;
  font-weight: 600 !important;
  letter-spacing: 0 !important;
}
.section:not(.hero-slider):not(.footer) p,
.section .ps-desc,
.section .yt-card-body p,
.section .cert-card__description,
.section .corporate-readiness p,
.section .foodmenu-info .info,
.section-faq p,
.ts-quote,
.contact-item .info {
  font-size: var(--type-body) !important;
  line-height: 1.65 !important;
  font-weight: 400 !important;
}
.ps-tag,
.yt-head .yt-label,
.cert-kicker,
.catering-intro__kicker,
.map-link,
.ps-btn,
.yt-cta,
.cert-section-cta,
.hero-main-actions a,
.logo-more-btn,
.footer a {
  font-size: var(--type-badge) !important;
  line-height: 1.4 !important;
  font-weight: 600 !important;
}
.section:not(.hero-slider):not(.footer) h2,
.section:not(.hero-slider):not(.footer) h3,
.section:not(.hero-slider):not(.footer) .title,
.section:not(.hero-slider):not(.footer) .ps-title,
.section:not(.hero-slider):not(.footer) .yt-card-body h3,
.section:not(.hero-slider):not(.footer) .faq-item h3,
.section:not(.hero-slider):not(.footer) .ts-name {
  color: #1A1D24 !important;
}
.section:not(.hero-slider):not(.footer) p,
.section:not(.hero-slider):not(.footer) .ps-desc,
.section:not(.hero-slider):not(.footer) .yt-card-body p,
.section:not(.hero-slider):not(.footer) .cert-card__description,
.section:not(.hero-slider):not(.footer) .corporate-readiness p,
.section:not(.hero-slider):not(.footer) .foodmenu-info .info,
.section:not(.hero-slider):not(.footer) .faq-item p,
.section:not(.hero-slider):not(.footer) .ts-quote {
  color: #5A606E !important;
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
              <a href="?lang=en" id="lang-en2">EN</a> 
            <a href="?lang=th" id="lang-th2">TH</a>
					</div>
				</div><!--header-group-->
			</div>
			<div class="col-2">
				<div class="navbar-brand"><a href="https://www.setandservecatering.com/"><img src="img/logo.svg" loading="lazy" width="100%" height="auto" alt="Set and Serve Catering" aria-label="Logo"></a></div>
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

<div class="section section-banner has-line-gold hero-slider relative overflow-hidden">

   <div id="demo-1" class="hero-video-stage min-h-[580px] md:min-h-[720px]">
     <video class="hero-background-video" autoplay muted loop playsinline preload="metadata" poster="img/thumb/banner/set-and-serve-hero-optimized.jpg" aria-hidden="true">
       <source src="img/video/set-and-serve.mp4" type="video/mp4">
     </video>
   </div>
	 <div class="hero-mobile-overlay absolute inset-0 pointer-events-none"></div>
	 <div class="hero-mobile-content absolute inset-0 z-20 flex items-center justify-start px-6 md:px-12 lg:px-16 xl:px-28 py-20">
     <div class="hero-mobile-panel max-w-3xl text-white">
       <span class="inline-flex mb-4 text-xs tracking-[0.26em] uppercase font-bold text-[#f9e7a3]"><?php echo t('รับจัดเลี้ยงนอกสถานที่ครบวงจร', 'Full-service outdoor catering'); ?></span>
      <h1 class="hero-main-title text-white"><?php echo t('รับจัดเลี้ยงนอกสถานที่ พรีเมียม ครบทุกบริการ', 'Premium outdoor catering, fully managed'); ?></h1>
       <p class="hero-main-subtext max-w-2xl text-white/90"><?php echo t('บุฟเฟต์ ค็อกเทล โต๊ะจีน และเซ็ตเมนู พร้อมทีมงานดูแลทุกขั้นตอน', 'Buffet, cocktail, banquet and set-menu catering with end-to-end service.'); ?></p>
    			 <div class="hero-main-actions flex flex-wrap gap-4">
         <a href="https://lin.ee/OuiOoWs" target="_blank" rel="noopener noreferrer" class="hero-cta-primary inline-flex min-w-[230px] items-center justify-center gap-2 rounded-full px-8 py-4 text-sm font-semibold transition duration-300 hover:-translate-y-0.5"><?php echo t('ขอใบเสนอราคา / แอด LINE', 'Request a quote / Add LINE'); ?><span class="hero-line-label" aria-hidden="true">LINE</span></a>
         <a href="#services" class="hero-cta-secondary inline-flex min-w-[170px] items-center justify-center rounded-full px-8 py-4 text-sm font-semibold transition duration-300 hover:-translate-y-0.5"><?php echo t('ดูรูปแบบบริการ', 'View services'); ?></a>
			 </div>
      
		 </div>
	 </div>
   <button type="button" class="hero-video-toggle" aria-pressed="false">
     <span class="hero-video-toggle-icon" aria-hidden="true">II</span>
     <span class="sr-only"><?php echo t('หยุดวิดีโอพื้นหลัง', 'Pause background video'); ?></span>
   </button>

</div><!--section-banner-->
<script>
document.addEventListener('DOMContentLoaded', function () {
  var hero = document.querySelector('.hero-slider');
  var video = hero ? hero.querySelector('.hero-background-video') : null;
  var toggle = hero ? hero.querySelector('.hero-video-toggle') : null;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  if (!hero || !video || !toggle) {
    return;
  }

  var labels = {
    pause: <?php echo json_encode(t('หยุดวิดีโอพื้นหลัง', 'Pause background video'), JSON_UNESCAPED_UNICODE); ?>,
    play: <?php echo json_encode(t('เล่นวิดีโอพื้นหลัง', 'Play background video'), JSON_UNESCAPED_UNICODE); ?>
  };

  function setVideoState(paused) {
    toggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
    toggle.querySelector('.hero-video-toggle-icon').textContent = paused ? '>' : 'II';
    toggle.querySelector('.sr-only').textContent = paused ? labels.play : labels.pause;
  }

  toggle.addEventListener('click', function () {
    if (video.paused) {
      video.play().then(function () { setVideoState(false); }).catch(function () {});
    } else {
      video.pause();
      setVideoState(true);
    }
  });

  if (reduceMotion.matches) {
    video.pause();
    setVideoState(true);
  }
});
</script>

<div class="section section-client-logos has-line-gold">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2 class="title"><?php echo t('องค์กรที่ไว้วางใจเรา', 'Organizations That Trust Us'); ?></h2>
            <p><?php echo t('เราภูมิใจที่ได้รับความไว้วางใจจากองค์กรชั้นนำ หน่วยงานภาครัฐ โรงแรม และบริษัทเอกชน ให้ดูแลบริการจัดเลี้ยงในโอกาสสำคัญ ด้วยมาตรฐานการบริการระดับมืออาชีพและความใส่ใจในทุกรายละเอียด', 'We are proud to be trusted by leading organizations, government agencies, hotels, and private companies to deliver catering services for important occasions with professional service standards and close attention to every detail.'); ?></p>
        </div>
        <?php $client_logo_limit = 18; ?>
        <div class="client-logo-grid" data-logo-limit="<?php echo $client_logo_limit; ?>">
                <?php foreach (array_values($arrObj) as $index => $value) { ?>
                  <?php $client_name = (string) ($value->name_th ?: $value->name_en ?: 'client logo'); ?>
                  <?php $client_logo_src = resolve_client_logo_src((string) ($value->image_path ?? ''), $site_path, $client_name); ?>
                    <div class="logo-slide wow fadeInUp<?php echo $index >= $client_logo_limit ? ' client-logo-extra' : ''; ?>">
                      <span class="logo-media">
                        <img src="<?php echo htmlspecialchars($client_logo_src, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($site_path . 'img/logo.png', ENT_QUOTES, 'UTF-8'); ?>';" alt="<?php echo htmlspecialchars($client_name, ENT_QUOTES, 'UTF-8'); ?>">
                      </span>
                    </div>
                <?php } ?>
        </div>
        <?php if (count($arrObj) > $client_logo_limit) { ?>
        <div class="logo-more-wrap">
          <button type="button" class="logo-more-btn client-logo-toggle" aria-expanded="false"><?php echo t('ดูรายชื่อลูกค้าทั้งหมด', 'View all clients'); ?></button>
        </div>
        <?php } ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var grid = document.querySelector('.client-logo-grid');
  var toggle = document.querySelector('.client-logo-toggle');
  if (!grid || !toggle) return;

  toggle.addEventListener('click', function () {
    var expanded = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
    grid.classList.toggle('is-expanded', !expanded);
    toggle.textContent = expanded
      ? <?php echo json_encode(t('ดูรายชื่อลูกค้าทั้งหมด', 'View all clients'), JSON_UNESCAPED_UNICODE); ?>
      : <?php echo json_encode(t('ย่อรายชื่อลูกค้า', 'Show fewer clients'), JSON_UNESCAPED_UNICODE); ?>;
  });
});
</script>

<div class="section catering-intro">
	<div class="container">
    <div class="catering-intro__copy">
      <p class="catering-intro__kicker"><?php echo t('Catering Service', 'Catering Service'); ?></p>
      <h2><?php echo t('รับจัดเลี้ยงนอกสถานที่ ครบวงจร ทั้งงานเล็กและงานใหญ่', 'Complete outdoor catering for small and large events'); ?></h2>
      <ul>
        <li><?php echo t('อาหารรสเลิศระดับโรงแรมพร้อมทีมงานดูแลหน้างาน', 'Hotel-standard cuisine with professional on-site service.'); ?></li>
        <li><?php echo t('บริการบุฟเฟต์ ค็อกเทล โต๊ะจีน เซ็ตเมนู และอีเวนต์', 'Buffet, cocktail, banquet, set-menu and event services.'); ?></li>
        <li><?php echo t('ดูแลอุปกรณ์และการจัดสถานที่ในแบบครบวงจร', 'End-to-end equipment and venue setup support.'); ?></li>
      </ul>
      <a class="catering-intro__cta" href="https://lin.ee/OuiOoWs" target="_blank" rel="noopener noreferrer"><?php echo t('แอด LINE / ขอใบเสนอราคา', 'Add LINE / Request a quote'); ?><span aria-hidden="true">LINE</span></a>
    </div>
	</div>
</div><!--catering-intro-->

<div id="services" class="section section-quote2">
  <div class="background wow fadeIn" style="pointer-events: none;"></div>

	<div class="welcome-text">
	   <h2><?php echo t('บริการรับจัดเลี้ยงและรับจัดงานของเรา','Our catering and event services'); ?></h2>
    <div class="buttons2">
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-cocktail.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัดค็อกเทล', 'Cocktail Catering'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-buffet.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัดบุฟเฟ่ต์', 'Buffet Catering'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-coffee-break.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัดคอฟฟี่เบรค', 'Coffee Break Catering'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-food-stall.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัดซุ้มอาหาร', 'Food Stall Catering'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>chinese-catering.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัดโต๊ะจีน', 'Chinese Banquet Catering'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-setmenu.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัด Thai Set', 'Thai Set Catering'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>set-menu.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัด Western Set', 'Western Set Catering'); ?></span></a>
				

        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-snack-box.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัด Snack Box', 'Snack Box Catering'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-high-tea.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัดไฮที', 'High Tea Catering'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-wedding.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('โต๊ะจีนงานแต่ง', 'Wedding Chinese Banquet'); ?></span></a>
				
        	<a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-lunch-box.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัด Meal Box', 'Meal Box Catering'); ?></span></a>
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>icecream-catering.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('ไอศครีมจัดเลี้ยง', 'Ice Cream Catering'); ?></span></a>
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>Baverage-Booth.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('จัดเลี้ยงซุ้มเครื่องดื่ม', 'Beverage Booth Catering'); ?></span></a>
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-Monk-Ceremony.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('ทำบุญเลี้ยงพระ', 'Monk Ceremony Catering'); ?></span></a>
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>portfolio-Monk-Ceremony.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('อาหารชุดถวายพระ', 'Offering Set for Monks'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>bakery.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับผลิตเบเกอรี่', 'Bakery Production'); ?></span></a>

        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>thai-dessert-catering.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('ขนมไทย', 'Thai Desserts'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>event-catering.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('รับจัดงานEvent', 'Event Catering'); ?></span></a>
				
        <a class="btn btn-outline-white wow fadeInUp" href="<?php echo $site_path; ?>equipment_rental_decor.php" data-wow-delay="0.5s"><span style="font-family: 'Sarabun', sans-serif; font-size: 22px;"><?php echo t('เช่าอุปกรณ์ รับตกแต่งสถานที่', 'Equipment Rental and Decoration'); ?></span></a>
				
			</div>
			
	</div>
	
</div><!--section-quote2-->



<!-- ================= Portfolio Slider Section ================= -->
<style>
.section-pslider { background-color: var(--ss-champagne); padding: 70px 0; overflow: hidden; }
.pslider-container { position: relative; max-width: 1200px; margin: 0 auto; padding: 0 40px; }
.ps-track { display: flex; gap: 20px; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; -webkit-overflow-scrolling: touch; padding-bottom: 20px; }
.ps-track::-webkit-scrollbar { height: 8px; }
.ps-track::-webkit-scrollbar-track { background: #E2DED5; border-radius: 4px; }
.ps-track::-webkit-scrollbar-thumb { background: #C59B27; border-radius: 4px; }
.ps-card { flex: 0 0 calc(33.333% - 14px); scroll-snap-align: start; background: #FFFFFF; border-radius: 12px; overflow: hidden; border: 1px solid rgba(26,29,36,.12); transition: transform 0.3s ease; display: flex; flex-direction: column; }
@media(max-width: 991px) { .ps-card { flex: 0 0 calc(50% - 10px); } }
@media(max-width: 575px) { .ps-card { flex: 0 0 100%; } .pslider-container { padding: 0 20px; } }
.ps-card:hover { transform: translateY(-5px); border-color: #C59B27; }
.ps-img-wrap { width: 100%; height: 220px; overflow: hidden; display: block; }
.ps-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
.ps-card:hover .ps-img-wrap img { transform: scale(1.05); }
.ps-content { padding: 25px 20px; flex: 1; display: flex; flex-direction: column; }
.ps-tag { display: inline-block; background: #F2EFE9; color: #6B5313; border: 1px solid rgba(197,155,39,.35); padding: 4px 10px; border-radius: 4px; font-size: 13px; font-family: 'Prompt', sans-serif; margin-bottom: 12px; align-self: flex-start; }
.ps-title { font-family: 'Prompt', sans-serif; font-size: 20px; color: #1A1D24; margin-bottom: 12px; line-height: 1.4; display: block; text-decoration: none; }
.ps-title:hover { color: #806018; text-decoration: none; }
.ps-desc { font-family: 'Sarabun', sans-serif; color: #5A606E; font-size: 15px; line-height: 1.6; margin-bottom: 20px; flex: 1; }
.ps-btn { display: inline-flex; align-items: center; color: #806018; font-family: 'Prompt', sans-serif; font-weight: 600; font-size: 15px; text-decoration: none; transition: 0.3s; margin-top: auto; }
.ps-btn:hover { color: #1A1D24; text-decoration: none; }
.ps-nav { position: absolute; top: 50%; transform: translateY(-50%); width: 40px; height: 40px; background: #FFFFFF; border: 1px solid #C59B27; color: #806018; border-radius: 50%; font-size: 20px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; transition: 0.3s; }
.ps-nav:hover { background: #C59B27; color: #16181D; }
.ps-prev { left: 0; }
.ps-next { right: 0; }
@media(max-width: 575px) { .ps-prev { left: -10px; } .ps-next { right: -10px; } }
.section-pslider .ps-card,
.section-pslider .ps-card * {
  text-shadow: none;
}
.section-pslider .ps-title {
  color: #1A1D24 !important;
}
.section-pslider .ps-tag {
  background: #F2EFE9;
  color: #6B5313;
}
.section-pslider .ps-desc {
  color: #5A606E;
}
</style>

<!-- Certifications Section -->
<style>
.section-certifications--premium {
  background: transparent;
  color: #21364d;
}

.section-certifications--premium .cert-bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
  background:
    radial-gradient(circle at top, rgba(17, 24, 39, 0.09), transparent 38%),
    radial-gradient(circle at bottom left, rgba(202, 138, 4, 0.1), transparent 36%),
    linear-gradient(180deg, rgba(212, 217, 225, 0.97), rgba(205, 211, 220, 1));
}

.section-certifications--premium .cert-kicker {
  display: none;
  color: rgba(202, 138, 4, 0.95);
  letter-spacing: 0.28em;
}

.section-certifications--premium .cert-heading {
  color: #243b55;
}

.section-certifications--premium .cert-description {
  color: #3e4b5b;
}

.cert-card {
  border: 1px solid rgba(212, 175, 55, 0.38);
  background: rgba(239, 242, 247, 0.9);
  border-radius: 28px;
  padding: 1.5rem;
  backdrop-filter: blur(2px);
  box-shadow: 0 14px 28px rgba(15, 23, 42, 0.11);
  transition: transform 0.3s ease, border-color 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
}

.cert-cards-grid {
  align-items: stretch;
  max-width: 1120px;
  margin-left: auto;
  margin-right: auto;
}

@media (min-width: 992px) {
  .cert-cards-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}

.cert-card:hover {
  transform: translateY(-3px);
  border-color: rgba(212, 175, 55, 0.9);
  background: rgba(246, 249, 252, 1);
  box-shadow: 0 18px 34px rgba(15, 23, 42, 0.14);
}

.cert-card__icon-wrap {
  display: flex;
  width: 82px;
  height: 82px;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  border-radius: 999px;
  background: #f7f1df;
  box-shadow: 0 8px 16px rgba(15, 23, 42, 0.16);
}

.cert-card__icon {
  width: 48px;
  height: 48px;
  object-fit: contain;
  display: block;
}

.cert-card__title {
  margin-top: 1.25rem;
  color: #cf9807;
  font-size: 1.55rem;
  line-height: 1.2;
  font-weight: 600;
  text-shadow: 0 1px 0 rgba(25, 45, 68, 0.38);
}

.cert-card__description {
  margin-top: 0.75rem;
  color: #445367;
  font-size: 1rem;
  line-height: 1.7;
}

.cert-card__cta-wrap {
  display: none;
}

.cert-card__cta {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  color: #d4af37;
  font-size: 0.92rem;
  font-weight: 600;
  letter-spacing: 0.14em;
  text-transform: uppercase;
}

.cert-card__cta:focus-visible,
.cert-section-cta:focus-visible {
  outline: 2px solid #d4af37;
  outline-offset: 3px;
}

.cert-section-cta {
  display: inline-flex;
  align-items: center;
  gap: 0.75rem;
  border-radius: 999px;
  border: 1px solid #b88605;
  background: linear-gradient(135deg, #e5a900, #cf9304);
  color: #161f2d;
  padding: 0.95rem 2.2rem;
  font-size: 1rem;
  font-weight: 600;
  letter-spacing: 0.01em;
  transition: transform 0.25s ease, border-color 0.25s ease, background-color 0.25s ease, color 0.25s ease;
}

.cert-section-cta:hover {
  transform: translateY(-2px);
  border-color: #9d7404;
  background: linear-gradient(135deg, #d9a100, #bf8904);
  color: #0f172a;
}
.section-certifications {
  background: var(--ss-ivory) !important;
  color: var(--ss-text);
}
.section-certifications--premium .cert-bg {
  background: var(--ss-ivory);
}
.cert-card {
  background: #fff;
  border-color: rgba(197,155,39,.32);
  box-shadow: 0 12px 28px rgba(22,24,29,.08);
}
.tsems-badge-wrap {
  display: flex;
  justify-content: center;
  margin-top: 28px;
}
.tsems-badge {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  max-width: 100%;
  border: 1px solid rgba(197,155,39,.55);
  border-radius: 999px;
  background: #F2EFE9;
  color: #1A1D24;
  padding: 10px 16px;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
}
.tsems-badge:hover {
  border-color: #C59B27;
  background: #fff;
  color: #1A1D24;
  text-decoration: none;
}
.tsems-badge__label {
  color: #C59B27;
  font-size: 12px;
  letter-spacing: .14em;
}
.corporate-readiness {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
  max-width: 1120px;
  margin: 48px auto 0;
}
.corporate-readiness article {
  background: var(--ss-champagne);
  border: 1px solid rgba(197,155,39,.28);
  border-radius: 8px;
  padding: 24px;
  text-align: left;
}
.corporate-readiness .readiness-icon {
  display: inline-flex;
  width: 36px;
  height: 36px;
  align-items: center;
  justify-content: center;
  border: 1px solid var(--ss-gold);
  border-radius: 999px;
  color: var(--ss-gold);
  font-size: 12px;
  font-weight: 700;
}
.corporate-readiness h3 {
  margin: 16px 0 8px;
  color: var(--ss-text);
  font-size: 18px;
}
.corporate-readiness p {
  margin: 0;
  color: var(--ss-muted);
  line-height: 1.7;
}
.food-showcase-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 24px;
  max-width: 1180px;
  margin: 48px auto;
  padding: 0 24px;
}
.food-showcase-grid .section-food-menu {
  background: #fff;
  border: 1px solid rgba(22,24,29,.10);
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 14px 34px rgba(22,24,29,.08);
}
.food-showcase-grid .img-container {
  margin: 0;
  border-radius: 0;
  box-shadow: none;
}
.food-showcase-grid .img-main {
  height: 260px;
}
.food-showcase-grid .section-food-menu {
  position: relative;
}
.food-showcase-grid .foodmenu-info,
.food-showcase-grid .foodmenu-info.left,
.food-showcase-grid .foodmenu-info.black {
  position: static !important;
  width: 100%;
  right: auto !important;
  left: auto !important;
  bottom: auto !important;
  padding: 20px;
  color: var(--ss-text);
  text-align: left;
  background: #fff;
}
.food-showcase-grid .foodmenu-info h2 {
  margin: 0 0 12px;
  color: var(--ss-text);
  font-size: 20px !important;
  line-height: 1.35;
  text-align: left;
}
.food-showcase-grid .foodmenu-info h2 .inner {
  display: block;
  margin: 0;
  padding: 0;
  font-size: inherit !important;
  text-align: left;
}
.food-showcase-grid .foodmenu-info h2 .inner:before {
  display: none;
}
.food-showcase-grid .foodmenu-info .text-animate {
  color: var(--ss-gold) !important;
  background: transparent !important;
  padding: 0 !important;
}
.food-showcase-grid .foodmenu-info .text-animate span {
  color: var(--ss-gold) !important;
  text-shadow: none !important;
  margin: 0 !important;
}
.food-showcase-grid .foodmenu-info .info {
  min-width: 0;
  width: 100%;
  margin: 0;
  padding: 0;
  border: 0;
  border-radius: 0;
  background: transparent;
  box-shadow: none;
  color: var(--ss-muted);
  font-size: 14px;
  line-height: 1.65;
  text-align: left;
  backdrop-filter: none;
}
.food-showcase-grid .foodmenu-info .info:hover {
  background: transparent;
  transform: none;
  box-shadow: none;
}
.section-certifications,
.section-pslider,
.yt-section,
#testimonials {
  padding-top: 48px !important;
  padding-bottom: 48px !important;
}
section.section-quote,
.section-quote2,
.section-pslider,
.yt-section,
#testimonials {
  background: var(--ss-ivory) !important;
  color: var(--ss-text) !important;
}
.section-quote2,
.section-pslider,
.yt-section,
#testimonials {
  background: var(--ss-champagne) !important;
}
.section-quote .quote,
.section-quote .quote strong,
.section-quote2 .welcome-text,
.section-pslider h2,
.section-pslider p,
.yt-head h2,
.yt-head p,
#testimonials .ts-title,
#testimonials .ts-quote,
#testimonials .ts-name {
  color: var(--ss-text) !important;
}
.section-quote .background {
  opacity: .08;
}
.section-pslider .ps-card,
.yt-card,
#testimonials .ts-item {
  background: #fff !important;
  border-color: rgba(22,24,29,.12) !important;
}
@media (max-width: 991px) {
  .corporate-readiness,
  .food-showcase-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
@media (max-width: 575px) {
  .corporate-readiness,
  .food-showcase-grid {
    grid-template-columns: 1fr;
  }
}
</style>
<section class="section section-certifications has-line-gold relative overflow-hidden bg-[#cfd5dd] py-24 text-slate-900">
  <div class="absolute inset-0 pointer-events-none">
    <div class="cert-bg"></div>
  </div>
  <div class="container relative section-certifications--premium">
    <div class="mx-auto max-w-3xl text-center">
      <p class="cert-kicker text-xs font-semibold uppercase"><?php echo $certifications_kicker; ?></p>
      <h2 class="cert-heading mt-5 text-[clamp(2rem,3.8vw,3.2rem)] font-semibold leading-tight"><?php echo $certifications_section_heading; ?></h2>
      <p class="cert-description mx-auto mt-5 max-w-2xl text-base leading-8 sm:text-lg">
        <?php echo $certifications_description; ?>
      </p>
    </div>

    <div class="cert-cards-grid mt-14 grid grid-cols-1 gap-5 md:mt-16 md:grid-cols-3 lg:gap-6">
      <?php render_certification_cards($hero_certifications, $site_path, array(
        'articleClass' => 'cert-card group wow fadeInUp',
        'iconWrapClass' => 'cert-card__icon-wrap',
        'iconClass' => 'cert-card__icon',
        'titleClass' => 'cert-card__title',
        'descriptionClass' => 'cert-card__description',
        'ctaWrapperClass' => 'cert-card__cta-wrap',
        'ctaClass' => 'cert-card__cta',
        'ctaLabel' => $certification_card_cta,
        'defaultHref' => $site_path . 'certifications.php',
        'ctaAriaPrefix' => t('ดูรายละเอียดมาตรฐาน', 'View certification details for'),
        'delayStart' => 0.2,
        'delayStep' => 0.1,
      )); ?>
    </div>

    <div class="tsems-badge-wrap">
      <a class="tsems-badge" href="<?php echo $site_path; ?>Sustainable-Catering-Tsems.php">
        <span class="tsems-badge__label">TSEMS</span>
        <span><?php echo t('บริการจัดเลี้ยงที่ยั่งยืนเพื่อคุณและโลก', 'Sustainable catering for you and the planet'); ?></span>
      </a>
    </div>

    <div class="corporate-readiness" aria-label="<?php echo t('ความพร้อมสำหรับงานองค์กร', 'Corporate event readiness'); ?>">
      <article><span class="readiness-icon" aria-hidden="true">01</span><h3><?php echo t('ตรงเวลาและวางแผนได้', 'Punctual and planned'); ?></h3><p><?php echo t('ประสานงานหน้างานและกำหนดส่งอาหารอย่างเป็นระบบ', 'Structured on-site coordination and delivery scheduling.'); ?></p></article>
      <article><span class="readiness-icon" aria-hidden="true">02</span><h3><?php echo t('มาตรฐานสุขอนามัย', 'Hygiene standards'); ?></h3><p><?php echo t('ควบคุมการเตรียมและเสิร์ฟอาหารตามมาตรฐาน', 'Controlled preparation and service standards.'); ?></p></article>
      <article><span class="readiness-icon" aria-hidden="true">03</span><h3><?php echo t('ใบเสนอราคาและใบกำกับภาษี', 'Quotations and tax invoices'); ?></h3><p><?php echo t('รองรับเอกสารจัดซื้อขององค์กรและหน่วยงาน', 'Support for corporate procurement documentation.'); ?></p></article>
    </div>

    <div class="mt-12 text-center">
      <a href="<?php echo $site_path; ?>certifications.php" class="cert-section-cta">
        <span><?php echo $certifications_page_cta; ?></span>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5l8 7-8 7V5z"/></svg>
      </a>
    </div>
  </div>
</section><!--section-certifications-->

<section class="section-pslider">
  <div class="container">
    <div class="text-center mb-5">
      <h2 style="font-family: 'Prompt', sans-serif; font-size: 32px; color: #f1c40f; font-weight: 600; text-transform: uppercase;"><?php echo t('รีวิวผลงานรับจัดเลี้ยงนอกสถานที่','Outdoor Catering Success Stories'); ?></h2>
      <p style="color: #ccc; font-family: 'Sarabun', sans-serif; font-size: 18px;"><?php echo t('ภาพบรรยากาศความประทับใจจากลูกค้าที่ไว้วางใจ Set and Serve Catering','Event highlights from clients who trust Set and Serve Catering'); ?></p>
      <div style="width: 50px; height: 3px; background: #d4af37; margin: 15px auto 0;"></div>
    </div>
  </div>

  <div class="pslider-container">
    <button class="ps-nav ps-prev" aria-label="Previous">❮</button>
    <div class="ps-track" id="ps-track">
      <?php foreach ($home_portfolio_items as $item): ?>
      <div class="ps-card">
        <a href="<?php echo htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8'); ?>" class="ps-img-wrap">
          <img src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" alt="<?php echo htmlspecialchars($is_english ? $item['alt_en'] : $item['alt_th'], ENT_QUOTES, 'UTF-8'); ?>">
        </a>
        <div class="ps-content">
          <span class="ps-tag"><?php echo htmlspecialchars($is_english ? $item['tag_en'] : $item['tag_th'], ENT_QUOTES, 'UTF-8'); ?></span>
          <a href="<?php echo htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8'); ?>" class="ps-title"><?php echo htmlspecialchars($is_english ? $item['title_en'] : $item['title_th'], ENT_QUOTES, 'UTF-8'); ?></a>
          <p class="ps-desc"><?php echo htmlspecialchars($is_english ? $item['desc_en'] : $item['desc_th'], ENT_QUOTES, 'UTF-8'); ?></p>
          <a href="<?php echo htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8'); ?>" class="ps-btn"><?php echo t('อ่านรีวิวฉบับเต็ม', 'Read Full Story'); ?> <span>&nbsp; ❯</span></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <button class="ps-nav ps-next" aria-label="Next">❯</button>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('ps-track');
    const prev = document.querySelector('.ps-prev');
    const next = document.querySelector('.ps-next');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let autoSlideInterval = null;

  if (!track || !prev || !next) {
    return;
  }

    const startAutoSlide = () => {
    if (prefersReducedMotion || document.hidden || autoSlideInterval !== null) {
      return;
    }
        autoSlideInterval = setInterval(() => {
      if (document.hidden) {
        return;
      }
            // Check if reached the end of the scrollable area
            if (track.scrollLeft + track.offsetWidth >= track.scrollWidth - 10) {
                track.scrollTo({ left: 0, behavior: 'smooth' }); // Loop back slightly
            } else {
                track.scrollBy({ left: track.offsetWidth * 0.8, behavior: 'smooth' });
            }
        }, 5000); // 5 seconds per slide
    };

    const stopAutoSlide = () => {
    if (autoSlideInterval !== null) {
      clearInterval(autoSlideInterval);
      autoSlideInterval = null;
    }
    };

    next.addEventListener('click', () => {
        track.scrollBy({ left: track.offsetWidth * 0.8, behavior: 'smooth' });
        stopAutoSlide();
        startAutoSlide();
    });

    prev.addEventListener('click', () => {
        track.scrollBy({ left: -track.offsetWidth * 0.8, behavior: 'smooth' });
        stopAutoSlide();
        startAutoSlide();
    });

    // Pause auto-sliding when hovering over the track or buttons
    track.addEventListener('mouseenter', stopAutoSlide);
    track.addEventListener('mouseleave', startAutoSlide);
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) {
        stopAutoSlide();
      } else {
        startAutoSlide();
      }
    });

    // Initial start
    startAutoSlide();
});
</script>

<!-- ===== YouTube Multi-Video Section ===== -->
<?php
$youtube_videos = array(
  array(
    'id' => 'L6WbEY8xL0U',
    'title' => t('วิดีโอแนะนำบริการจัดเลี้ยง Set & Serve', 'Set & Serve Catering Service Introduction'),
    'description' => t('ภาพรวมบริการจัดเลี้ยงครบวงจร มาตรฐานระดับโรงแรม พร้อมทีมดูแลหน้างานมืออาชีพ', 'Overview of our full-service catering, hotel-standard quality, and on-site professional support.'),
  ),
  array(
    'id' => 'fIAlnRTTcJA',
    'title' => t('บรรยากาศงานจริงและผลงานจัดเลี้ยง', 'Real Event Atmosphere and Catering Showcase'),
    'description' => t('ชมบรรยากาศงานจริงและคุณภาพการบริการที่ลูกค้าองค์กรไว้วางใจ', 'Watch real event highlights and service quality trusted by corporate clients.'),
  ),
);
?>
<style>
.yt-section {
  background: #111;
  padding: 64px 0;
}
.yt-shell {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 24px;
}
.yt-head {
  max-width: 760px;
  margin: 0 auto 28px;
  text-align: center;
  color: #fff;
}
.yt-head .yt-label {
  display: inline-flex;
  margin-bottom: 12px;
  padding: 5px 12px;
  border-radius: 999px;
  border: 1px solid rgba(122,88,11,0.28);
  background: #F3EAD2;
  color: #7A580B;
  font-family: 'Prompt', sans-serif;
  font-size: 12px;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}
.yt-head h2 {
  margin: 0 0 10px;
  color: #fff;
  font-family: 'Prompt', sans-serif;
  font-size: clamp(24px, 3vw, 36px);
  line-height: 1.25;
}
.yt-head h2 span {
  color: #d4af37;
}
.yt-head p {
  margin: 0;
  color: #bbb;
  font-family: 'Sarabun', sans-serif;
  font-size: clamp(15px, 2vw, 17px);
  line-height: 1.75;
}
.yt-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 24px;
}
.yt-card {
  display: flex;
  flex-direction: column;
  border-radius: 16px;
  overflow: hidden;
  background: #141414;
  border: 1px solid rgba(255,255,255,0.08);
  box-shadow: 0 14px 34px rgba(0,0,0,0.35);
}
.yt-facade-wrap {
  position: relative;
  width: 100%;
  padding-top: 56.25%;
  overflow: hidden;
  background: #000;
  cursor: pointer;
}
.yt-facade-wrap img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.35s ease;
}
.yt-card:hover .yt-facade-wrap img {
  transform: scale(1.04);
}
.yt-play-btn {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 70px;
  height: 70px;
  border: none;
  border-radius: 999px;
  transform: translate(-50%, -50%);
  background: rgba(212, 0, 0, 0.9);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 8px 24px rgba(0,0,0,0.4);
  pointer-events: none;
}
.yt-facade-wrap:focus-visible {
  outline: 2px solid #d4af37;
  outline-offset: -2px;
}
.yt-player-iframe {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  border: 0;
}
.yt-card-body {
  padding: 18px 18px 20px;
  color: #fff;
}
.yt-card-body h3 {
  margin: 0 0 8px;
  font-family: 'Prompt', sans-serif;
  font-size: clamp(18px, 2.3vw, 22px);
  font-weight: 600;
  line-height: 1.35;
  color: #1A1D24;
  text-shadow: none;
}
.yt-card-body p {
  margin: 0;
  color: #5A606E;
  font-family: 'Sarabun', sans-serif;
  font-size: 15px;
  line-height: 1.7;
}
.yt-footer {
  margin-top: 26px;
  text-align: center;
}
.yt-cta {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #d4af37;
  color: #111;
  font-family: 'Prompt', sans-serif;
  font-weight: 600;
  font-size: 15px;
  padding: 12px 24px;
  border-radius: 999px;
  text-decoration: none;
  transition: transform 0.2s ease, background 0.25s ease;
}
.yt-cta:hover {
  transform: translateY(-2px);
  background: #f1c40f;
  color: #111;
  text-decoration: none;
}
  .yt-section .yt-card-body,
  .yt-section .yt-card-body h3,
  .yt-section .yt-card-body p {
    color: inherit;
  }
  .yt-section .yt-card-body h3 {
    color: #1A1D24 !important;
    text-shadow: none !important;
  }
  .yt-section .yt-card-body p {
    color: #5A606E !important;
  }
  .yt-section .yt-head .yt-label {
    background: #F3EAD2;
    color: #7A580B;
    border-color: rgba(122,88,11,0.28);
  }
@media (max-width: 900px) {
  .yt-grid {
    grid-template-columns: 1fr;
    gap: 18px;
  }
}
</style>

<section class="yt-section">
  <div class="yt-shell">
    <div class="yt-head wow fadeIn">
      <span class="yt-label"><?php echo t('วิดีโอจาก Set & Serve', 'Set & Serve on YouTube'); ?></span>
      <h2><?php echo t('ชมผลงานจริงผ่าน', 'Watch real projects on'); ?> <span>YouTube</span></h2>
      <p><?php echo t('เราอัปเดตวิดีโออย่างต่อเนื่อง เพื่อให้คุณเห็นคุณภาพอาหาร บริการ และบรรยากาศงานจริงก่อนตัดสินใจ', 'We regularly publish videos so you can preview our food quality, service, and real event atmosphere before making a decision.'); ?></p>
    </div>

    <div class="yt-grid">
      <?php foreach ($youtube_videos as $video) { ?>
        <?php $video_id = (string) ($video['id'] ?? ''); ?>
        <?php $video_title = (string) ($video['title'] ?? 'Set and Serve Catering video'); ?>
        <?php $video_description = (string) ($video['description'] ?? ''); ?>
        <article class="yt-card wow fadeInUp">
          <div
            class="yt-facade-wrap js-yt-player"
            role="button"
            tabindex="0"
            data-youtube-id="<?php echo htmlspecialchars($video_id, ENT_QUOTES, 'UTF-8'); ?>"
            data-youtube-title="<?php echo htmlspecialchars($video_title, ENT_QUOTES, 'UTF-8'); ?>"
            aria-label="<?php echo htmlspecialchars(t('เล่นวิดีโอ', 'Play video') . ' ' . $video_title, ENT_QUOTES, 'UTF-8'); ?>"
          >
            <img src="https://i.ytimg.com/vi/<?php echo htmlspecialchars($video_id, ENT_QUOTES, 'UTF-8'); ?>/hqdefault.jpg" loading="lazy" decoding="async" alt="<?php echo htmlspecialchars($video_title, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="yt-play-btn" aria-hidden="true">
              <svg height="30" viewBox="0 0 24 24" fill="white"><path d="M8 5v14l11-7z"/></svg>
            </span>
          </div>
          <div class="yt-card-body">
            <h3><?php echo htmlspecialchars($video_title, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?php echo htmlspecialchars($video_description, ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
        </article>
      <?php } ?>
    </div>

    <div class="yt-footer">
      <a href="https://www.youtube.com/@setandservecatering" target="_blank" rel="noopener noreferrer" class="yt-cta">
        <?php echo t('ดูวิดีโอทั้งหมดบน YouTube', 'View all videos on YouTube'); ?>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5l8 7-8 7V5z"/></svg>
      </a>
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var players = document.querySelectorAll('.js-yt-player');

  function mountYouTubePlayer(player) {
    if (!player || player.getAttribute('data-loaded') === '1') {
      return;
    }

    var videoId = player.getAttribute('data-youtube-id');
    var videoTitle = player.getAttribute('data-youtube-title') || 'YouTube video';
    if (!videoId) {
      return;
    }

    var iframe = document.createElement('iframe');
    iframe.className = 'yt-player-iframe';
    iframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(videoId) + '?autoplay=1&rel=0';
    iframe.title = videoTitle;
    iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
    iframe.setAttribute('allowfullscreen', '');

    player.innerHTML = '';
    player.appendChild(iframe);
    player.setAttribute('data-loaded', '1');
    player.removeAttribute('role');
    player.removeAttribute('tabindex');
    player.removeAttribute('aria-label');
  }

  players.forEach(function (player) {
    player.addEventListener('click', function () {
      mountYouTubePlayer(player);
    });
    player.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        mountYouTubePlayer(player);
      }
    });
  });
});
</script>
<!-- ===== /YouTube Multi-Video Section ===== -->

<section class="food-showcase-grid" aria-label="<?php echo t('ตัวอย่างรูปแบบอาหาร', 'Food showcase'); ?>">
<div class="section section-food-menu wow fadeInUp">
	<div class="img-container wow fadeIn">
		<img class="img-main" src="img/thumb/photo-1200x800--1.webp" loading="lazy" alt="Set menu">
		<div class="img-overlay"></div>
	</div>
	<div class="foodmenu-info">
		<h2 class="wow fadeIn">
			<span class="inner">THAI &amp; THAI FUSION</span>
	    </h2>
		<div class="info wow fadeIn" data-wow-delay="0.4s">
			<?php if ($_SESSION['lang'] == "th") { ?>
				Set & Serve Catering คัดสรรหลากหลายเมนูไทยและไทยร่วมสมัยไว้คอยให้บริการ <br>
				เพื่อเนรมิตทุกมื้อพิเศษและงานจัดเลี้ยงให้สมบูรณ์ด้วยอาหารไทยรสจัดจ้านมีเอกลักษณ์ <br>
				รังสรรค์จากวัตถุดิบชั้นดีตามตำรับไทยแท้จากเชฟมากประสบการณ์	
			<?php
}
else { ?>
			    Set & Serve Catering offers a curated menu of traditional and <br>
				contemporary Thai dishes to ensure every dish at your event is special. <br>
				We create authentic Thai dishes and their beautifully intense flavors using <br>
				the best raw ingredients.
			
			<?php
}?>
			</div>
	</div>
</div><!--section-food-menu-->

<div class="section section-food-menu has-line-gold gray">
	<div class="img-container wow fadeIn">
		<img class="img-main" src="img/thumb/photo-1200x800--2.webp" loading="lazy" alt="International Food">
		<div class="img-overlay"></div>
	</div>
	<div class="foodmenu-info left">
		<h2 class="wow fadeIn">
			<span class="inner">INTERNATIONAL &amp; COCKTAIL</span>
	    </h2>
		<div class="info wow fadeIn" data-wow-delay="0.4s">
		<?php if ($_SESSION['lang'] == "th") { ?>
			อาหารเมนูนานาชาติมาตรฐานระดับโรงแรม 5 ดาวจาก Set & Serve Catering <br>
			ปรุงด้วยวัตถุดิบระดับนำเข้าระดับพรีเมียม พร้อมฟู๊ดสไตลิ่งชั้นเยี่ยม <br>
			เพื่อรังสรรค์เมนูอาหารหลากหลายรูปแบบ ทั้งบุฟเฟต์และค็อกเทล  

		<?php
}
else { ?>
			Our five-star hotel team has mastered a variety of international dishes. <br>
			We pair the best ingredients with choice food styling to ensure your needs are met, <br>
			from buffets to cocktail snacks and more.

	    		
		<?php
}?>

		</div>
	</div>
</div><!--section-food-menu-->

<div class="section section-food-menu has-line-gold">
	<div class="img-container wow fadeIn">
		<img class="img-main" src="img/thumb/photo-1200x800--3.webp" loading="lazy" alt="Set Menus and Coffee Break">
		<div class="img-overlay"></div>
	</div>
	<div class="foodmenu-info black">
		<h2 class="wow fadeIn">
			<span class="inner">SET MENUS &amp; COFFEE BREAK</span>
	    </h2>
		<div class="info wow fadeIn pl-3 pr-3" data-wow-delay="0.4s">
		<?php if ($_SESSION['lang'] == "th") { ?>
			ให้บริการแขกคนสำคัญของคุณด้วยเซ็ตเมนูสุดพิเศษที่ Set & Serve Catering <br>
			คัดรายการอาหารชั้นยอดมาให้คุณเลือกรายชื่อจานโปรดได้เอง <br>
			พร้อมของหวานและเครื่องดื่มที่พร้อมเสิร์ฟทั้งในรูปแบบเซ็ตเมนูอาหารไทย <br>
			อาหารจีน และอาหารนานาชาติ รวมถึงบริการ Coffee Break สำหรับงานประชุม

			<?php
}
else { ?>
				Impress your VIP guests with Set & Serve Catering's premium set menus <br>
				and buffet set menus. Choose from a variety of Thai, Chinese and international dishes. <br>
				Each set comes complete with a dessert and a drink, plus coffee break service for seminars.

		<?php
}?>
		</div>
	</div>
</div><!--section-food-menu-->
</section>

<div class="section section-contact">
	<div class="section-title">
		<div class="container">
      <h2 class="wow fadeIn"><?php echo t('ติดต่อเรา', 'Contact Us'); ?></h2>
		</div><!--container-->
	</div><!--section-title-->
	
	 <div class="contctus-box">
    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15501.933416513772!2d100.5922057!3d13.7496998!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x7797af343faeecbd!2sSet%20and%20Serve%20Catering!5e0!3m2!1sen!2sth!4v1661488695156!5m2!1sen!2sth" title="<?php echo t('แผนที่ Set and Serve Catering', 'Set and Serve Catering map'); ?>" width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    <a class="map-link" href="https://www.google.com/maps/place/Set+and+Serve+Catering/@13.7496998,100.5922057,21z" target="_blank" rel="noopener noreferrer"><?php echo t('เปิดแผนที่ใน Google Maps', 'Open in Google Maps'); ?></a>
    </div>


<div><!--section-FAQ-->
    <section id="faq">
  <div class="section-faq">
    <h2><?php echo t('คำถามที่พบบ่อย (FAQ)','Frequently Asked Questions (FAQ)'); ?></h2>

    <div class="faq-item">
      <h3><?php echo t('คิดราคาค่าจัดเลี้ยงอย่างไร?','How is catering priced?'); ?></h3>
      <p><?php echo t('ราคาขึ้นอยู่กับรูปแบบงาน จำนวนแขก เมนูที่เลือก และบริการเพิ่มเติม','Pricing depends on event type, guest count, menu selection, and additional services.'); ?></p>
    </div>

    <div class="faq-item">
      <h3><?php echo t('มีขั้นต่ำในการสั่งกี่ที่นั่ง?','What is the minimum order?'); ?></h3>
      <p><?php echo t('โดยทั่วไปการจัดเลี้ยงเริ่มต้นที่ประมาณ 50 ท่านขึ้นไป','Generally, catering starts from around 50 guests.'); ?></p>
    </div>

    <div class="faq-item">
      <h3><?php echo t('ต้องจองล่วงหน้านานแค่ไหน?','How far in advance should I book?'); ?></h3>
      <p><?php echo t('แนะนำให้จองล่วงหน้าอย่างน้อย 2–4 สัปดาห์','We recommend booking at least 2–4 weeks in advance.'); ?></p>
    </div>

    <div class="faq-item">
      <h3><?php echo t('มีบริการอุปกรณ์และการตกแต่งด้วยหรือไม่?','Do you provide equipment and decoration services?'); ?></h3>
      <p><?php echo t('ใช่ครับ เรามีบริการครบวงจร รวมทั้งอุปกรณ์ โต๊ะ เก้าอี้ และการตกแต่งสถานที่','Yes, we offer full-service equipment rental, tables, chairs, and venue decoration.'); ?></p>
    </div>
  </div>
</section>
</div><!--section-FAQ-->


<!-- ================= Testimonial Slider (Start) ================= -->
<section id="testimonials" style="background:#0f0f10; color:#fff; padding:60px 20px;">
  <div class="ts-container" style="max-width:1100px; margin:0 auto;">
 <h2 class="ts-title"><?php echo t('เสียงตอบรับจากลูกค้า', 'What our clients say'); ?></h2>

<div class="ts-slider" aria-live="polite">
      <div class="ts-track">
        <!-- Slide 1 -->
        <article class="ts-item" role="article" aria-label="<?php echo t('รีวิวจาก คุณสมใจ', 'Review from Khun Somjai'); ?>">
          <div class="ts-quote"><?php echo t('เราใช้บริการ <strong>รับจัดเลี้ยงนอกสถานที่</strong> สำหรับงานทำบุญบ้าน แขกบอกว่าอาหารอร่อย จัดเลี้ยงได้ครบถ้วน ประทับใจมากค่ะ"', 'We used the <strong>outdoor catering service</strong> for a house blessing. Guests loved the food and the full-service setup. Very impressive."'); ?></div>
          <div class="ts-meta">
			<strong class="ts-name"><?php echo t('คุณสมใจ', 'Khun Somjai'); ?></strong>
          </div>
        </article>

        <!-- Slide 2 -->
        <article class="ts-item" role="article" aria-label="<?php echo t('รีวิวจาก คุณมานิดา', 'Review from Khun Manida'); ?>">
          <div class="ts-quote"><?php echo t('"เลือกใช้บริการ <strong>Catering งานแต่ง</strong> จาก Set and Serve ทุกอย่างออกมาหรูหรา แขกชมอาหารอร่อย บริการดี งานสมบูรณ์แบบจริง ๆ"', '"We chose Set and Serve for our <strong>wedding catering</strong>. Everything looked elegant, the food was delicious, and the service was excellent."'); ?></div>
          <div class="ts-meta">
			<strong class="ts-name"><?php echo t('คุณมานิดา', 'Khun Manida'); ?></strong>
          </div>
        </article>

        <!-- Slide 3 -->
        <article class="ts-item" role="article" aria-label="<?php echo t('รีวิวจาก คุณวีระ', 'Review from Khun Weera'); ?>">
          <div class="ts-quote"><?php echo t('"เราเลือก <strong>Catering บุฟเฟ่ต์</strong> สำหรับงานเลี้ยง อาหารสดใหม่ หลากหลาย ทั้งไทยและนานาชาติ ทีมงานบริการดีมาก"', '"We selected the <strong>buffet catering</strong> for our event. The food was fresh and varied, with both Thai and international options, and the team was excellent."'); ?></div>
          <div class="ts-meta">
			<strong class="ts-name"><?php echo t('คุณวีระ', 'Khun Weera'); ?></strong>
          </div>
        </article>

        <!-- Slide 4 -->
        <article class="ts-item" role="article" aria-label="<?php echo t('รีวิวจาก คุณศศิธร', 'Review from Khun Sasithorn'); ?>">
          <div class="ts-quote"><?php echo t('"เคยลอง <strong>โต๊ะจีน นอกสถานที่</strong> ต้องบอกว่าคุณภาพเหมือนภัตตาคาร อาหารสด รสชาติอร่อย แขกในงานชมกันทุกคนเลยค่ะ"', '"We tried the <strong>outdoor Chinese banquet</strong> and the quality felt like a restaurant. The food was fresh and delicious, and every guest complimented it."'); ?></div>
          <div class="ts-meta">
			<strong class="ts-name"><?php echo t('คุณศศิธร', 'Khun Sasithorn'); ?></strong>
          </div>
        </article>

        <!-- Slide 5 -->
        <article class="ts-item" role="article" aria-label="<?php echo t('รีวิวจาก คุณจิตรลดา', 'Review from Khun Jitlada'); ?>">
          <div class="ts-quote"><?php echo t('"งานสัมมนาที่จัด เลือกใช้ <strong>จัดเลี้ยงนอกสถานที่</strong> อาหารมาเต็ม พนักงานดูแลตลอดงาน ไม่ต้องห่วงเรื่องจัดการอะไรเลย"', '"For our seminar, we chose the <strong>outdoor catering</strong> service. The food was abundant and the staff handled everything throughout the event."'); ?></div>
          <div class="ts-meta">
			<strong class="ts-name"><?php echo t('คุณจิตรลดา', 'Khun Jitlada'); ?></strong>
          </div>
        </article>

        <!-- Slide 6 -->
        <article class="ts-item" role="article" aria-label="<?php echo t('รีวิวจาก คุณกัลยา', 'Review from Khun Kanlaya'); ?>">
          <div class="ts-quote"><?php echo t('"เคยจ้าง <strong>จัดเลี้ยงบุฟเฟ่ต์</strong> ในงานทำบุญ พนักงานบอกว่าอร่อยและจัดสวยงามมาก ๆ ใช้บริการอีกแน่นอนค่ะ"', '"We hired the <strong>buffet catering</strong> for a merit-making event. The presentation was beautiful and the food was excellent. We will definitely book again."'); ?></div>
          <div class="ts-meta">
			<strong class="ts-name"><?php echo t('คุณกัลยา', 'Khun Kanlaya'); ?></strong>
          </div>
        </article>
      </div>
    </div>

    <!-- Controls -->
    <div class="ts-controls">
      <button class="ts-prev" aria-label="Previous review">&larr;</button>
      <div class="ts-dots" role="tablist" aria-label="ตัวชี้ตำแหน่งรีวิว"></div>
      <button class="ts-next" aria-label="Next review">&rarr;</button>
    </div>
  </div>
</section>
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h4 class="wow fadeIn" style="font-size: clamp(24px, 4vw, 32px); font-weight: 700; color: #000; margin-bottom: 30px; text-align: center;">Set and Serve Catering Co.,Ltd.</h4>
				</div>
				<div class="col-md-6">
					<div class="contact-item wow fadeIn">
						<span class="icon">
							<a href="https://www.google.com/maps/place/Set+and+Serve+Catering/@13.7495989,100.5919659,21z/data=!4m12!1m6!3m5!1s0x0:0x7797af343faeecbd!2sSet+and+Serve+Catering!8m2!3d13.7496998!4d100.5922057!3m4!1s0x30e29d559d1d498b:0x7797af343faeecbd!8m2!3d13.7496998!4d100.5922057" target="_blank"><img src="img/icons/icon-pin.svg" width="30" height="30" loading="lazy" alt="map"></a>
						</span>
						<div class="info  black">
						<?php if ($_SESSION['lang'] == "th") { ?>
							<a href="https://www.google.com/maps/place/Set+and+Serve+Catering/@13.7495989,100.5919659,21z/data=!4m12!1m6!3m5!1s0x0:0x7797af343faeecbd!2sSet+and+Serve+Catering!8m2!3d13.7496998!4d100.5922057!3m4!1s0x30e29d559d1d498b:0x7797af343faeecbd!8m2!3d13.7496998!4d100.5922057" target="_blank" style="font-size: clamp(14px, 3vw, 16px); line-height: 1.6; color: #000; text-decoration: none;">ที่อยู่<br>
							Set & Serve Catering<br>
							51,51/1 ซอยศูนย์วิจัย 8<br>
							แขวงบางกะปิ, เขตห้วยขวาง,<br>
							กรุงเทพมหานคร 10310</a>
						<?php
}
else { ?>
						<a href="https://www.google.com/maps/place/Set+and+Serve+Catering/@13.7495989,100.5919659,21z/data=!4m12!1m6!3m5!1s0x0:0x7797af343faeecbd!2sSet+and+Serve+Catering!8m2!3d13.7496998!4d100.5922057!3m4!1s0x30e29d559d1d498b:0x7797af343faeecbd!8m2!3d13.7496998;4d100.5922057" target="_blank" style="font-size: clamp(14px, 3vw, 16px); line-height: 1.6; color: #000; text-decoration: none;">ADDRESS<br>
							Set & Serve Catering<br>
							51,51/1 Soi Sun Wichai 8 Alley<br>
							Bang Kapi, Huai Khwang,<br>
							Bangkok 10310</a>
						<?php
}?>
						</div>
					</div><!--contact-item-->

					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img src="img/icons/icon-phone.svg" width="30" height="30" loading="lazy" alt="phone">
						</span>
						<div class="info  black">
						<?php if ($_SESSION['lang'] == "th") { ?>
							<div style="font-size: clamp(14px, 3vw, 16px); line-height: 1.6; color: #000;">
							โทรศัพท์<br>
							<a href="tel:021204564" style="color: #000; text-decoration: none; font-weight: 600;">(02) 120 4564</a><br>
							<a href="tel:0947703030" style="color: #000; text-decoration: none; font-weight: 600;">แผนกเซลล์ (094) 770 3030</a><br>
						    <a href="tel:0943070330" style="color: #000; text-decoration: none; font-weight: 600;">แผนกบริการ (094) 307 0330</a><br>
							</div>
							<?php
}
else { ?>
							<div style="font-size: clamp(14px, 3vw, 16px); line-height: 1.6; color: #000;">
							PHONE<br>
							<a href="tel:021204564" style="color: #000; text-decoration: none; font-weight: 600;">(02) 120 4564</a><br>
							<a href="tel:0947703030" style="color: #000; text-decoration: none; font-weight: 600;">Sales Team (094) 770 3030</a><br>
							<a href="tel:0943070330" style="color: #000; text-decoration: none; font-weight: 600;">Khun Kanokrat Chutiwut (094) 307 0330</a><br>
							</div>
							<?php
}?>
						</div>
					</div><!--contact-item-->
				</div><!--col-md-6-->
				<div class="col-md-6">
					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img src="img/icons/icon-email-2.svg" width="30" height="30" loading="lazy" alt="email">
						</span>
						<div class="info black">
						<?php if ($_SESSION['lang'] == "th") { ?>
							<div style="font-size: clamp(14px, 3vw, 16px); line-height: 1.6; color: #000;">
							อีเมล์<br>
							<a href="mailto:does@setandservecatering.com" style="color: #000; text-decoration: none; font-weight: 600;">DOES@SETANDSERVECATERING.COM</a><br>
							</div>
							<?php
}
else { ?>
								<div style="font-size: clamp(14px, 3vw, 16px); line-height: 1.6; color: #000;">
								E-MAIL<br>
								<a href="mailto:does@setandservecatering.com" style="color: #000; text-decoration: none; font-weight: 600;">DOES@SETANDSERVECATERING.COM</a><br>
								</div>
								<?php
}?>
						</div>
					</div><!--contact-item-->

					<div class="contact-item wow fadeIn">
						<span class="icon">
							<img class="lineat" src="img/icons/lineOA.png" width="30" height="30" loading="lazy" alt="line official" >
						</span>
						<div class="info black">
							<div style="font-size: clamp(14px, 3vw, 16px); line-height: 1.6; color: #000;">
              <?php echo t('LINE@ OFFICIAL', 'LINE Official'); ?><br>
							<span style="color: #000; font-weight: 600;">@SETANDSERVE</span>
							</div>
						</div>
					</div><!--contact-item-->

					<div class="contact-item wow fadeIn" style="text-align: center; margin-top: 20px;">
						<a href="https://lin.ee/OuiOoWs" target="_blank"><img class="qr-code" src="img/thumb/add-line.gif" width="180" height="60" loading="lazy" alt="Line QR" style="border-radius: 8px; max-width: 100%; height: auto;"></a>
					</div>
					
				</div><!--col-md-6-->
			</div><!--row-->
		</div><!--container-->
</div><!--section-contact-->




<?php
include("footer.php");
?>
 
</div><!--page-->
 

<?php
include("jsscript.php");
?>

<!-- GetButton.io widget -->
<script type="text/javascript">
  window.addEventListener('load', function () {
    var initGetButtonWidget = function () {
      var options = {
        facebook: "152337752266576", // Facebook page ID
        line: "//page.line.me/setandserve", // Line QR code URL
        call_to_action: <?php echo json_encode(t('ติดต่อเรา', 'Contact us')); ?>, // Call to action
        button_color: "#E74339", // Color of button
        position: "right", // Position may be 'right' or 'left'
        order: "line,facebook", // Order of buttons
      };
      var proto = document.location.protocol, host = "getbutton.io", url = proto + "//static." + host;
      var s = document.createElement('script');
      s.type = 'text/javascript';
      s.async = true;
      s.src = url + '/widget-send-button/js/init.js';
      s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
      document.head.appendChild(s);
    };

    if ('requestIdleCallback' in window) {
      requestIdleCallback(initGetButtonWidget, { timeout: 3000 });
    } else {
      setTimeout(initGetButtonWidget, 1200);
    }
  });
</script>
<!-- /GetButton.io widget -->

<!-- Default Statcounter code for Set and Serve Catering -->
<script type="text/javascript">
var sc_project=13023043; 
var sc_invisible=1; 
var sc_security="24512562"; 
var scJsHost = (("https:" == document.location.protocol) ? "https://secure." : "https://www.");
window.addEventListener('load', function() {
  var loadStatcounter = function () {
    var sc = document.createElement('script');
    sc.type = 'text/javascript';
    sc.async = true;
    sc.src = scJsHost + 'statcounter.com/counter/counter.js';
    document.head.appendChild(sc);
  };

  if ('requestIdleCallback' in window) {
    requestIdleCallback(loadStatcounter, { timeout: 4000 });
  } else {
    setTimeout(loadStatcounter, 1600);
  }
});
</script>
<noscript><div class="statcounter"><a title="web analytics" href="https://statcounter.com/" target="_blank"><img class="statcounter" src="https://c.statcounter.com/13023043/0/24512562/1/" alt="web analytics"></a></div></noscript>
<!-- End of Statcounter Code -->

<script>
    
 // FAQ Toggle
document.querySelectorAll(".faq-item h3").forEach(item => {
  item.addEventListener("click", () => {
    item.parentElement.classList.toggle("active");
  });
});  

/* ---------- Testimonial Slider JS ---------- */
(function(){
  const track = document.querySelector('.ts-track');
  const items = Array.from(document.querySelectorAll('.ts-item'));
  const prevBtn = document.querySelector('.ts-prev');
  const nextBtn = document.querySelector('.ts-next');
  const dotsWrap = document.querySelector('.ts-dots');
  const sliderParent = document.getElementById('testimonials');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let resizeTimer = null;

  if(!track || items.length === 0 || !prevBtn || !nextBtn || !dotsWrap || !sliderParent) return;

  let currentIndex = 0;
  let slideCount = items.length;
  let autoPlayInterval = 5000;
  let timer = null;

  // create dots
  function createDots(){
    dotsWrap.innerHTML = '';
    for(let i=0;i<slideCount;i++){
      const d = document.createElement('button');
      d.className = 'ts-dot';
      d.setAttribute('aria-label','Show review '+(i+1));
      d.setAttribute('role','tab');
      d.addEventListener('click', ()=> { goTo(i); resetAutoPlay(); });
      dotsWrap.appendChild(d);
    }
    updateDots();
  }

  function updateDots(){
    const dots = Array.from(dotsWrap.children);
    dots.forEach((dot, idx)=> dot.classList.toggle('active', idx === currentIndex));
  }

  // calculate and move
  function updateSlider(){
    const itemWidth = items[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).gap || 0);
    const translateX = -(itemWidth * currentIndex);
    track.style.transform = 'translateX(' + translateX + 'px)';
    updateDots();
  }

  function next(){
    currentIndex++;
    if(currentIndex >= slideCount) currentIndex = 0;
    updateSlider();
  }
  function prev(){
    currentIndex--;
    if(currentIndex < 0) currentIndex = slideCount - 1;
    updateSlider();
  }
  function goTo(i){
    currentIndex = i;
    updateSlider();
  }

  // autoplay
  function startAutoPlay(){
    if (prefersReducedMotion || document.hidden || timer) {
      return;
    }
    timer = setInterval(()=> {
      if (!document.hidden) {
        next();
      }
    }, autoPlayInterval);
  }
  function stopAutoPlay(){
    if(timer) { clearInterval(timer); timer = null; }
  }
  function resetAutoPlay(){
    stopAutoPlay();
    startAutoPlay();
  }

  // initial
  createDots();
  updateSlider();
  startAutoPlay();

  // events
  nextBtn.addEventListener('click', ()=> { next(); resetAutoPlay(); });
  prevBtn.addEventListener('click', ()=> { prev(); resetAutoPlay(); });

  // pause on hover/focus for accessibility
  sliderParent.addEventListener('mouseenter', stopAutoPlay);
  sliderParent.addEventListener('mouseleave', startAutoPlay);
  sliderParent.addEventListener('focusin', stopAutoPlay);
  sliderParent.addEventListener('focusout', startAutoPlay);
  document.addEventListener('visibilitychange', ()=> {
    if (document.hidden) {
      stopAutoPlay();
    } else {
      startAutoPlay();
    }
  });

  // handle resize (recalculate position)
  window.addEventListener('resize', ()=> {
    // small debounce
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(()=> { updateSlider(); }, 120);
  });

})();
</script>



<!-- Meta Pixel Code -->
<script>
window.addEventListener('load', function () {
  var loadMetaPixel = function () {
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');

    fbq('init', '270317381898669');
    fbq('track', 'PageView');
  };

  if ('requestIdleCallback' in window) {
    requestIdleCallback(loadMetaPixel, { timeout: 3500 });
  } else {
    setTimeout(loadMetaPixel, 1200);
  }
});
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=270317381898669&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

<!-- Ahrefs analytics: load on idle to reduce initial network contention -->
<script>
window.addEventListener('load', function () {
  var loadAhrefsAnalytics = function () {
    var ahrefs = document.createElement('script');
    ahrefs.src = 'https://analytics.ahrefs.com/analytics.js';
    ahrefs.async = true;
    ahrefs.defer = true;
    ahrefs.setAttribute('data-key', '7Oq9RXMyCvCyX8ds8cWL1Q');
    document.head.appendChild(ahrefs);
  };

  if ('requestIdleCallback' in window) {
    requestIdleCallback(loadAhrefsAnalytics, { timeout: 5000 });
  } else {
    setTimeout(loadAhrefsAnalytics, 1800);
  }
});
</script>

</body>
</html>