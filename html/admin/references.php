<?php
require_once __DIR__ . '/../config.php';
require_admin();

// Alan adı => [etiket, tür]. Kayıtlar settings tablosunda JSON olarak durur.
$forms = [
    'logos' => ['title' => 'Marka Logoları', 'key_field' => 'name', 'fields' => [
        'name' => ['Marka adı', 'text'], 'link' => ['Marka sitesi / Instagram (https://, isteğe bağlı)', 'url'],
    ]],
    'cases' => ['title' => 'Vaka Çalışmaları', 'key_field' => 'client', 'fields' => [
        'client' => ['Müşteri / marka adı', 'text'], 'sector' => ['Sektör', 'text'],
        'period' => ['Dönem (ör. Mart–Mayıs 2026)', 'text'], 'result' => ['Ana sonuç (ör. ROAS 2,1 → 4,3)', 'text'],
        'before' => ['Başlangıç durumu', 'textarea'], 'work' => ['Ne yapıldı', 'textarea'],
    ]],
    'testimonials' => ['title' => 'Müşteri Yorumları', 'key_field' => 'name', 'fields' => [
        'name' => ['Ad Soyad', 'text'], 'role' => ['Ünvan ve marka', 'text'],
        'link' => ['Marka sitesi / Instagram (https://)', 'url'], 'text' => ['Yorum', 'textarea'],
    ]],
];
$success = $error = '';

function save_reference_image(int $i): ?string {
    $f = $_FILES['image'] ?? null;
    if (!$f || ($f['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'][$i] !== UPLOAD_ERR_OK || $f['size'][$i] > 5 * 1024 * 1024) throw new RuntimeException('Görsel yüklenemedi (en fazla 5MB).');
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $ext   = $types[(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name'][$i])] ?? null;
    if (!$ext) throw new RuntimeException('Görsel JPG, PNG veya WebP olmalı.');
    $name = 'ref-' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'][$i], __DIR__ . '/../uploads/' . $name)) throw new RuntimeException('Görsel kaydedilemedi.');
    return '/uploads/' . $name;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $type = $_POST['type'] ?? '';
    if (is_string($type) && isset($forms[$type])) {
        try {
            $old  = json_setting($type);
            $rows = [];
            foreach ((array)($_POST['row'] ?? []) as $i => $in) {
                $i = (int)$i;
                $row = [];
                foreach ($forms[$type]['fields'] as $f => $_) $row[$f] = trim((string)($in[$f] ?? ''));
                if ($row[$forms[$type]['key_field']] === '') continue; // ad boşsa kayıt silinir
                if (($row['link'] ?? '') !== '' && !preg_match('#^https?://#i', $row['link'])) throw new RuntimeException('Link https:// ile başlamalı.');
                $row['approved'] = !empty($in['approved']);
                $row['image']    = save_reference_image($i) ?? ($old[$i]['image'] ?? '');
                $rows[] = $row;
            }
            $json = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            db()->prepare("INSERT INTO settings (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=?")->execute([$type, $json, $json]);
            $success = 'Kaydedildi!';
        } catch (Throwable $e) { $error = 'Hata: ' . $e->getMessage(); }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Referanslar — Admin</title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="icon" href="/favicon.svg?v=4" type="image/svg+xml">
  <link rel="preload" href="/fonts/schibsted-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/fonts/schibsted-latin-ext.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/css/style.css?v=29">
</head>
<body class="admin-body">
<div class="admin-layout">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-topbar"><h1>Referanslar</h1></div>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <p style="margin-bottom:1.5rem">Yalnızca "yayın izni var" işaretli kayıtlar sitede görünür. Silmek için ad alanını boşaltıp kaydedin.</p>

    <?php foreach ($forms as $type => $form): $rows = json_setting($type); $rows[] = []; ?>
    <form method="POST" enctype="multipart/form-data" class="editor-wrap" style="margin-bottom:1.5rem">
      <?= csrf_field() ?>
      <input type="hidden" name="type" value="<?= e($type) ?>">
      <h2 style="margin-bottom:1.25rem"><?= e($form['title']) ?></h2>
      <?php foreach ($rows as $i => $row): ?>
      <fieldset style="border:1px solid var(--border);border-radius:var(--radius);padding:1rem;margin-bottom:1rem">
        <legend style="padding:0 .5rem;font-weight:600"><?= $row ? e($row[$form['key_field']]) : 'Yeni kayıt' ?></legend>
        <?php foreach ($form['fields'] as $f => [$label, $kind]): $id = "$type-$i-$f"; ?>
        <div class="form-group">
          <label for="<?= $id ?>"><?= e($label) ?></label>
          <?php if ($kind === 'textarea'): ?><textarea id="<?= $id ?>" name="row[<?= $i ?>][<?= $f ?>]" class="form-control" rows="3"><?= e($row[$f] ?? '') ?></textarea>
          <?php else: ?><input id="<?= $id ?>" type="<?= $kind ?>" name="row[<?= $i ?>][<?= $f ?>]" class="form-control" value="<?= e($row[$f] ?? '') ?>"><?php endif; ?>
        </div>
        <?php endforeach; ?>
        <div class="form-group">
          <label for="<?= "$type-$i-image" ?>"><?= ['logos' => 'Logo (tercihen şeffaf PNG)', 'cases' => 'Sonuç ekran görüntüsü', 'testimonials' => 'Kişi fotoğrafı'][$type] ?></label>
          <?php if ($row['image'] ?? ''): ?><img src="<?= e($row['image']) ?>" alt="" style="max-height:80px;margin-bottom:.5rem"><?php endif; ?>
          <input id="<?= "$type-$i-image" ?>" type="file" name="image[<?= $i ?>]" accept="image/jpeg,image/png,image/webp">
        </div>
        <label><input type="checkbox" name="row[<?= $i ?>][approved]" value="1" <?= ($row['approved'] ?? false) ? 'checked' : '' ?>> Müşteriden yayın izni var</label>
      </fieldset>
      <?php endforeach; ?>
      <button type="submit" class="btn btn-primary">💾 Kaydet</button>
    </form>
    <?php endforeach; ?>
  </main>
</div>
<script src="/js/main.js?v=5"></script>
</body>
</html>
