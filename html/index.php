<?php
require_once __DIR__ . '/config.php';
$cfg = get_all_settings();
$site_name  = $cfg['site_name']    ?? 'Abdurrahman Kaya';
$site_title = $cfg['site_title']   ?? 'Yazılım Geliştirici & Teknoloji Danışmanı';
$site_desc  = $cfg['site_desc']    ?? '';
$hero_photo = $cfg['hero_photo']   ?? '';

// Son 3 yazı
try {
    $posts = db()->query("SELECT id,slug,title,excerpt,category,cover_image,created_at FROM posts WHERE published=1 ORDER BY created_at DESC LIMIT 3")->fetchAll();
} catch (Throwable) { $posts = []; }

$logos        = approved_references('logos');
$cases        = approved_references('cases');
$testimonials = approved_references('testimonials');
$wa           = whatsapp_url($cfg, 'Meta reklamları hakkında bilgi almak istiyorum.');

?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($site_name) ?> — <?= e($site_title) ?></title>
  <meta name="description" content="<?= e($site_desc) ?>">
  <meta name="author" content="<?= e($site_name) ?>">
  <meta name="google-site-verification" content="4IXuDcUOHpejV1x91x0rCQOTmmI1Y-qAeDoB4kc61Ng" />
  <link rel="canonical" href="<?= SITE_URL ?>/">
  <meta property="og:type"        content="website">
  <meta property="og:url"         content="<?= SITE_URL ?>/">
  <meta property="og:title"       content="<?= e($site_name) ?> — <?= e($site_title) ?>">
  <meta property="og:description" content="<?= e($site_desc) ?>">
  <?php if ($hero_photo): ?><meta property="og:image" content="<?= SITE_URL . e($hero_photo) ?>"><?php endif; ?>
  <meta name="twitter:card" content="summary_large_image">
  <?php
  $ldPerson = [
    '@context' => 'https://schema.org',
    '@type'    => 'Person',
    'name'     => $site_name,
    'url'      => SITE_URL,
    'jobTitle' => $site_title,
    'email'    => $cfg['site_email'] ?? '',
  ];
  $sameAs = array_filter([$cfg['linkedin'] ?? '', $cfg['github'] ?? '', $cfg['twitter'] ?? '', $cfg['instagram'] ?? '']);
  if ($sameAs) $ldPerson['sameAs'] = array_values($sameAs);
  if ($hero_photo) $ldPerson['image'] = SITE_URL . $hero_photo;
  ?>
  <script type="application/ld+json"><?= json_encode($ldPerson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
  <?php
  $ldBusiness = [
    '@context'        => 'https://schema.org',
    '@type'           => 'ProfessionalService',
    'name'            => $site_name . ' — Meta Reklam Danışmanlığı',
    'url'             => SITE_URL,
    'description'     => 'Facebook ve Instagram reklam yönetimi, Meta Ads optimizasyonu ve dijital pazarlama danışmanlığı.',
    'areaServed'      => 'TR',
    'serviceType'     => ['Facebook Reklam Yönetimi','Instagram Reklamcılığı','Meta Ads Danışmanlığı','E-Ticaret Reklamları'],
    'priceRange'      => '₺₺',
    'telephone'       => $cfg['phone'] ?? '',
    'email'           => $cfg['site_email'] ?? '',
    'sameAs'          => array_values(array_filter([$cfg['instagram'] ?? '', $cfg['linkedin'] ?? ''])),
  ];
  ?>
  <script type="application/ld+json"><?= json_encode($ldBusiness, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
  <link rel="icon" href="/favicon.svg?v=4" type="image/svg+xml">
  <meta name="theme-color" content="#0b1320">
  <link rel="preload" href="/fonts/schibsted-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/fonts/schibsted-latin-ext.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/css/style.css?v=29">
  <?= tracking_head() ?>
</head>
<body>

<div class="mobile-menu" role="dialog" aria-label="Navigasyon menüsü">
  <button class="mobile-close" aria-label="Kapat">✕</button>
  <a href="#anasayfa">Anasayfa</a>
  <?php if (has_references()): ?><a href="#referanslar">Referanslar</a><?php endif; ?>
  <a href="#hakkimda">Hakkımda</a>
  <a href="/blog.php">Blog</a>
  <a href="#iletisim" class="btn btn-primary" style="margin-top:.5rem;justify-content:center">İletişime geç</a>
</div>

<header id="header" role="banner">
  <div class="container">
    <nav class="nav-inner" aria-label="Ana navigasyon">
      <a href="/" class="nav-logo"><?= e($site_name) ?></a>
      <ul class="nav-links">
        <li><a href="#anasayfa">Anasayfa</a></li>
        <?php if (has_references()): ?><li><a href="#referanslar">Referanslar</a></li><?php endif; ?>
        <li><a href="#hakkimda">Hakkımda</a></li>
        <li><a href="/blog.php">Blog</a></li>
      </ul>
      <a href="#iletisim" class="btn btn-primary btn-sm nav-cta">İletişime geç</a>
      <button class="hamburger" aria-label="Menüyü aç"><span></span><span></span><span></span></button>
    </nav>
  </div>
</header>

<main>
<!-- ── Hero ── -->
<section id="anasayfa" class="hero">
  <div class="container hero-grid">
    <div class="hero-content">
      <p class="hero-role"><?= e($cfg['hero_title'] ?? 'Facebook & Meta Reklam Uzmanı') ?></p>
      <h1>Reklama ne harcadığınızı biliyorsunuz.<br>Ne kazandırdığını da görün.</h1>
      <p class="hero-promise"><?= e(($cfg['hero_promise'] ?? '') ?: HERO_PROMISE_DEFAULT) ?></p>
      <div class="hero-actions">
        <a href="#iletisim" class="btn btn-primary btn-lg">Ücretsiz ön görüşme al</a>
        <?php if ($wa): ?><a href="<?= e($wa) ?>" class="text-link" target="_blank" rel="noopener">WhatsApp'tan yaz</a><?php endif; ?>
      </div>
      <dl class="hero-stats">
        <div><dt>Deneyim</dt><dd><?= (int)($cfg['stat_years'] ?? 5) ?>+ yıl</dd></div>
        <div><dt>Tamamlanan proje</dt><dd><?= (int)($cfg['stat_projects'] ?? 50) ?>+</dd></div>
        <div><dt>Müşteri</dt><dd><?= (int)($cfg['stat_clients'] ?? 30) ?>+</dd></div>
      </dl>
    </div>
    <?php if ($hero_photo): ?>
    <div class="hero-photo"><img src="<?= e(image_url($hero_photo, 960)) ?>" srcset="<?= e(image_url($hero_photo, 640)) ?> 640w, <?= e(image_url($hero_photo, 960)) ?> 960w" sizes="(max-width: 768px) 92vw, 480px" alt="<?= e($site_name) ?>, bilgisayar başında çalışırken" width="960" height="1200" fetchpriority="high"></div>
    <?php endif; ?>
  </div>
</section>

<!-- ── Referanslar (admin > Referanslar) ── -->
<?php if ($logos || $cases || $testimonials): ?>
<section id="referanslar" class="section on-cream">
  <div class="container">
    <h2>Birlikte çalıştığım markalar</h2>
    <?php if ($logos): ?>
    <?php
    // Six or more logos scroll in a loop. The second list only closes the loop, so it is hidden from screen readers.
    $moving = count($logos) >= 6;
    ?>
    <div class="<?= $moving ? 'logo-marquee' : '' ?>"<?php if ($moving): ?> style="--loop: <?= count($logos) * 5 ?>s"<?php endif; ?>>
      <?php foreach ($moving ? [false, true] : [false] as $copy): ?>
      <ul class="logos"<?= $copy ? ' aria-hidden="true"' : '' ?>>
        <?php foreach ($logos as $l): $mark = $l['image'] ? '<img src="' . e(image_url($l['image'], 420)) . '" alt="' . ($copy ? '' : e($l['name'])) . '" decoding="async" fetchpriority="low">' : e($l['name']); ?>
        <li><?php if ($l['link']): ?><a href="<?= e($l['link']) ?>" target="_blank" rel="noopener nofollow"<?= $copy ? ' tabindex="-1"' : '' ?>><?= $mark ?></a><?php else: ?><?= $mark ?><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($cases): ?>
    <div class="cases-grid">
      <?php foreach ($cases as $c): ?>
      <article>
        <?php if ($c['image']): ?><img src="<?= e(image_url($c['image'], 960)) ?>" alt="<?= e($c['client']) ?> reklam sonuçları" loading="lazy"><?php endif; ?>
        <h3><?= e($c['client']) ?></h3>
        <?php if ($meta = implode(', ', array_filter([$c['sector'], $c['period']]))): ?><p class="case-meta"><?= e($meta) ?></p><?php endif; ?>
        <?php if ($c['result']): ?><p class="case-result"><?= e($c['result']) ?></p><?php endif; ?>
        <?php if ($c['before']): ?><p><strong>Başlangıç:</strong> <?= e($c['before']) ?></p><?php endif; ?>
        <?php if ($c['work']): ?><p><strong>Yapılanlar:</strong> <?= e($c['work']) ?></p><?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($testimonials): ?>
    <div class="quotes">
      <?php foreach ($testimonials as $r): ?>
      <figure>
        <blockquote><?= e($r['text']) ?></blockquote>
        <figcaption>
          <?php if ($r['image']): ?><img src="<?= e(image_url($r['image'], 96)) ?>" alt="" width="44" height="44" loading="lazy"><?php endif; ?>
          <span><strong><?= e($r['name']) ?></strong><?php if ($r['role'] || $r['link']): ?><br><?php if ($r['link']): ?><a href="<?= e($r['link']) ?>" class="text-link" target="_blank" rel="noopener nofollow"><?= e($r['role'] ?: $r['link']) ?></a><?php else: ?><?= e($r['role']) ?><?php endif; ?><?php endif; ?></span>
        </figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- ── Tanıdık durumlar ── -->
<section class="section on-cream">
  <div class="container">
    <h2>Hangisi size tanıdık?</h2>
    <div class="cards">
      <article>
        <h3>“Para gidiyor, karşılığını göremiyorum.”</h3>
        <p>Önce ölçümü düzeltirim. Hangi reklamın müşteri getirdiğini gördüğünüzde bütçe kararı da kolaylaşır.</p>
      </article>
      <article>
        <h3>“Beğeni çok, satın alan yok.”</h3>
        <p>Beğenen kişiyle satın alan kişi çoğu zaman aynı değil. Reklamı beğeniye değil, satışa ve gelen taleplere göre kurarım.</p>
      </article>
      <article>
        <h3>“Denedim, bende işe yaramadı.”</h3>
        <p>O denemeden kalan veri işe yarar. Neyin tutmadığını oradan görür, aynı parayı ikinci kez aynı yere harcamayız.</p>
      </article>
    </div>
  </div>
</section>

<!-- ── Örnek sonuç ekranı ── -->
<section class="section">
  <div class="container split">
    <div>
      <h2>Reklam hesabınızı açtığınızı düşünün.</h2>
      <p>Ne harcadığınız, kaç kişinin size ulaştığı ve hangi reklamın çalıştığı önünüzde. Ne anlama geldiğini kimseye sormanız gerekmiyor.</p>
      <p>Bütçeyi nereye ayıracağınıza tahminle değil, bu sayılara bakarak karar veriyorsunuz.</p>
      <a href="#iletisim" class="btn btn-primary btn-lg">Ücretsiz ön görüşme al</a>
    </div>
    <figure class="report">
      <figcaption><strong>Reklam sonuçları</strong><span>Örnek veriler</span></figcaption>
      <dl class="report-sum">
        <div><dt>Harcama</dt><dd>20.000 ₺</dd></div>
        <div><dt>Gelen talep</dt><dd>80</dd></div>
        <div><dt>Talep başına</dt><dd>250 ₺</dd></div>
      </dl>
      <ul class="report-ads">
        <li><span>Müşteri videosu</span><b>45 talep</b><i style="width:100%"></i></li>
        <li><span>Ürün görseli</span><b>27 talep</b><i style="width:60%"></i></li>
        <li class="off"><span>Genel tanıtım, durduruldu</span><b>8 talep</b><i style="width:18%"></i></li>
      </ul>
    </figure>
  </div>
</section>

<!-- ── Hakkımda ── -->
<section id="hakkimda" class="section on-cream">
  <div class="container about-text">
    <h2>Hakkımda</h2>
    <p><?= nl2br(e($cfg['about_text'] ?? '')) ?></p>
  </div>
</section>

<!-- ── Blog ── -->
<?php if ($posts): ?>
<section id="blog" class="section section-line">
  <div class="container">
    <div class="blog-head">
      <h2>Son yazılar</h2>
      <a href="/blog.php" class="text-link">Tüm yazılar</a>
    </div>
    <ul class="blog-columns">
      <?php foreach ($posts as $p): ?>
      <li>
        <time class="post-list-meta" datetime="<?= e(substr($p['created_at'], 0, 10)) ?>"><?= format_date($p['created_at']) ?></time>
        <h3><a href="/blog/<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h3>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<!-- ── İletişim ── -->
<section id="iletisim" class="section section-alt">
  <div class="container">
    <div class="section-header">
      <h2>Üç ay sonra neyin değişmesini istersiniz?</h2>
      <p>Bir iki cümleyle yazın. Ücretsiz ön görüşmede bunun reklamla mümkün olup olmadığını açıkça söylerim.</p>
    </div>
    <div class="contact-grid">
      <div class="contact-info">
        <?php if ($cfg['site_email'] ?? ''): ?>
        <div class="contact-item">
          <div><strong>E-posta</strong><a href="mailto:<?= e($cfg['site_email']) ?>"><?= e($cfg['site_email']) ?></a></div>
        </div>
        <?php endif; ?>
        <?php if ($cfg['phone'] ?? ''): ?>
        <div class="contact-item">
          <div><strong>Telefon</strong><a href="tel:<?= e(preg_replace('/\s/', '', $cfg['phone'])) ?>"><?= e($cfg['phone']) ?></a></div>
        </div>
        <?php endif; ?>
        <?php if ($cfg['whatsapp'] ?? ''): ?>
        <div class="contact-item">
          <div><strong>WhatsApp</strong><a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', $cfg['whatsapp'])) ?>" target="_blank" rel="noopener">Mesaj gönder</a></div>
        </div>
        <?php endif; ?>
        <div class="contact-item">
          <div><strong>Konum</strong><?= e($cfg['address'] ?? 'İstanbul, Türkiye') ?></div>
        </div>
        <div class="contact-item">
          <div><strong>Çalışma saatleri</strong>Hafta içi 09:00 – 18:00</div>
        </div>
        <div class="contact-social">
          <?php if ($cfg['linkedin']  ?? ''): ?><a href="<?= e($cfg['linkedin'])  ?>" class="social-link" target="_blank" rel="noopener" aria-label="LinkedIn">in</a><?php endif; ?>
          <?php if ($cfg['github']    ?? ''): ?><a href="<?= e($cfg['github'])    ?>" class="social-link" target="_blank" rel="noopener" aria-label="GitHub">gh</a><?php endif; ?>
          <?php if ($cfg['twitter']   ?? ''): ?><a href="<?= e($cfg['twitter'])   ?>" class="social-link" target="_blank" rel="noopener" aria-label="Twitter">𝕏</a><?php endif; ?>
          <?php if ($cfg['instagram'] ?? ''): ?><a href="<?= e($cfg['instagram']) ?>" class="social-link" target="_blank" rel="noopener" aria-label="Instagram"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a><?php endif; ?>
        </div>
      </div>

<?php $service = ''; include __DIR__ . '/contact_form.php'; ?>
    </div>
  </div>
</section>
</main>

<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="/" class="nav-logo"><?= e($site_name) ?></a>
        <p><?= e($site_desc) ?></p>
      </div>
      <div class="footer-col">
        <h4>Sayfalar</h4>
        <ul>
          <li><a href="#anasayfa">Anasayfa</a></li>
          <?php if (has_references()): ?><li><a href="#referanslar">Referanslar</a></li><?php endif; ?>
          <li><a href="#hakkimda">Hakkımda</a></li>
          <li><a href="/blog.php">Blog</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Hizmetler</h4>
        <ul>
          <?php foreach (require __DIR__ . '/services.php' as $slug => $s): ?><li><a href="/hizmetler/<?= e($slug) ?>"><?= e($s['name']) ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-col">
        <h4>İletişim</h4>
        <ul>
          <li><a href="mailto:<?= e($cfg['site_email'] ?? '') ?>"><?= e($cfg['site_email'] ?? '') ?></a></li>
          <?php if ($cfg['linkedin'] ?? ''): ?><li><a href="<?= e($cfg['linkedin']) ?>" target="_blank" rel="noopener">LinkedIn</a></li><?php endif; ?>
          <?php if ($cfg['github']   ?? ''): ?><li><a href="<?= e($cfg['github'])   ?>" target="_blank" rel="noopener">GitHub</a></li><?php endif; ?>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© <?= date('Y') ?> <?= e($site_name) ?>. Tüm hakları saklıdır.</p>
      <?= legal_links() ?>
      <div class="social-links">
        <?php if ($cfg['linkedin']  ?? ''): ?><a href="<?= e($cfg['linkedin'])  ?>" class="social-link social-link--named" aria-label="LinkedIn"  target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg><span>LinkedIn</span></a><?php endif; ?>
        <?php if ($cfg['github']    ?? ''): ?><a href="<?= e($cfg['github'])    ?>" class="social-link social-link--named" aria-label="GitHub"    target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg><span>GitHub</span></a><?php endif; ?>
        <?php if ($cfg['twitter']   ?? ''): ?><a href="<?= e($cfg['twitter'])   ?>" class="social-link social-link--named" aria-label="Twitter"   target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.747l7.73-8.835L1.254 2.25H8.08l4.259 5.63L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg><span>X (Twitter)</span></a><?php endif; ?>
        <?php if ($cfg['instagram'] ?? ''): ?><a href="<?= e($cfg['instagram']) ?>" class="social-link social-link--named" aria-label="Instagram" target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg><span>@dijitalinsani</span></a><?php endif; ?>
      </div>
    </div>
  </div>
</footer>

<?= whatsapp_float($cfg) ?>
<script src="/js/main.js?v=5"></script>
</body>
</html>
