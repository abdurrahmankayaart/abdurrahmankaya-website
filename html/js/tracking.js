// Çerez onayı + GA4 / Meta Pixel. Onay verilmeden hiçbir ölçüm etiketi yüklenmez.
(() => {
  const cfg = window.AK_TRACKING || {};
  const COOKIE = 'ak_consent';
  const MAX_AGE = 60 * 60 * 24 * 180;
  let gaLoaded = false;
  let pixelLoaded = false;
  let banner = null;

  // Biçim config.php içindeki has_marketing_consent() ile aynı olmalı.
  function readConsent() {
    const m = document.cookie.match(/(?:^|; )ak_consent=v1\.a([01])\.m([01])(?:;|$)/);
    return m ? { analytics: m[1] === '1', marketing: m[2] === '1' } : null;
  }

  function writeConsent(c) {
    const secure = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `${COOKIE}=v1.a${+c.analytics}.m${+c.marketing}; Path=/; Max-Age=${MAX_AGE}; SameSite=Lax${secure}`;
  }

  function loadScript(src) {
    const s = document.createElement('script');
    s.async = true;
    s.src = src;
    document.head.appendChild(s);
  }

  function loadGa(c) {
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    const ads = c.marketing ? 'granted' : 'denied';
    window.gtag('consent', 'default', {
      analytics_storage: 'granted', ad_storage: ads, ad_user_data: ads, ad_personalization: ads,
    });
    window.gtag('js', new Date());
    window.gtag('config', cfg.ga);
    loadScript(`https://www.googletagmanager.com/gtag/js?id=${cfg.ga}`);
    gaLoaded = true;
  }

  function loadPixel() {
    const n = window.fbq = function () {
      n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
    };
    window._fbq = n;
    n.push = n; n.loaded = true; n.version = '2.0'; n.queue = [];
    loadScript('https://connect.facebook.net/en_US/fbevents.js');
    window.fbq('init', cfg.pixel);
    window.fbq('track', 'PageView');
    pixelLoaded = true;
  }

  function apply(c) {
    if (c.analytics && cfg.ga && !gaLoaded) loadGa(c);
    if (c.marketing && cfg.pixel && !pixelLoaded) loadPixel();
  }

  function clearTrackingCookies() {
    const names = document.cookie.split('; ').map(x => x.split('=')[0]).filter(x => /^(_ga|_gid|_gcl|_fbp|_fbc)/.test(x));
    const parts = location.hostname.split('.');
    const domains = ['', ...parts.map((_, i) => `; Domain=${parts.slice(i).join('.')}`)];
    names.forEach(n => domains.forEach(d => { document.cookie = `${n}=; Path=/; Max-Age=0${d}`; }));
  }

  function save(next) {
    const prev = readConsent();
    writeConsent(next);
    closeBanner();
    const changed = prev && (prev.analytics !== next.analytics || prev.marketing !== next.marketing);
    if (changed) {
      // Yüklü etiket sayfadan geri alınamaz; temiz durum için sayfayı yenile.
      clearTrackingCookies();
      location.reload();
      return;
    }
    apply(next);
  }

  function closeBanner() {
    banner?.remove();
    banner = null;
  }

  function openBanner(showOptions) {
    closeBanner();
    const c = readConsent() || { analytics: false, marketing: false };
    banner = document.createElement('section');
    banner.className = 'consent';
    banner.setAttribute('aria-label', 'Çerez tercihleri');
    banner.innerHTML = `
      <h2 class="consent-title" tabindex="-1">Çerez tercihleri</h2>
      <p>Siteyi ölçmek ve reklamlarımın sonucunu görmek için izninizle çerez kullanıyorum. İzin vermezseniz yalnızca zorunlu çerezler çalışır. <a href="/cerez-politikasi">Çerez politikası</a></p>
      <div class="consent-options" ${showOptions ? '' : 'hidden'}>
        <label><input type="checkbox" checked disabled> <span><strong>Zorunlu</strong> Tercih kaydı ve form güvenliği</span></label>
        <label><input type="checkbox" name="analytics" ${c.analytics ? 'checked' : ''}> <span><strong>Analitik</strong> Google Analytics ile ziyaret ölçümü</span></label>
        <label><input type="checkbox" name="marketing" ${c.marketing ? 'checked' : ''}> <span><strong>Pazarlama</strong> Meta ile reklam ölçümü ve hedefleme</span></label>
      </div>
      <div class="consent-actions">
        <button type="button" class="btn btn-primary btn-sm" data-consent="reject">Reddet</button>
        <button type="button" class="btn btn-primary btn-sm" data-consent="accept">Kabul Et</button>
        <button type="button" class="btn btn-outline btn-sm" data-consent="custom">${showOptions ? 'Seçimi Kaydet' : 'Tercihler'}</button>
      </div>`;
    banner.addEventListener('click', (e) => {
      const action = e.target.closest('[data-consent]')?.dataset.consent;
      if (action === 'reject') save({ analytics: false, marketing: false });
      if (action === 'accept') save({ analytics: true, marketing: true });
      if (action === 'custom') {
        const options = banner.querySelector('.consent-options');
        if (options.hidden) {
          options.hidden = false;
          e.target.textContent = 'Seçimi Kaydet';
        } else {
          save({
            analytics: banner.querySelector('[name=analytics]').checked,
            marketing: banner.querySelector('[name=marketing]').checked,
          });
        }
      }
    });
    document.body.appendChild(banner);
    if (showOptions) banner.querySelector('.consent-title').focus();
  }

  function track(gaEvent, gaParams, metaEvent, metaParams, eventId) {
    if (gaLoaded) window.gtag('event', gaEvent, gaParams);
    if (pixelLoaded && metaEvent) {
      window.fbq('track', metaEvent, metaParams || {}, eventId ? { eventID: eventId } : undefined);
    }
  }

  // main.js, form başarıyla gönderildiğinde çağırır. eventId sunucudaki CAPI olayıyla aynıdır.
  window.akTrackLead = (eventId, details) => {
    track('generate_lead', { form_name: 'contact', ...details }, 'Lead', { content_name: 'contact_form' }, eventId);
  };

  document.addEventListener('click', (e) => {
    if (e.target.closest('[data-consent-open]')) { openBanner(true); return; }
    const a = e.target.closest('a[href]');
    if (!a) return;
    const href = a.getAttribute('href');
    const location_ = a.dataset.location || a.closest('section[id]')?.id || (a.closest('footer') ? 'footer' : 'header');
    if (/^https:\/\/(wa\.me|api\.whatsapp\.com)\//.test(href)) {
      track('whatsapp_click', { link_location: location_ }, 'Contact', { content_name: 'whatsapp' });
    } else if (href.startsWith('tel:')) {
      track('phone_click', { link_location: location_ }, 'Contact', { content_name: 'phone' });
    } else if (href.startsWith('mailto:')) {
      track('email_click', { link_location: location_ }, 'Contact', { content_name: 'email' });
    } else if (/#iletisim$/.test(href)) {
      track('cta_click', { link_location: location_, link_text: a.textContent.trim() });
    }
  });

  const consent = readConsent();
  if (consent) apply(consent);
  else if (cfg.ga || cfg.pixel) openBanner(false);
})();
