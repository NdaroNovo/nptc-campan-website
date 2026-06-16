<?php
$page_title = isset($page_title) ? $page_title . ' | NPTC CAMPAN LTD' : 'NPTC CAMPAN LTD - Teknolojia ya Kesho, Leo';
$page_desc  = isset($page_desc) ? $page_desc : 'NPTC CAMPAN LTD ni kampuni ya teknolojia inayoongoza katika uvumbuzi, ubunifu na ufumbuzi wa kidijitali. Tunabadilisha biashara kupitia teknolojia ya kisasa.';
?>
<!DOCTYPE html>
<html lang="sw">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>" />
  <meta name="keywords" content="teknolojia, software, AI, innovation, NPTC CAMPAN, digital transformation" />
  <meta name="author" content="NPTC CAMPAN LTD" />
  <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
  <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>" />
  <meta property="og:type" content="website" />
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%230a0f1e'/><text y='.9em' font-size='70' x='12'>⚡</text></svg>" />
</head>
<body>

<nav class="navbar">
  <div class="container">
    <div class="nav-inner">
      <a href="index.php" class="logo">
        <div class="logo-icon">N</div>
        <span class="logo-text">NPTC <span>CAMPAN</span></span>
      </a>

      <ul class="nav-links">
        <li><a href="index.php">Nyumbani</a></li>
        <li><a href="about.php">Kuhusu Sisi</a></li>
        <li><a href="services.php">Huduma</a></li>
        <li><a href="contact.php" class="nav-cta">Wasiliana</a></li>
      </ul>

      <div class="hamburger">
        <span></span><span></span><span></span>
      </div>
    </div>
  </div>
</nav>
