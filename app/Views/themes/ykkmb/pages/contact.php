<?= view(theme_view('layouts/header')) ?>

<?php
$settings     = $settings ?? [];
$cleanText    = static fn (?string $s): string => strtr(trim((string) $s), ['Â·' => '·', 'â€”' => '—', 'â€“' => '–']);

$siteName     = $cleanText($site_name ?? ($settings['site_name'] ?? 'Yayasan Kerukunan Keluarga Muslim BSD')) ?: 'Yayasan Kerukunan Keluarga Muslim BSD';
$contactAddr  = $cleanText($contact_address ?? ($settings['contact_address'] ?? 'Jl. Puspita Raya Blok L1 No. 1A, Sektor III.2 BSD City, Kel. Lengkong Gudang, Kec. Serpong, Kota Tangerang Selatan, Banten 15321'));
$contactPhone = $cleanText($contact_phone ?? ($settings['contact_phone'] ?? '(021) 5382993'));
$contactEmail = $cleanText($contact_email ?? ($settings['contact_email'] ?? 'sekretariat@ykkmb.or.id'));
$contactHours = $cleanText($contact_hours ?? ($settings['contact_hours'] ?? 'Senin – Jumat, 07.30 – 16.00 WIB · Sabtu, 08.00 – 13.00 WIB'));
$banner       = function_exists('theme_banner') ? theme_banner('contact') : [];
$flashOk      = session()->getFlashdata('success');
$flashErr     = session()->getFlashdata('error');
$flashErrs    = session()->getFlashdata('errors');
$mapEmbed     = trim((string) ($contact_map_embed ?? ($settings['contact_map_embed'] ?? ($settings['google_maps_embed'] ?? ''))));
?>

<?= view(theme_view('layouts/page_hero'), [
    'kicker'  => trim((string) ($banner['badge'] ?? '')) ?: 'Hubungi & Bermitra',
    'heading' => trim((string) ($banner['title'] ?? '')) ?: ('Sekretariat & Kemitraan ' . $siteName),
    'lead'    => trim((string) ($banner['subtitle'] ?? '')) ?: 'Hubungi kami untuk informasi pendaftaran Perguruan Islam Al-Madinah, kolaborasi program sosial yatim-dhuafa, ZISWAF, atau kemitraan CSR.',
    'crumbs'  => [['label' => 'Kontak']],
]) ?>

<section class="sec sec-white">
  <div class="wrap">
    <div class="contact-grid">
      <dl class="contact-dl">
        <?php if ($contactAddr !== ''): ?>
          <div class="contact-dl-item">
            <dt class="contact-dl-term"><?= lucide_icon('map-pin', '', 15) ?><span>Alamat Sekretariat &amp; Kompleks</span></dt>
            <dd class="contact-dl-val"><?= esc($contactAddr) ?></dd>
          </div>
        <?php endif; ?>

        <div class="contact-dl-item">
          <dt class="contact-dl-term"><?= lucide_icon('phone', '', 15) ?><span>Telepon &amp; Fax Resmi Yayasan KKMB</span></dt>
          <dd class="contact-dl-val tabular-nums" style="line-height: 1.7;">
            Telp: <a class="text-link" href="tel:02122232616">(021) 2223 2616</a> · <a class="text-link" href="tel:0215382993">(021) 5382 993</a><br>
            HP / WhatsApp: <a class="text-link" href="tel:087771645274">0877 7164 5274</a><br>
            Fax: (021) 5382 993
          </dd>
        </div>

        <div class="contact-dl-item">
          <dt class="contact-dl-term"><?= lucide_icon('globe', '', 15) ?><span>Website Resmi</span></dt>
          <dd class="contact-dl-val">
            <a class="text-link" href="https://almadinahkkmb.sch.id" target="_blank" rel="noopener noreferrer">almadinahkkmb.sch.id <?= lucide_icon('arrow-up-right', '', 14) ?></a>
          </dd>
        </div>

        <?php if ($contactHours !== ''): ?>
          <div class="contact-dl-item">
            <dt class="contact-dl-term"><?= lucide_icon('clock', '', 15) ?><span>Jam Layanan Sekretariat</span></dt>
            <dd class="contact-dl-val"><?= esc($contactHours) ?></dd>
          </div>
        <?php endif; ?>

        <div class="contact-dl-item" style="background-color: var(--ykkmb-green-50); border-color: var(--ykkmb-green-200);">
          <dt class="contact-dl-term"><?= lucide_icon('graduation-cap', '', 15) ?><span>Kontak Unit Pendidikan Al-Madinah</span></dt>
          <dd class="contact-dl-val" style="font-size: 0.875rem; line-height: 1.65;">
            TK Islam Al-Madinah: 0812-1854-5009<br>
            SD Al-Madinah IC: (021) 2223-2616<br>
            SMP Al-Madinah IC: 0812-9908-7425<br>
            SMA Al-Madinah IC: (021) 5382993
          </dd>
        </div>
      </dl>

      <div class="card">
        <div class="sec-kicker">Formulir Pesan &amp; Kemitraan</div>
        <h2 class="sec-title" style="font-size: 1.45rem; margin-bottom: 0.5rem;">Kirim Pesan ke Sekretariat YKKMB</h2>
        <p class="sec-desc" style="margin-top: 0; margin-bottom: 1.25rem;">Sampaikan rencana kolaborasi, dukungan program yatim-dhuafa, pertanyaan PPDB Al-Madinah, atau pesan lainnya.</p>

        <?php if ($flashOk): ?>
          <div class="alert alert-success" role="status"><?= esc($flashOk) ?></div>
        <?php endif; ?>
        <?php if ($flashErr): ?>
          <div class="alert alert-error" role="alert"><?= esc($flashErr) ?></div>
        <?php endif; ?>
        <?php if (! empty($flashErrs) && is_array($flashErrs)): ?>
          <div class="alert alert-error" role="alert">
            <ul style="margin: 0; padding-left: 1.25rem;">
              <?php foreach ($flashErrs as $errItem): ?>
                <li><?= esc($errItem) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <div id="contactFeedback" class="alert hidden" role="status"></div>

        <form id="contactForm" action="<?= esc(base_url('contact/send')) ?>" method="post">
          <?= csrf_field() ?>
          <div class="hp-field" aria-hidden="true">
            <label for="contactHp">Website</label>
            <input type="text" id="contactHp" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-group">
            <label class="form-label" for="contactName">Nama Lengkap / Instansi</label>
            <input class="form-control" type="text" id="contactName" name="name" required value="<?= esc(old('name')) ?>" placeholder="Masukkan nama lengkap atau lembaga">
          </div>

          <div class="form-group">
            <label class="form-label" for="contactEmail">Alamat Email</label>
            <input class="form-control" type="email" id="contactEmail" name="email" required value="<?= esc(old('email')) ?>" placeholder="nama@email.com">
          </div>

          <div class="form-group">
            <label class="form-label" for="contactSubject">Subjek Pesan</label>
            <input class="form-control" type="text" id="contactSubject" name="subject" required value="<?= esc(old('subject')) ?>" placeholder="Contoh: Kemitraan Program Yatim / Info PPDB Al-Madinah">
          </div>

          <div class="form-group">
            <label class="form-label" for="contactMessage">Isi Pesan</label>
            <textarea class="form-control" id="contactMessage" name="message" required minlength="10" maxlength="5000" placeholder="Tuliskan pesan atau rencana kolaborasi Anda..."><?= esc(old('message')) ?></textarea>
            <span class="form-help">Minimal 10 karakter.</span>
          </div>

          <button type="submit" class="btn btn-primary">
            <?= lucide_icon('send', '', 16) ?>
            <span>Kirim Pesan</span>
          </button>
        </form>
      </div>
    </div>

    <?php if ($mapEmbed !== '' && (str_starts_with($mapEmbed, 'https://') || str_starts_with($mapEmbed, '<iframe'))): ?>
      <div class="map-frame">
        <?php if (str_starts_with($mapEmbed, '<iframe')): ?>
          <?= $mapEmbed ?>
        <?php else: ?>
          <iframe src="<?= esc($mapEmbed) ?>" title="Peta Lokasi <?= esc($siteName) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= view(theme_view('layouts/footer')) ?>
