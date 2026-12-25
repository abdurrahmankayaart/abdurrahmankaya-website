<?php
// ── Veritabanı & site ayarları ─────────────────────────
define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'aksite');
define('DB_USER', getenv('DB_USER') ?: 'akuser');
define('DB_PASS', getenv('DB_PASS') ?: 'guclu-sifre-degistir');
define('SITE_URL', rtrim(getenv('SITE_URL') ?: 'https://abdurrahmankaya.com', '/'));

ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.cookie_secure', str_starts_with(SITE_URL, 'https://') ? '1' : '0');
ini_set('session.use_strict_mode', '1');

// ── PDO bağlantısı ─────────────────────────────────────
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    return $pdo;
}

// ── Ayar okuma/yazma ───────────────────────────────────
function get_setting(string $key, string $default = ''): string {
    try {
        $s = db()->prepare('SELECT `value` FROM settings WHERE `key` = ?');
        $s->execute([$key]);
        $r = $s->fetchColumn();
        return $r !== false ? $r : $default;
    } catch (Throwable) { return $default; }
}

function get_all_settings(): array {
    try {
        $rows = db()->query('SELECT `key`, `value` FROM settings')->fetchAll();
        return array_column($rows, 'value', 'key');
    } catch (Throwable) { return []; }
}

// ── Yardımcı fonksiyonlar ──────────────────────────────
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function slugify(string $text): string {
    $tr = ['ş'=>'s','Ş'=>'S','ı'=>'i','İ'=>'I','ğ'=>'g','Ğ'=>'G','ü'=>'u','Ü'=>'U','ö'=>'o','Ö'=>'O','ç'=>'c','Ç'=>'C'];
    $text = strtr($text, $tr);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', trim($text));
    return $text;
}

function format_date(string $date): string {
    $months = ['','Ocak','Şubat','Mart','Nisan','Mayıs','Haziran','Temmuz','Ağustos','Eylül','Ekim','Kasım','Aralık'];
    $t = strtotime($date);
    return date('j', $t) . ' ' . $months[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function read_time(string $content): int {
    $words = str_word_count(strip_tags($content));
    return max(1, (int)ceil($words / 200));
}

// Admin'de henüz kayıt yoksa kullanılır; admin'de alan boş kaydedilirse Pixel kapanır.
const META_PIXEL_DEFAULT = '2233925340565354';

// GA4 ve Meta Pixel kimliklerini js/tracking.js'e verir. Etiketler ancak ziyaretçi onayından sonra yüklenir.
function tracking_head(): string {
    $ga    = get_setting('ga_id', '');
    $pixel = get_setting('meta_pixel_id', META_PIXEL_DEFAULT);
    $ids   = [
        'ga'    => preg_match('/^G-[A-Z0-9]+$/D', $ga) ? $ga : '',
        'pixel' => preg_match('/^\d{5,20}$/D', $pixel) ? $pixel : '',
    ];
    return '<script>window.AK_TRACKING=' . json_encode($ids) . ';</script>' . "\n"
         . '  <script defer src="/js/tracking.js?v=2"></script>' . "\n";
}

const HERO_PROMISE_DEFAULT = 'Instagram ve Facebook reklamlarınızı kurar ve yönetirim. Hangi reklamın müşteri getirdiğini siz de açıkça görürsünüz.';
const LEAD_SECTORS = [
    'e-ticaret' => 'E-ticaret', 'guzellik' => 'Güzellik & estetik', 'egitim' => 'Eğitim', 'gayrimenkul' => 'Gayrimenkul',
    'restoran' => 'Restoran & kafe', 'hizmet' => 'Hizmet sektörü', 'diger' => 'Diğer',
];
const LEAD_BUDGETS = [
    '0-5' => '5.000 ₺ altı', '5-15' => '5.000–15.000 ₺', '15-50' => '15.000–50.000 ₺', '50+' => '50.000 ₺ üzeri', 'bilmiyorum' => 'Henüz bilmiyorum',
];

// settings tablosunda JSON olarak tutulan liste (vakalar, yorumlar)
// Admin > Referanslar hiç kaydedilmediyse gösterilen marka logoları. İlk kayıttan sonra veritabanı geçerlidir.
const LOGOS_DEFAULT = [
    ['name' => 'Olbia Wedding', 'link' => '', 'image' => '/img/brands/olbia.webp', 'approved' => true],
    ['name' => 'Tunç Wedding', 'link' => '', 'image' => '/img/brands/tunc-wedding.webp', 'approved' => true],
    ['name' => 'Pudra Davet Evi', 'link' => '', 'image' => '/img/brands/pudra-davet-evi.webp', 'approved' => true],
    ['name' => 'The Cool Bride', 'link' => '', 'image' => '/img/brands/cool-bride.webp', 'approved' => true],
    ['name' => 'Çocuk Fotoğrafhanesi', 'link' => '', 'image' => '/img/brands/cocuk-fotografhanesi.webp', 'approved' => true],
    ['name' => 'Uğur Demir Photography', 'link' => '', 'image' => '/img/brands/ugur-demir.webp', 'approved' => true],
    ['name' => 'Masalgibi', 'link' => '', 'image' => '/img/brands/masalgibi.webp', 'approved' => true],
    ['name' => 'Design Factory', 'link' => '', 'image' => '/img/brands/design-factory.webp', 'approved' => true],
    ['name' => 'Gizem Yolcu Studio', 'link' => '', 'image' => '/img/brands/gizem-yolcu.webp', 'approved' => true],
    ['name' => 'Nostalji Dükkan', 'link' => '', 'image' => '/img/brands/nostalji-dukkan.webp', 'approved' => true],
    ['name' => 'Fotoğraf Evim', 'link' => '', 'image' => '/img/brands/fotograf-evim.webp', 'approved' => true],
    ['name' => 'Fotoğraf Evim Baby Studio', 'link' => '', 'image' => '/img/brands/fotografevim.webp', 'approved' => true],
];

// Yüklenen görselin küçük WebP kopyası. İlk istekte üretilir, uploads/ içinde saklanır; üretilemezse orijinal kullanılır.
function image_url(string $url, int $width): string {
    if (!preg_match('~^/uploads/([\w-]+)\.(jpe?g|png|webp)$~i', $url, $m) || !function_exists('imagewebp')) return $url;
    $src   = __DIR__ . $url;
    $small = "/uploads/{$m[1]}-w{$width}.webp";
    $dest  = __DIR__ . $small;
    if (is_file($dest)) return $small;
    $size = @getimagesize($src);
    if (!$size || $size[0] <= $width || $size[0] * $size[1] > 40_000_000 || !is_writable(dirname($dest))) return $url;
    $img = @imagecreatefromstring((string)file_get_contents($src));
    if (!$img) return $url;
    // WebP kopyada EXIF kalmaz, telefon fotoğrafının yönü burada uygulanır
    $orientation = $size[2] === IMAGETYPE_JPEG && function_exists('exif_read_data') ? (@exif_read_data($src)['Orientation'] ?? 1) : 1;
    $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
    $w = in_array($orientation, [6, 8], true) ? (int)round($width * $size[0] / $size[1]) : $width;
    $out = imagecreatetruecolor($w, (int)round($w * $size[1] / $size[0]));
    imagealphablending($out, false);
    imagesavealpha($out, true);
    imagecopyresampled($out, $img, 0, 0, 0, 0, imagesx($out), imagesy($out), $size[0], $size[1]);
    if ($angle) $out = imagerotate($out, $angle, 0);
    $tmp = $dest . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (!@imagewebp($out, $tmp, 80) || !@rename($tmp, $dest)) { @unlink($tmp); return $url; }
    return $small;
}

function json_setting(string $key): array {
    $raw = get_setting($key);
    if ($raw === '') return $key === 'logos' ? LOGOS_DEFAULT : [];
    $v = json_decode($raw, true);
    return is_array($v) ? $v : [];
}

// Sitede yalnızca yayın izni işaretli kayıtlar gösterilir
function approved_references(string $key): array {
    return array_filter(json_setting($key), fn($r) => !empty($r['approved']));
}

function has_references(): bool {
    return approved_references('logos') || approved_references('cases') || approved_references('testimonials');
}

function whatsapp_url(array $cfg, string $text): string {
    $no = preg_replace('/\D/', '', $cfg['whatsapp'] ?? '');
    return $no ? "https://wa.me/$no?text=" . rawurlencode("Merhaba, $text") : '';
}

function whatsapp_float(array $cfg): string {
    $url = whatsapp_url($cfg, 'Meta reklamları hakkında bilgi almak istiyorum.');
    return $url ? '<a href="' . e($url) . '" class="wa-float" data-location="float" target="_blank" rel="noopener">WhatsApp</a>' : '';
}

function legal_links(): string {
    return '<div class="legal-links">'
         . '<a href="/kvkk">KVKK Aydınlatma Metni</a>'
         . '<a href="/cerez-politikasi">Çerez Politikası</a>'
         . '<button type="button" data-consent-open>Çerez Tercihleri</button>'
         . '</div>';
}

// Çerez biçimi js/tracking.js içindeki writeConsent() ile aynı olmalı.
function has_marketing_consent(): bool {
    $c = $_COOKIE['ak_consent'] ?? '';
    return is_string($c) && preg_match('/^v1\.a[01]\.m1$/D', $c) === 1;
}

// Meta Conversions API'ye Lead olayı gönderir. Onay veya ayar yoksa hiçbir şey göndermez.
function send_meta_lead(string $event_id, string $email, string $name, string $phone, string $path): void {
    $pixel = get_setting('meta_pixel_id', META_PIXEL_DEFAULT);
    $token = get_setting('meta_capi_token', '');
    if (!has_marketing_consent() || !$token || !preg_match('/^\d{5,20}$/D', $pixel)) return;

    $lower = fn(string $s): string => mb_strtolower(strtr(trim($s), ['İ' => 'i']), 'UTF-8');
    $parts = preg_split('/\s+/u', $lower($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $last  = count($parts) > 1 ? array_pop($parts) : '';

    $user = [
        'em' => [hash('sha256', $lower($email))],
        'client_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
    ];
    if ($parts) $user['fn'] = [hash('sha256', implode(' ', $parts))];
    if ($last)  $user['ln'] = [hash('sha256', $last)];
    // Meta telefonu ülke koduyla ister; 05XX ve 5XX yazımlarını 905XX biçimine çevir
    $digits = preg_replace(['/\D/', '/^00/', '/^0?(5\d{9})$/'], ['', '', '90$1'], $phone);
    if (strlen($digits) >= 10) $user['ph'] = [hash('sha256', $digits)];

    // Uygulama ters proxy arkasında; gerçek istemci IP'si X-Forwarded-For'un ilk değeridir.
    $ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '')[0]);
    if (filter_var($ip, FILTER_VALIDATE_IP)) $user['client_ip_address'] = $ip;
    foreach (['fbp' => '_fbp', 'fbc' => '_fbc'] as $key => $cookie) {
        $v = $_COOKIE[$cookie] ?? '';
        if (is_string($v) && preg_match('/^fb\.[\w.-]{1,500}$/D', $v)) $user[$key] = $v;
    }

    $payload = ['data' => [[
        'event_name'       => 'Lead',
        'event_time'       => time(),
        'event_id'         => $event_id,
        'action_source'    => 'website',
        'event_source_url' => SITE_URL . $path,
        'user_data'        => $user,
        'custom_data'      => ['content_name' => 'contact_form'],
    ]]];
    $test = get_setting('meta_test_code', '');
    if ($test) $payload['test_event_code'] = $test;

    $base = getenv('META_GRAPH_BASE') ?: 'https://graph.facebook.com/v26.0';
    $ch = curl_init("$base/$pixel/events");
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', "Authorization: Bearer $token"],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_TIMEOUT        => 4,
    ]);
    $res  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    if ($code !== 200) error_log("Meta CAPI hata ($code): " . (curl_error($ch) ?: substr((string)$res, 0, 500)));
    curl_close($ch);
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify(): void {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        die('Geçersiz istek (CSRF doğrulaması başarısız).');
    }
}

// Panelden belirlenen şifre sunucudakinin yerine geçer. Sunucudaki şifre sonradan değiştirilirse
// geçersiz olur; şifre unutulursa ADMIN_PASSWORD_HASH yenilenerek panele girilir.
// Bu özet veritabanına yazılır: ADMIN_PASSWORD_HASH tanımlı değilse kullanılmaz, çünkü düz şifrenin
// hızlı özeti tahmin edilebilir. Biçimi değişirse panelden belirlenmiş şifreler geçersiz olur.
function admin_env_id(): string {
    return hash('sha256', getenv('ADMIN_PASSWORD_HASH') . '|' . getenv('ADMIN_PASSWORD'));
}

function admin_own_password(): ?array {
    if (!admin_server_hash()) return null;
    $own = json_decode(get_setting('admin_password'), true);
    return is_array($own) && !empty($own['hash']) && ($own['env'] ?? '') === admin_env_id() ? $own : null;
}

function set_admin_password(string $password): void {
    $json = json_encode(['hash' => password_hash($password, PASSWORD_DEFAULT), 'env' => admin_env_id()], JSON_THROW_ON_ERROR);
    db()->prepare("INSERT INTO settings (`key`,`value`) VALUES ('admin_password',?) ON DUPLICATE KEY UPDATE `value`=?")->execute([$json, $json]);
}

// Şifre değişince değişir; eski şifreyle açılmış oturumlar böylece kapanır.
function admin_password_id(): string {
    return hash('sha256', admin_env_id() . '|' . (admin_own_password()['hash'] ?? ''));
}

function start_admin_session(): void {
    session_regenerate_id(true);
    $_SESSION['admin']      = admin_password_id();
    $_SESSION['admin_time'] = time();
}

// ADMIN_PASSWORD_HASH: base64(password_hash(...)). Yoksa giriş kapalıdır.
function admin_server_hash(): ?string {
    $hash = base64_decode((string)getenv('ADMIN_PASSWORD_HASH'), true);
    return $hash && password_get_info($hash)['algo'] ? $hash : null;
}

function admin_password_hash(): ?string {
    return admin_own_password()['hash'] ?? admin_server_hash();
}

// Ters proxy gerçek istemci adresini X-Forwarded-For'un sonuna ekler; önceki değerleri istemci uydurabilir.
function client_ip(): string {
    $ip = trim((string)strrchr(',' . ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''), ','), ', ');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : ($_SERVER['REMOTE_ADDR'] ?? '');
}

// IP başına deneme sınırı. Çerez silmekle sıfırlanmaz. Sınır aşıldıysa false döner.
function rate_limit(string $bucket, int $max, int $window): bool {
    $file = sys_get_temp_dir() . '/rl_' . hash('sha256', $bucket . '|' . client_ip());
    $h = fopen($file, 'c+');
    if (!$h) return false;
    flock($h, LOCK_EX);
    $now  = time();
    $hits = array_filter(explode(',', (string)stream_get_contents($h)), fn($t) => $now - (int)$t < $window);
    $ok   = count($hits) < $max;
    if ($ok) {
        $hits[] = $now;
        ftruncate($h, 0);
        rewind($h);
        fwrite($h, implode(',', $hits));
    }
    fclose($h);
    return $ok;
}

function is_admin(): bool {
    return is_string($_SESSION['admin'] ?? null) && hash_equals(admin_password_id(), $_SESSION['admin'])
        && time() - (int)($_SESSION['admin_time'] ?? 0) < 12 * 3600;
}

function require_admin(): void {
    session_start();
    if (!is_admin()) redirect('/admin/login.php');
}
