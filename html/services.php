<?php
// Hizmet sayfalarının içeriği. Anahtar, /hizmetler/<anahtar> adresidir.
return [
    'meta-reklam-yonetimi' => [
        'icon'    => '🎯',
        'name'    => 'Meta Reklam Yönetimi',
        'card'    => 'Facebook ve Instagram reklamlarınızı hedef kitleye özel stratejilerle yönetir, bütçenizi en verimli şekilde kullanırım.',
        'title'   => 'Meta Reklam Yönetimi: Facebook ve Instagram',
        'desc'    => 'Facebook ve Instagram reklamlarınızın kurulumu, haftalık optimizasyonu ve aylık raporu. Hesap sizde kalır, ilk görüşme ücretsiz.',
        'lead'    => 'Facebook ve Instagram reklamlarınızı kurar, her hafta optimize eder, sonucu her ay raporlarım. Siz işinizle ilgilenirsiniz.',
        'fit'     => ['Reklam vermek istiyor ama yönetecek zamanınız yoksa', 'Gönderi öne çıkarmaktan düzenli kampanyaya geçmek istiyorsanız', 'Bütçenizin neye harcandığını net görmek istiyorsanız'],
        'include' => [
            'Hesap ve ölçüm kontrolü' => 'Business Manager, Pixel ve dönüşüm ayarlarını incelerim. Ölçüm doğru değilse önce onu düzeltiriz.',
            'Kampanya kurulumu'       => 'Hedefinize göre kampanya yapısını, hedef kitleleri ve bütçe dağılımını belirlerim.',
            'Reklam materyalleri'     => 'Reklam metinlerini hazırlar, hangi görsel ve videolara ihtiyaç olduğunu netleştiririm.',
            'Haftalık optimizasyon'   => 'Sonuç vermeyen reklamları durdurur, bütçeyi iyi çalışanlara kaydırırım.',
            'Aylık rapor'             => 'Harcama, sonuç ve sonuç başına maliyeti sade bir raporla paylaşırım.',
        ],
        'faq'     => [
            'Reklam bütçesi yönetim ücretine dahil mi?' => 'Hayır. Reklam bütçesini doğrudan Meta\'ya siz ödersiniz. Yönetim ücreti aylık sabittir ve ayrıdır.',
            'Reklam hesabı kimin olur?'                 => 'Hesap sizindir. Ben ortak erişimle çalışırım; geçmiş veriler ve Pixel birikimi sizde kalır.',
        ],
    ],
    'reklam-optimizasyonu' => [
        'icon'    => '📊',
        'name'    => 'Reklam Optimizasyonu',
        'card'    => 'Mevcut kampanyalarınızı analiz eder, bütçenin nerede boşa gittiğini bulur ve düzeltirim.',
        'title'   => 'Facebook ve Instagram Reklam Optimizasyonu',
        'desc'    => 'Reklam veriyor ama sonuç alamıyor musunuz? Mevcut Meta reklam hesabınızı analiz eder, sorunları öncelik sırasıyla düzeltirim.',
        'lead'    => 'Reklam veriyorsunuz ama sonuç pahalı ya da yetersiz. Hesabınızı inceler, sorunu bulur ve öncelik sırasıyla düzeltirim.',
        'fit'     => ['Sonuç başına maliyetiniz yükseldiyse', 'Reklamlar tıklanıyor ama satış veya başvuru gelmiyorsa', 'Reklam panelindeki sayılarla gerçek satışlarınız tutmuyorsa'],
        'include' => [
            'Hesap analizi'          => 'Kampanya yapısını, hedef kitle çakışmalarını ve bütçe dağılımını incelerim.',
            'Ölçüm kontrolü'         => 'Pixel ve Dönüşüm API olaylarının doğru ve tek sayılıp sayılmadığına bakarım.',
            'Kreatif değerlendirmesi' => 'Hangi görsel, video ve metinlerin çalıştığını, hangilerinin yorulduğunu ayırırım.',
            'Öncelikli yapılacaklar' => 'Bulguları etkisine göre sıralar, nereden başlayacağımızı netleştiririm.',
            'Uygulama ve test'       => 'Değişiklikleri kontrollü yapar, A/B testleriyle sonucu ölçerim.',
        ],
        'faq'     => [
            'Kampanyalarımı sıfırdan mı kurarsınız?' => 'Gerekmedikçe hayır. Çalışan kampanyaları korur, değişiklikleri öğrenme sürecini bozmayacak şekilde yaparım.',
            'Sonuç ne zaman görülür?'                 => 'İlk 2 hafta genellikle veri toplama dönemidir. Net tablo çoğunlukla ilk ayın sonunda oluşur.',
        ],
    ],
    'e-ticaret-reklamlari' => [
        'icon'    => '🛍️',
        'name'    => 'E-Ticaret Reklamları',
        'card'    => 'Katalog, dinamik reklam ve Advantage+ alışveriş kampanyalarıyla ürünlerinizi doğru kişiye gösteririm.',
        'title'   => 'E-Ticaret için Facebook ve Instagram Reklamları',
        'desc'    => 'Katalog, dinamik reklam ve Advantage+ kampanyalarıyla e-ticaret reklam yönetimi. Pixel ve Dönüşüm API kurulumu dahil.',
        'lead'    => 'Ürün kataloğunuzu, ölçümünüzü ve kampanyalarınızı satışa göre kurarım. Kararları beğeniye değil, satış verisine göre alırız.',
        'fit'     => ['Online mağazanız var ve satışı reklamla büyütmek istiyorsanız', 'Sepete ekleyip almayanları geri getirmek istiyorsanız', 'Hangi ürüne ne kadar bütçe ayıracağınızı bilmiyorsanız'],
        'include' => [
            'Pixel ve Dönüşüm API'     => 'Ürün görüntüleme, sepete ekleme ve satın alma olaylarını kurar, çift sayımı önlerim.',
            'Katalog kurulumu'         => 'Ürün kataloğunuzu bağlar, hatalı ürünleri ayıklar ve ürün setlerini oluştururum.',
            'Advantage+ kampanyaları'  => 'Yeni müşteri kazanımı için Advantage+ satış kampanyalarını kurar ve yönetirim.',
            'Dinamik yeniden pazarlama' => 'Ürüne bakan veya sepette bırakan kişilere aynı ürünleri tekrar gösteririm.',
            'Satış raporu'             => 'ROAS, satın alma başına maliyet ve ürün bazında sonuçları her ay paylaşırım.',
        ],
        'faq'     => [
            'Hangi altyapılarla çalışıyorsunuz?' => 'Pixel ve katalog bağlantısını destekleyen altyapılarla çalışabiliriz. Kullandığınız altyapıyı ön görüşmede birlikte kontrol ederiz.',
            'E-ticaret için bütçe ne olmalı?'     => 'Genel önerim aylık en az 3.000–5.000 ₺, e-ticarette bu rakam daha yüksek olabilir. Ürün fiyatınıza ve kâr marjınıza göre birlikte hesaplarız.',
        ],
    ],
    'strateji-danismanlik' => [
        'icon'    => '📈',
        'name'    => 'Strateji & Danışmanlık',
        'card'    => 'İşletmenize özel Meta reklam stratejisi oluşturur, ekibinizi eğitir ve yol haritanızı çizerim.',
        'title'   => 'Meta Reklam Danışmanlığı ve Ekip Eğitimi',
        'desc'    => 'Reklamlarını kendi yöneten ekipler için Meta reklam stratejisi, hesap yapısı, düzenli danışmanlık ve uygulamalı eğitim.',
        'lead'    => 'Reklamları kendi ekibiniz yönetiyorsa stratejiyi birlikte kurar, ekibinize nasıl uygulayacağını gösteririm.',
        'fit'     => ['Reklamları kendiniz veya ekibiniz yönetiyorsa', 'Büyümeden önce net bir plan istiyorsanız', 'Ajansla veya ekiple çalışırken ikinci bir göz arıyorsanız'],
        'include' => [
            'Durum analizi'       => 'Hedeflerinizi, mevcut hesabınızı ve rakiplerinizin yayındaki reklamlarını incelerim.',
            'Reklam stratejisi'   => 'Hedef kitle, teklif, kreatif ve bütçe planını tek bir yol haritasında toplarım.',
            'Ekip eğitimi'        => 'Reklam Yöneticisi\'ni kendi hesabınız üzerinden, uygulamalı anlatırım.',
            'Düzenli değerlendirme' => 'Sonuçları birlikte inceler, sonraki adımları belirleriz.',
        ],
        'faq'     => [
            'Danışmanlıkla yönetim arasındaki fark ne?' => 'Yönetimde reklamları ben kurar ve takip ederim. Danışmanlıkta işi ekibiniz yapar, ben yön verir ve kontrol ederim.',
            'Sonradan yönetime geçebilir miyiz?'         => 'Evet. Hesap ve strateji hazır olduğu için geçiş kolay olur.',
        ],
    ],
];
