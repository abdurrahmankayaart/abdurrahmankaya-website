<?php /* index.php ve hizmet.php içinden dahil edilir. $service: hizmet sayfasının adresi veya boş. */ ?>
      <form class="contact-form" id="contactForm">
        <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="service" value="<?= e($service ?? '') ?>">
        <div class="form-row">
          <div class="form-group">
            <label for="cf-name">Ad Soyad *</label>
            <input type="text" id="cf-name" name="name" class="form-control" required maxlength="100" autocomplete="name" placeholder="Adınız Soyadınız">
          </div>
          <div class="form-group">
            <label for="cf-email">E-posta *</label>
            <input type="email" id="cf-email" name="email" class="form-control" required autocomplete="email" placeholder="ornek@email.com">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="cf-phone">Telefon (isteğe bağlı)</label>
            <input type="tel" id="cf-phone" name="phone" class="form-control" maxlength="25" autocomplete="tel" placeholder="05XX XXX XX XX">
          </div>
          <div class="form-group">
            <label for="cf-sector">Sektör *</label>
            <select id="cf-sector" name="sector" class="form-control" required>
              <option value="">Seçin</option>
              <?php foreach (LEAD_SECTORS as $k => $label): ?><option value="<?= e($k) ?>"><?= e($label) ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label for="cf-budget">Aylık reklam bütçeniz *</label>
          <select id="cf-budget" name="budget" class="form-control" required>
            <option value="">Seçin</option>
            <?php foreach (LEAD_BUDGETS as $k => $label): ?><option value="<?= e($k) ?>"><?= e($label) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="cf-message">Mesajınız *</label>
          <textarea id="cf-message" name="message" class="form-control" rows="4" required maxlength="5000" placeholder="Ne satıyorsunuz, reklamdan ne bekliyorsunuz?"></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" id="cf-submit">Ücretsiz ön görüşme iste</button>
        <p class="form-notice">Gönderdiğiniz bilgiler talebinizi yanıtlamak için işlenir. Ayrıntılar: <a href="/kvkk">KVKK Aydınlatma Metni</a></p>
        <div id="cf-result" role="status" style="margin-top:1rem;display:none"></div>
      </form>
