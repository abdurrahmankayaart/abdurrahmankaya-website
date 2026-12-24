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

$approved     = fn(string $key): array => array_filter(json_setting($key), fn($r) => !empty($r['approved']));
$cases        = $approved('cases');
$testimonials = $approved('testimonials');
$wa           = whatsapp_url($cfg, 'Meta reklamları hakkında bilgi almak istiyorum.');

$skills = array_filter(array_map('trim', explode(',', $cfg['skills'] ?? '')));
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
  <script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'FAQPage',
    'mainEntity' => [
      ['@type'=>'Question','name'=>'Minimum reklam bütçesi ne kadar olmalı?','acceptedAnswer'=>['@type'=>'Answer','text'=>'Facebook ve Instagram reklamları için işe yarar sonuçlar alabilmek adına aylık minimum 3.000–5.000 ₺ reklam bütçesi öneriyorum. Bütçeyi hedef, sektör ve rekabete göre birlikte belirleyebiliriz.']],
      ['@type'=>'Question','name'=>'İlk sonuçları ne zaman görürüm?','acceptedAnswer'=>['@type'=>'Answer','text'=>'Meta algoritması yeni kampanyalarda öğrenme sürecine ihtiyaç duyar. Genellikle ilk ayın sonunda net bir tablo ortaya çıkar ve 2-3. aydan itibaren kampanyalar tam verimde çalışmaya başlar.']],
      ['@type'=>'Question','name'=>'Reklam yönetim ücreti nasıl belirleniyor?','acceptedAnswer'=>['@type'=>'Answer','text'=>'Ücret; reklam bütçenize, kampanya sayısına ve hizmet kapsamına göre değişir. Aylık sabit yönetim ücreti modeli uyguluyorum. Kesin fiyat için ücretsiz ön görüşme talep edebilirsiniz.']],
      ['@type'=>'Question','name'=>'Mevcut reklam hesabımı devredebilir miyim?','acceptedAnswer'=>['@type'=>'Answer','text'=>'Evet, mevcut Business Manager hesabınıza ortak erişim alarak çalışabiliriz. Hesabınız her zaman sizin kontrolünüzde kalır.']],
      ['@type'=>'Question','name'=>'Sözleşme süresi var mı?','acceptedAnswer'=>['@type'=>'Answer','text'=>'Minimum 3 aylık çalışma öneriyorum çünkü Meta algoritmasının öğrenme süreci zaman alıyor. Ancak uzun vadeli taahhüt zorunluluğu yoktur.']],
    ],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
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
  <a href="#anasayfa">Anasayfa</a>
  <a href="#hakkimda">Hakkımda</a>
  <a href="#hizmetler">Hizmetler</a>
  <a href="/blog.php">Blog</a>
  <a href="#iletisim" class="btn btn-primary" style="margin-top:.5rem;justify-content:center">İletişime Geç</a>
</div>

<header id="header" role="banner">
  <div class="container">
    <nav class="nav-inner" aria-label="Ana navigasyon">
      <a href="/" class="nav-logo">AK<span>.</span></a>
      <ul class="nav-links">
        <li><a href="#anasayfa">Anasayfa</a></li>
        <li><a href="#hakkimda">Hakkımda</a></li>
        <li><a href="#hizmetler">Hizmetler</a></li>
        <li><a href="/blog.php">Blog</a></li>
      </ul>
      <a href="#iletisim" class="btn btn-primary btn-sm nav-cta">İletişime Geç</a>
      <button class="hamburger" aria-label="Menüyü aç"><span></span><span></span><span></span></button>
    </nav>
  </div>
</header>

<main>
<!-- ── Hero ── -->
<section id="anasayfa" class="hero">
  <div class="container">
    <div class="hero-grid">
      <div class="hero-content">
        <div class="hero-badge animate-up">
          <span class="hero-badge-dot"></span>
          <?= e($site_title) ?>
        </div>
        <h1 class="animate-up delay-1"><?= e($cfg['hero_title'] ?? 'Facebook & Meta Reklam Uzmanı') ?></h1>
        <p class="hero-promise animate-up delay-1"><?= e(($cfg['hero_promise'] ?? '') ?: HERO_PROMISE_DEFAULT) ?></p>
        <p class="hero-desc animate-up delay-2"><?= e($cfg['hero_subtitle'] ?? '') ?></p>
        <div class="hero-actions animate-up delay-3">
          <a href="#iletisim" class="btn btn-primary btn-lg">Ücretsiz Ön Görüşme Al</a>
          <?php if ($wa): ?><a href="<?= e($wa) ?>" class="btn btn-outline btn-lg" target="_blank" rel="noopener">WhatsApp'tan Yaz</a><?php endif; ?>
        </div>
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="hero-stat-num" data-counter data-target="<?= (int)($cfg['stat_years'] ?? 5) ?>" data-suffix="+">0</div>
            <div class="hero-stat-lbl">Yıl Deneyim</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-num" data-counter data-target="<?= (int)($cfg['stat_projects'] ?? 50) ?>" data-suffix="+">0</div>
            <div class="hero-stat-lbl">Tamamlanan Proje</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-num" data-counter data-target="<?= (int)($cfg['stat_clients'] ?? 30) ?>" data-suffix="+">0</div>
            <div class="hero-stat-lbl">Mutlu Müşteri</div>
          </div>
        </div>
      </div>
      <div class="hero-img-wrap animate-up delay-2">
        <div class="hero-img-ring">
          <div class="hero-img-inner">
            <?php if ($hero_photo): ?>
              <img src="<?= e($hero_photo) ?>" alt="<?= e($site_name) ?>">
            <?php else: ?>
              <div class="hero-placeholder">👨‍💻</div>
            <?php endif; ?>
          </div>
        </div>
        <div class="hero-float-badge top-right">✅ <?= (int)($cfg['stat_years'] ?? 5) ?>+ Yıl Deneyim</div>
        <div class="hero-float-badge bottom-left">⭐ <?= (int)($cfg['stat_projects'] ?? 50) ?>+ Proje</div>
      </div>
    </div>
  </div>
</section>

<!-- ── Güven Rozetleri ── -->
<section class="trust-bar" aria-label="Uzmanlık alanları">
  <div class="container">
    <div class="trust-grid">
      <div class="trust-item" data-reveal><span class="trust-icon">🎯</span><span>Meta Ads Uzmanı</span></div>
      <div class="trust-item" data-reveal><span class="trust-icon">📘</span><span>Facebook Reklamcılığı</span></div>
      <div class="trust-item" data-reveal><span class="trust-icon">📸</span><span>Instagram Reklamları</span></div>
      <div class="trust-item" data-reveal><span class="trust-icon">📊</span><span>Reklam Hesabı Yönetimi</span></div>
      <div class="trust-item" data-reveal><span class="trust-icon">🚀</span><span>Advantage+ &amp; Andromeda</span></div>
    </div>
  </div>
</section>

<!-- ── Hizmetler ── -->
<section id="hizmetler" class="section">
  <div class="container">
    <div class="section-header">
      <span class="badge badge-accent" data-reveal>Hizmetler</span>
      <h2 data-reveal>Size Nasıl Yardımcı Olabilirim?</h2>
      <p data-reveal>Facebook ve Instagram reklamlarınızı profesyonel bir şekilde yöneterek işletmenizi büyütüyorum.</p>
    </div>
    <div class="services-grid">
      <?php foreach (require __DIR__ . '/services.php' as $slug => $s): ?>
      <div class="service-card" data-reveal>
        <div class="service-icon"><?= $s['icon'] ?></div>
        <h3><?= e($s['name']) ?></h3>
        <p><?= e($s['card']) ?></p>
        <a href="/hizmetler/<?= e($slug) ?>" class="learn-more" aria-label="Detaylı İncele: <?= e($s['name']) ?>">Detaylı İncele →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Çalışma Süreci ── -->
<section id="surec" class="section" style="background:var(--bg2)">
  <div class="container">
    <div class="section-header">
      <span class="badge badge-accent" data-reveal>Süreç</span>
      <h2 data-reveal>Nasıl Çalışıyoruz?</h2>
      <p data-reveal>Reklam yönetimi sürecimiz şeffaf, hızlı ve sonuç odaklıdır.</p>
    </div>
    <div class="process-grid">
      <div class="process-step" data-reveal>
        <div class="process-num">01</div>
        <h3>Ücretsiz Ön Görüşme</h3>
        <p>İşletmenizi, hedeflerinizi ve mevcut reklam durumunuzu analiz ediyoruz. İlk görüşme tamamen ücretsiz.</p>
      </div>
      <div class="process-step" data-reveal>
        <div class="process-num">02</div>
        <h3>Strateji & Planlama</h3>
        <p>Hedef kitle, bütçe ve kampanya yapısını belirliyoruz. Rakip analizi ve pazar araştırmasıyla sağlam bir strateji oluşturuyoruz.</p>
      </div>
      <div class="process-step" data-reveal>
        <div class="process-num">03</div>
        <h3>Kampanya Yayını</h3>
        <p>Reklam materyallerini hazırlıyor, kampanyaları yayına alıyor ve ilk verileri takip ediyoruz.</p>
      </div>
      <div class="process-step" data-reveal>
        <div class="process-num">04</div>
        <h3>Optimizasyon & Rapor</h3>
        <p>Haftalık optimizasyon ve aylık detaylı raporlarla kampanyalarınızı sürekli geliştiriyoruz.</p>
      </div>
    </div>
  </div>
</section>

<!-- ── Hakkımda ── -->
<section id="hakkimda" class="section" style="background:var(--bg)">
  <div class="container">
    <div class="about-grid">
      <div class="about-image" data-reveal>
        <?php if ($hero_photo): ?>
          <img src="<?= e($hero_photo) ?>" alt="<?= e($site_name) ?>">
        <?php else: ?>
          <div class="about-placeholder">👨‍💻</div>
        <?php endif; ?>
      </div>
      <div class="about-content">
        <span class="badge badge-accent" data-reveal>Hakkımda</span>
        <h2 data-reveal>Merhaba, Ben <?= e($site_name) ?></h2>
        <p data-reveal><?= nl2br(e($cfg['about_text'] ?? '')) ?></p>
        <?php if ($skills): ?>
        <div class="skills-list" data-reveal>
          <?php foreach ($skills as $skill): ?>
            <span class="skill-tag"><?= e($skill) ?></span>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <a href="#iletisim" class="btn btn-primary" data-reveal>İletişime Geç</a>
      </div>
    </div>
  </div>
</section>

<!-- ── Vakalar (admin > Referanslar) ── -->
<?php if ($cases): ?>
<section id="vakalar" class="section" style="background:var(--bg2)">
  <div class="container">
    <div class="section-header">
      <span class="badge badge-accent" data-reveal>Vakalar</span>
      <h2 data-reveal>Yapılan İş ve Sonucu</h2>
    </div>
    <div class="cases-grid">
      <?php foreach ($cases as $c): ?>
      <article class="case-card" data-reveal>
        <?php if ($c['image']): ?><img src="<?= e($c['image']) ?>" alt="<?= e($c['client']) ?> reklam sonuçları" loading="lazy"><?php endif; ?>
        <h3><?= e($c['client']) ?></h3>
        <p class="case-meta"><?= e(implode(' · ', array_filter([$c['sector'], $c['period']]))) ?></p>
        <?php if ($c['result']): ?><p class="case-result"><?= e($c['result']) ?></p><?php endif; ?>
        <?php if ($c['before']): ?><p><strong>Başlangıç:</strong> <?= e($c['before']) ?></p><?php endif; ?>
        <?php if ($c['work']): ?><p><strong>Yapılanlar:</strong> <?= e($c['work']) ?></p><?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ── Müşteri yorumları (admin > Referanslar) ── -->
<?php if ($testimonials): ?>
<section id="referanslar" class="section" style="background:var(--bg2)">
  <div class="container">
    <div class="section-header">
      <span class="badge badge-accent" data-reveal>Referanslar</span>
      <h2 data-reveal>Müşterilerim Ne Diyor?</h2>
    </div>
    <div class="testimonials-grid">
      <?php foreach ($testimonials as $r): ?>
      <div class="testimonial-card" data-reveal>
        <p><?= e($r['text']) ?></p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><?php if ($r['image']): ?><img src="<?= e($r['image']) ?>" alt=""><?php else: ?><?= e(mb_substr($r['name'], 0, 1)) ?><?php endif; ?></div>
          <div>
            <strong><?= e($r['name']) ?></strong>
            <span><?php if ($r['link']): ?><a href="<?= e($r['link']) ?>" target="_blank" rel="noopener nofollow"><?= e($r['role'] ?: $r['link']) ?></a><?php else: ?><?= e($r['role']) ?><?php endif; ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ── Blog ── -->
<?php if ($posts): ?>
<section id="blog" class="section">
  <div class="container">
    <div class="section-header">
      <span class="badge badge-accent" data-reveal>Blog</span>
      <h2 data-reveal>Son Yazılar</h2>
      <p data-reveal>Facebook & Instagram reklamcılığı, Meta Ads stratejileri ve dijital pazarlama hakkında pratik içgörüler.</p>
    </div>
    <div class="blog-grid">
      <?php foreach ($posts as $p): ?>
      <article class="blog-card" data-reveal>
        <a href="/blog/<?= e($p['slug']) ?>">
          <div class="blog-card-img">
            <?php if ($p['cover_image']): ?>
              <img src="<?= e($p['cover_image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
            <?php else: ?>
              <div class="blog-card-img-placeholder">📝</div>
            <?php endif; ?>
          </div>
        </a>
        <div class="blog-card-body">
          <div class="blog-card-meta">
            <span class="badge badge-accent"><?= e($p['category']) ?></span>
            <time><?= format_date($p['created_at']) ?></time>
          </div>
          <a href="/blog/<?= e($p['slug']) ?>"><h3><?= e($p['title']) ?></h3></a>
          <p><?= e($p['excerpt'] ?? '') ?></p>
          <div class="blog-card-footer">
            <a href="/blog/<?= e($p['slug']) ?>" class="read-more">Okumaya Devam →</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:2.5rem" data-reveal>
      <a href="/blog.php" class="btn btn-outline">Tüm Yazıları Gör</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ── SSS ── -->
<section id="sss" class="section">
  <div class="container">
    <div class="section-header">
      <span class="badge badge-accent" data-reveal>SSS</span>
      <h2 data-reveal>Sık Sorulan Sorular</h2>
      <p data-reveal>Aklınızdaki soruların cevapları burada.</p>
    </div>
    <div class="faq-list" data-reveal>
      <div class="faq-item">
        <button class="faq-q">Minimum reklam bütçesi ne kadar olmalı?</button>
        <div class="faq-a"><p>Facebook ve Instagram reklamları için işe yarar sonuçlar alabilmek adına aylık minimum 3.000–5.000 ₺ reklam bütçesi öneriyorum. E-ticaret işletmeleri için bu rakam biraz daha yüksek olabilir. Bütçeyi hedef, sektör ve rekabete göre birlikte belirleyebiliriz.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">İlk sonuçları ne zaman görürüm?</button>
        <div class="faq-a"><p>Meta algoritması yeni kampanyalarda öğrenme sürecine ihtiyaç duyar. İlk 2 hafta veri toplama dönemidir. Genellikle ilk ayın sonunda net bir tablo ortaya çıkar ve 2-3. aydan itibaren kampanyalar tam verimde çalışmaya başlar.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">Reklam yönetim ücreti nasıl belirleniyor?</button>
        <div class="faq-a"><p>Ücret; reklam bütçenize, kampanya sayısına ve hizmet kapsamına göre değişir. Aylık sabit yönetim ücreti modeli uyguluyorum. Kesin fiyat için ücretsiz ön görüşme talep edebilirsiniz.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">Mevcut reklam hesabımı devredebilir miyim?</button>
        <div class="faq-a"><p>Evet, mevcut Business Manager hesabınıza ortak erişim alarak çalışabiliriz. Böylece tüm geçmiş veriler ve piksel birikimi korunmuş olur. Hesabınız her zaman sizin kontrolünüzde kalır.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">Hangi sektörlerde deneyiminiz var?</button>
        <div class="faq-a"><p>E-ticaret, güzellik & estetik, eğitim, gayrimenkul, restoran & kafe ve hizmet sektörlerinde deneyimim bulunuyor. Her sektörün dinamiği farklı olduğundan sektöre özel strateji oluşturuyorum.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">Sözleşme süresi var mı?</button>
        <div class="faq-a"><p>Minimum 3 aylık çalışma öneriyorum çünkü Meta algoritmasının öğrenme süreci zaman alıyor. Ancak uzun vadeli taahhüt zorunluluğu yoktur. Her ay açık iletişimle devam ediyoruz.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ── İletişim ── -->
<section id="iletisim" class="section" style="background:var(--bg2)">
  <div class="container">
    <div class="section-header">
      <span class="badge badge-accent" data-reveal>İletişim</span>
      <h2 data-reveal>Reklam Danışmanlığı İçin İletişime Geçin</h2>
      <p data-reveal>Facebook ve Instagram reklamlarınız için ücretsiz ön görüşme talep edin. Hemen iletişime geçelim.</p>
    </div>
    <div class="contact-grid" data-reveal>
      <div class="contact-info">
        <?php if ($cfg['site_email'] ?? ''): ?>
        <div class="contact-item">
          <div class="contact-icon">✉️</div>
          <div><strong>E-posta</strong><br><a href="mailto:<?= e($cfg['site_email']) ?>"><?= e($cfg['site_email']) ?></a></div>
        </div>
        <?php endif; ?>
        <?php if ($cfg['phone'] ?? ''): ?>
        <div class="contact-item">
          <div class="contact-icon">📞</div>
          <div><strong>Telefon</strong><br><a href="tel:<?= e(preg_replace('/\s/', '', $cfg['phone'])) ?>"><?= e($cfg['phone']) ?></a></div>
        </div>
        <?php endif; ?>
        <?php if ($cfg['whatsapp'] ?? ''): ?>
        <div class="contact-item">
          <div class="contact-icon">💬</div>
          <div><strong>WhatsApp</strong><br><a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', $cfg['whatsapp'])) ?>" target="_blank" rel="noopener">Mesaj Gönder</a></div>
        </div>
        <?php endif; ?>
        <div class="contact-item">
          <div class="contact-icon">📍</div>
          <div><strong>Konum</strong><br><?= e($cfg['address'] ?? 'İstanbul, Türkiye') ?></div>
        </div>
        <div class="contact-item">
          <div class="contact-icon">🕐</div>
          <div><strong>Çalışma Saatleri</strong><br>Hafta içi 09:00 – 18:00</div>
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
        <a href="/" class="nav-logo" style="font-size:1.25rem">AK<span>.</span></a>
        <p><?= e($site_desc) ?></p>
      </div>
      <div class="footer-col">
        <h4>Hızlı Linkler</h4>
        <ul>
          <li><a href="#anasayfa">Anasayfa</a></li>
          <li><a href="#hakkimda">Hakkımda</a></li>
          <li><a href="#hizmetler">Hizmetler</a></li>
          <li><a href="/blog.php">Blog</a></li>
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
<script src="/js/main.js?v=3"></script>
</body>
</html>
