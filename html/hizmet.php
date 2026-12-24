<?php
require_once __DIR__ . '/config.php';
$services = require __DIR__ . '/services.php';
$service  = $_GET['slug'] ?? '';
if (!is_string($service) || !isset($services[$service])) { include __DIR__ . '/404.php'; exit; }
$s         = $services[$service];
$cfg       = get_all_settings();
$site_name = $cfg['site_name'] ?? 'Abdurrahman Kaya';
$url       = SITE_URL . '/hizmetler/' . $service;
$wa        = whatsapp_url($cfg, $s['name'] . ' hakkında bilgi almak istiyorum.');
$ld = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        ['@type' => 'Service', 'name' => $s['name'], 'description' => $s['desc'], 'url' => $url, 'areaServed' => 'TR',
         'provider' => ['@type' => 'Person', 'name' => $site_name, 'url' => SITE_URL]],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Anasayfa', 'item' => SITE_URL . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $s['name'], 'item' => $url],
        ]],
    ],
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($s['title']) ?></title>
  <meta name="description" content="<?= e($s['desc']) ?>">
  <link rel="canonical" href="<?= e($url) ?>">
  <meta property="og:type"        content="website">
  <meta property="og:url"         content="<?= e($url) ?>">
  <meta property="og:title"       content="<?= e($s['title']) ?>">
  <meta property="og:description" content="<?= e($s['desc']) ?>">
  <?php if ($cfg['hero_photo'] ?? ''): ?><meta property="og:image" content="<?= SITE_URL . e($cfg['hero_photo']) ?>"><?php endif; ?>
  <meta name="twitter:card" content="summary_large_image">
  <script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
  <link rel="icon" href="/favicon.svg" type="image/svg+xml">
  <meta name="theme-color" content="#fbf9f5">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css?v=8">
  <?= tracking_head() ?>
</head>
<body>

<div class="mobile-menu" role="dialog" aria-label="Navigasyon menüsü">
  <button class="mobile-close" aria-label="Kapat">✕</button>
  <a href="/">Anasayfa</a>
  <a href="/#hakkimda">Hakkımda</a>
  <a href="/#hizmetler">Hizmetler</a>
  <a href="/blog.php">Blog</a>
  <a href="#iletisim" class="btn btn-primary" style="margin-top:.5rem;justify-content:center">İletişime Geç</a>
</div>

<header id="header">
  <div class="container">
    <nav class="nav-inner" aria-label="Ana navigasyon">
      <a href="/" class="nav-logo">AK<span>.</span></a>
      <ul class="nav-links">
        <li><a href="/">Anasayfa</a></li>
        <li><a href="/#hakkimda">Hakkımda</a></li>
        <li><a href="/#hizmetler" class="active">Hizmetler</a></li>
        <li><a href="/blog.php">Blog</a></li>
      </ul>
      <a href="#iletisim" class="btn btn-primary btn-sm nav-cta">İletişime Geç</a>
      <button class="hamburger" aria-label="Menüyü aç"><span></span><span></span><span></span></button>
    </nav>
  </div>
</header>

<main>
  <section id="hizmet" class="post-hero">
    <div class="container service-page">
      <nav class="breadcrumb" aria-label="Sayfa yolu"><a href="/">Anasayfa</a> / <a href="/#hizmetler">Hizmetler</a> / <span aria-current="page"><?= e($s['name']) ?></span></nav>
      <h1 class="post-title"><?= e($s['title']) ?></h1>
      <p class="post-excerpt"><?= e($s['lead']) ?></p>
      <div class="hero-actions">
        <a href="#iletisim" class="btn btn-primary btn-lg">Ücretsiz Ön Görüşme Al</a>
        <?php if ($wa): ?><a href="<?= e($wa) ?>" class="btn btn-outline btn-lg" target="_blank" rel="noopener">WhatsApp'tan Yaz</a><?php endif; ?>
      </div>
    </div>
  </section>

  <div class="container service-page">
    <div class="post-content">
      <h2>Kimler için uygun?</h2>
      <ul><?php foreach ($s['fit'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul>

      <h2>Neler yapıyorum?</h2>
      <dl class="service-steps">
        <?php foreach ($s['include'] as $k => $v): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?>
      </dl>

      <h2>Nasıl başlıyoruz?</h2>
      <p>Önce işletmenizi, hedefinizi ve mevcut reklam durumunuzu konuştuğumuz ücretsiz bir ön görüşme yapıyoruz. Size uygunsa kapsamı ve sabit aylık ücreti netleştiriyoruz. En az 3 ay çalışmayı öneriyorum, çünkü Meta'nın öğrenme süreci zaman alıyor; uzun vadeli taahhüt zorunluluğu yok.</p>

      <h2>Sık sorulan sorular</h2>
      <?php foreach ($s['faq'] as $q => $a): ?><h3><?= e($q) ?></h3><p><?= e($a) ?></p><?php endforeach; ?>

      <h2>Diğer hizmetler</h2>
      <ul>
        <?php foreach ($services as $slug => $o): if ($slug === $service) continue; ?><li><a href="/hizmetler/<?= e($slug) ?>"><?= e($o['name']) ?></a></li><?php endforeach; ?>
      </ul>
    </div>
  </div>

  <section id="iletisim" class="section" style="background:var(--bg2)">
    <div class="container service-page">
      <div class="section-header">
        <h2>Ücretsiz Ön Görüşme</h2>
        <p>Kısaca anlatın, size nasıl yardımcı olabileceğimi konuşalım.</p>
      </div>
      <?php include __DIR__ . '/contact_form.php'; ?>
    </div>
  </section>
</main>

<footer>
  <div class="container">
    <div class="footer-bottom">
      <p>© <?= date('Y') ?> <?= e($site_name) ?>. Tüm hakları saklıdır.</p>
      <?= legal_links() ?>
    </div>
  </div>
</footer>

<?= whatsapp_float($cfg) ?>
<script src="/js/main.js?v=3"></script>
</body>
</html>
