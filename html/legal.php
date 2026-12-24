<?php
require_once __DIR__ . '/config.php';
$cfg       = get_all_settings();
$site_name = $cfg['site_name']  ?? 'Abdurrahman Kaya';
$email     = $cfg['site_email'] ?? '';
$address   = $cfg['address']    ?? '';
$titles    = ['kvkk' => 'KVKK Aydınlatma Metni', 'cerez-politikasi' => 'Çerez Politikası'];
$page      = $_GET['page'] ?? '';
if (!is_string($page) || !isset($titles[$page])) { include __DIR__ . '/404.php'; exit; }
$title = $titles[$page];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> — <?= e($site_name) ?></title>
  <link rel="canonical" href="<?= SITE_URL ?>/<?= e($page) ?>">
  <link rel="icon" href="/favicon.svg?v=3" type="image/svg+xml">
  <meta name="theme-color" content="#111a28">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css?v=22">
  <?= tracking_head() ?>
</head>
<body>

<div class="mobile-menu">
  <button class="mobile-close" aria-label="Kapat">✕</button>
  <a href="/">Anasayfa</a>
  <a href="/blog.php">Blog</a>
</div>

<header id="header">
  <div class="container">
    <nav class="nav-inner">
      <a href="/" class="nav-logo"><?= e($site_name) ?></a>
      <ul class="nav-links">
        <li><a href="/">Anasayfa</a></li>
        <li><a href="/blog.php">Blog</a></li>
      </ul>
      <a href="/#iletisim" class="btn btn-primary btn-sm nav-cta">İletişime geç</a>
      <button class="hamburger" aria-label="Menüyü aç"><span></span><span></span><span></span></button>
    </nav>
  </div>
</header>

<main>
  <div class="post-hero">
    <div class="container" style="max-width:860px">
      <h1 class="post-title"><?= e($title) ?></h1>
    </div>
  </div>
  <div class="container" style="max-width:860px;padding-bottom:4rem">
    <div class="post-content">
<?php if ($page === 'kvkk'): ?>
      <p>Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu'nun (KVKK) 10. maddesi uyarınca, bu siteyi ziyaret eden ve iletişime geçen kişileri bilgilendirmek için hazırlanmıştır.</p>

      <h2>Veri sorumlusu</h2>
      <p><?= e($site_name) ?><?= $address ? ', ' . e($address) : '' ?><br>E-posta: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>

      <h2>İşlenen veriler, amaçlar ve hukuki sebepler</h2>
      <div class="legal-table"><table>
        <thead><tr><th>Veri</th><th>Amaç</th><th>Hukuki sebep</th></tr></thead>
        <tbody>
          <tr><td>Ad soyad, e-posta, telefon (isteğe bağlı), sektör, aylık reklam bütçesi aralığı ve mesaj içeriği</td><td>Talebinizi yanıtlamak, ön görüşme ve teklif sürecini yürütmek</td><td>Sözleşmenin kurulması için gerekli olması (m. 5/2-c) ve meşru menfaat (m. 5/2-f)</td></tr>
          <tr><td>IP adresi, tarayıcı bilgisi, istek kayıtları</td><td>Sitenin çalışması ve güvenliği</td><td>Meşru menfaat (m. 5/2-f)</td></tr>
          <tr><td>Google Analytics çerez kimliği, ziyaret ve tıklama bilgileri</td><td>Site kullanımını ölçmek</td><td>Açık rıza (m. 5/1)</td></tr>
          <tr><td>Meta çerez kimlikleri, ziyaret ve tıklama bilgileri; form gönderirseniz e-posta, telefon ve ad soyadınızın SHA-256 ile özetlenmiş hali, IP adresi ve tarayıcı bilgisi</td><td>Reklam sonuçlarını ölçmek ve reklam hedeflemek</td><td>Açık rıza (m. 5/1)</td></tr>
        </tbody>
      </table></div>

      <h2>Toplama yöntemi</h2>
      <p>Veriler, iletişim formu, e-posta, telefon ve WhatsApp üzerinden sizin iletmenizle; teknik kayıtlar ve izin verdiğiniz çerezler aracılığıyla elektronik ortamda toplanır.</p>

      <h2>Aktarım</h2>
      <p>Veriler, yukarıdaki amaçlarla sınırlı olarak barındırma ve e-posta hizmeti sağlayıcılarıyla paylaşılır. Analitik izni verirseniz Google'a, pazarlama izni verirseniz Meta'ya veri aktarılır. WhatsApp'tan yazarsanız mesajlarınız WhatsApp altyapısından geçer. Bu sağlayıcıların sunucuları yurt dışında bulunabilir. Yetkili kurumların hukuka uygun talepleri dışında başka kimseyle paylaşılmaz.</p>

      <h2>Saklama süresi</h2>
      <p>İletişim talepleri, son yazışmadan itibaren en fazla 2 yıl saklanır. Bir hizmet ilişkisi kurulursa yasal saklama süreleri uygulanır. Çerez süreleri <a href="/cerez-politikasi">Çerez Politikası</a>'nda yer alır.</p>

      <h2>Haklarınız</h2>
      <p>KVKK'nın 11. maddesi uyarınca şu haklara sahipsiniz:</p>
      <ul>
        <li>Verilerinizin işlenip işlenmediğini öğrenme ve bilgi talep etme</li>
        <li>İşlenme amacını ve amaca uygun kullanılıp kullanılmadığını öğrenme</li>
        <li>Yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri bilme</li>
        <li>Eksik veya yanlış işlenen verilerin düzeltilmesini isteme</li>
        <li>Kanundaki şartlar çerçevesinde silinmesini veya yok edilmesini isteme</li>
        <li>Düzeltme, silme ve yok etme işlemlerinin verilerin aktarıldığı kişilere bildirilmesini isteme</li>
        <li>Yalnızca otomatik sistemlerle yapılan analiz sonucunda aleyhinize çıkan sonuca itiraz etme</li>
        <li>Kanuna aykırı işleme nedeniyle uğradığınız zararın giderilmesini talep etme</li>
      </ul>
      <p>Başvurunuzu <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a> adresine iletebilirsiniz. Başvurular en geç 30 gün içinde yanıtlanır.</p>
<?php else: ?>
      <p>Çerez, ziyaret ettiğiniz sitenin tarayıcınıza kaydettiği küçük bir metin dosyasıdır. Bu sitede analitik ve pazarlama çerezleri yalnızca siz izin verirseniz çalışır.</p>
      <p><button type="button" class="btn btn-primary" data-consent-open>Çerez tercihlerimi değiştir</button></p>

      <h2>Kullanılan çerezler</h2>
      <div class="legal-table"><table>
        <thead><tr><th>Çerez</th><th>Tür</th><th>Sağlayıcı</th><th>Amaç</th><th>Süre</th></tr></thead>
        <tbody>
          <tr><td>ak_consent</td><td>Zorunlu</td><td>Bu site</td><td>Çerez tercihinizi hatırlamak</td><td>180 gün</td></tr>
          <tr><td>PHPSESSID</td><td>Zorunlu</td><td>Bu site</td><td>Form gönderildiğinde art arda gönderimi sınırlamak</td><td>Oturum</td></tr>
          <tr><td>_ga, _ga_*</td><td>Analitik</td><td>Google</td><td>Ziyaretçileri ayırt ederek site kullanımını ölçmek</td><td>2 yıl</td></tr>
          <tr><td>_fbp, _fbc</td><td>Pazarlama</td><td>Meta</td><td>Reklam ölçümü ve hedefleme</td><td>90 gün</td></tr>
        </tbody>
      </table></div>

      <h2>Yazı tipleri</h2>
      <p>Site yazı tiplerini Google Fonts'tan yükler. Bu sırada IP adresiniz ve tarayıcı bilginiz Google'a iletilir; Google Fonts çerez yerleştirmez.</p>

      <h2>Tercihinizi değiştirme</h2>
      <p>İzninizi yukarıdaki düğmeden veya sayfa altındaki "Çerez Tercihleri" bağlantısından istediğiniz an geri alabilirsiniz. Geri aldığınızda analitik ve pazarlama çerezleri silinir. Çerezleri tarayıcı ayarlarınızdan da silebilirsiniz.</p>
      <p>Kişisel verilerinizin işlenmesi hakkında ayrıntılı bilgi için <a href="/kvkk">KVKK Aydınlatma Metni</a>'ne bakın.</p>
<?php endif; ?>
    </div>
  </div>
</main>

<footer>
  <div class="container">
    <div class="footer-bottom">
      <p>© <?= date('Y') ?> <?= e($site_name) ?></p>
      <?= legal_links() ?>
    </div>
  </div>
</footer>

<?= whatsapp_float($cfg) ?>
<script src="/js/main.js?v=5"></script>
</body>
</html>
