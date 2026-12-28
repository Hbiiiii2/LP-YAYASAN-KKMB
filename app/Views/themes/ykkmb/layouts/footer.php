<?php
$settings       = $settings ?? [];
$cleanText      = static fn (?string $s): string => strtr(trim((string) $s), ['Â·' => '·', 'â€”' => '—', 'â€“' => '–']);

$siteName       = $cleanText($site_name ?? ($settings['site_name'] ?? 'Yayasan Kerukunan Keluarga Muslim BSD')) ?: 'Yayasan Kerukunan Keluarga Muslim BSD';
$logoUrl        = theme_asset('img/logo-ykkmb.png');
$footerDesc     = $cleanText($footer_description ?? ($settings['footer_description'] ?? 'Membangun ukhuwah Islamiyah, pendidikan Islam berkualitas, dan kepedulian sosial yang amanah bagi umat di BSD City sejak 1993.'));
$contactAddress = $cleanText($contact_address ?? ($settings['contact_address'] ?? 'Jl. Puspita Raya Blok L1 No. 1A, Sektor III.2 BSD City, Serpong, Tangerang Selatan 15321'));
$contactPhone   = $cleanText($contact_phone ?? ($settings['contact_phone'] ?? '(021) 5382993'));
$contactEmail   = $cleanText($contact_email ?? ($settings['contact_email'] ?? 'sekretariat@ykkmb.or.id'));

$socialMap = [
    'instagram' => ['label' => 'Instagram', 'icon' => 'instagram', 'val' => $social_instagram ?? ($settings['social_instagram'] ?? '')],
    'facebook'  => ['label' => 'Facebook', 'icon' => 'facebook', 'val' => $social_facebook ?? ($settings['social_facebook'] ?? '')],
    'youtube'   => ['label' => 'YouTube', 'icon' => 'youtube', 'val' => $social_youtube ?? ($settings['social_youtube'] ?? '')],
];

$jsVer = @filemtime(FCPATH . 'themes/' . active_theme() . '/js/script.js') ?: '1';
?>
</main>

<footer class="site-footer">
  <div class="wrap foot-main">
    <div>
      <div class="foot-brand-lockup">
        <div class="foot-logo-box">
          <img src="<?= esc($logoUrl) ?>" alt="Logo Resmi <?= esc($siteName) ?>" width="46" height="46" loading="lazy" decoding="async">
        </div>
        <div>
          <div class="foot-brand-name"><?= esc($siteName) ?></div>
          <div class="foot-brand-arabic">الأخوة الإسلامية · YKKMB</div>
        </div>
      </div>
      <p class="foot-desc"><?= esc($footerDesc) ?></p>
    </div>

    <div>
      <div class="foot-col-title">Tentang KKMB</div>
      <ul class="foot-links">
        <li><a href="<?= esc(base_url('profile')) ?>">Profil &amp; Visi Misi</a></li>
        <li><a href="<?= esc(base_url('teachers')) ?>">Dewan Pembina &amp; Pengurus</a></li>
        <li><a href="<?= esc(base_url('achievements')) ?>">Prestasi &amp; Capaian</a></li>
        <li><a href="<?= esc(base_url('gallery')) ?>">Galeri Kegiatan</a></li>
      </ul>
    </div>

    <div>
      <div class="foot-col-title">Empat Bidang</div>
      <ul class="foot-links">
        <li><a href="<?= esc(base_url('program/bidang-keagamaan')) ?>">I. Bidang Keagamaan</a></li>
        <li><a href="<?= esc(base_url('program/bidang-pendidikan')) ?>">II. Bidang Pendidikan</a></li>
        <li><a href="<?= esc(base_url('program/bidang-sosial-kemanusiaan-dan-rumah-yatim')) ?>">III. Sosial &amp; Rumah Yatim</a></li>
        <li><a href="<?= esc(base_url('program/bidang-usaha-dan-pemakaman')) ?>">IV. Usaha &amp; Pemakaman</a></li>
      </ul>
    </div>

    <div>
      <div class="foot-col-title">Layanan &amp; Portal</div>
      <ul class="foot-links">
        <li><a href="<?= esc(base_url('spmb')) ?>">PPDB Al-Madinah</a></li>
        <li><a href="<?= esc(base_url('contact')) ?>">Kontak &amp; Kemitraan</a></li>
        <li><a href="<?= esc(base_url('downloads')) ?>">Laporan &amp; Publikasi</a></li>
        <li><a href="https://almadinahkkmb.sch.id" target="_blank" rel="noopener noreferrer">almadinahkkmb.sch.id ↗</a></li>
      </ul>
    </div>

    <div>
      <div class="foot-col-title">Kontak</div>
      <div class="foot-contact-list">
        <?php if ($contactAddress !== ''): ?>
          <div class="foot-contact-item">
            <?= lucide_icon('map-pin', '', 15) ?>
            <span><?= esc($contactAddress) ?></span>
          </div>
        <?php endif; ?>
        <div class="foot-contact-item">
          <?= lucide_icon('phone', '', 15) ?>
          <span class="tabular-nums">Telp. (021) 2223 2616, 5382 993<br>HP/WA: 0877 7164 5274<br>Fax. (021) 5382 993</span>
        </div>
        <div class="foot-contact-item">
          <?= lucide_icon('globe', '', 15) ?>
          <a href="https://almadinahkkmb.sch.id" target="_blank" rel="noopener noreferrer">almadinahkkmb.sch.id</a>
        </div>
      </div>
    </div>
  </div>

  <div class="foot-bottom">
    <div class="wrap foot-bottom-inner">
      <div>Copyright &copy; 1993–<span id="year"><?= esc(date('Y')) ?></span> <?= esc($siteName) ?> (YKKMB).</div>

      <div class="foot-bottom-right">
        <div class="foot-bottom-links">
          <a href="<?= esc(base_url('profile')) ?>">Tata Kelola &amp; Amanah</a>
          <a href="<?= esc(base_url('contact')) ?>">Hubungi Kami</a>
        </div>
        <div class="foot-social-row">
          <?php foreach ($socialMap as $meta): ?>
            <?php $sUrl = trim((string) ($meta['val'] ?? '')); ?>
            <?php if ($sUrl !== ''): ?>
              <a class="foot-social-link" href="<?= esc($sUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc($meta['label']) ?> <?= esc($siteName) ?>">
                <?= lucide_icon($meta['icon'], '', 16) ?>
              </a>
            <?php endif; ?>
          <?php endforeach; ?>
          <?php if ($contactPhone !== ''): ?>
            <?php
            $primaryPhoneRaw = trim(explode('/', explode(',', $contactPhone)[0])[0]);
            $primaryTelHref  = preg_replace('/[^0-9+]/', '', $primaryPhoneRaw) ?: '02122232616';
            ?>
            <a class="foot-social-link" href="tel:<?= esc($primaryTelHref) ?>" aria-label="Telepon <?= esc($siteName) ?>">
              <?= lucide_icon('phone', '', 15) ?>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</footer>

<button type="button" class="floating-totop" id="totop" aria-label="Kembali ke atas halaman">
  <?= lucide_icon('arrow-up', '', 18) ?>
</button>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-labelledby="lightboxCap" aria-hidden="true">
  <div class="lightbox-inner">
    <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Tutup pratinjau gambar">
      <?= lucide_icon('x', '', 18) ?>
    </button>
    <img class="lightbox-img" id="lightboxImg" src="" alt="Pratinjau galeri">
    <p class="lightbox-cap" id="lightboxCap"></p>
  </div>
</div>

<div class="toast" id="toast" role="status" aria-live="polite">
  <?= lucide_icon('info', '', 16) ?>
  <span id="toastMsg">Pesan terkirim.</span>
</div>

<script defer src="<?= esc(theme_asset('js/script.js')) ?>?v=<?= esc((string) $jsVer) ?>"></script>
</body>
</html>
