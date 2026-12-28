<?php
$settings    = $settings ?? [];
$cleanText   = static fn (?string $s): string => strtr(trim((string) $s), ['Â·' => '·', 'â€”' => '—', 'â€“' => '–']);

$siteName    = $cleanText($site_name ?? ($settings['site_name'] ?? 'Yayasan Kerukunan Keluarga Muslim BSD')) ?: 'Yayasan Kerukunan Keluarga Muslim BSD';
$siteTagline = $cleanText($site_tagline ?? ($settings['site_tagline'] ?? 'Al-Ukhuwah Al-Islamiyah · Pendidikan, Dakwah & Sosial Umat BSD'));
$rawTitle    = trim((string) ($page_title ?? ($title ?? '')));
$pageTitle   = $rawTitle !== ''
    ? (stripos($rawTitle, 'YKKMB') !== false || stripos($rawTitle, $siteName) !== false ? $rawTitle : $rawTitle . ' — ' . $siteName)
    : $siteName . ' (YKKMB)';
$metaDesc    = $cleanText($meta_description ?? ($site_description ?? ($settings['meta_description'] ?? $siteTagline)));
$logoUrl     = theme_asset('img/logo-ykkmb.png');
$ogImage     = $og_image ?? (function_exists('theme_og') ? theme_og() : theme_asset('img/og-cover.png'));
$ogType      = $og_type ?? 'website';
$currentPath = trim((string) uri_string(), '/');

$isActive = static function (string $path) use ($currentPath): bool {
    $clean = trim($path, '/');
    if ($clean === '') {
        return $currentPath === '';
    }
    return $currentPath === $clean || str_starts_with($currentPath, $clean . '/');
};

$aboutActive = $isActive('profile') || $isActive('teachers');
$progActive  = $isActive('program') || $isActive('extracurriculars');
$newsActive  = $isActive('news') || $isActive('achievements') || $isActive('agenda') || $isActive('gallery') || $isActive('testimonials') || $isActive('downloads');
$joinActive  = $isActive('spmb') || $isActive('contact') || $isActive('faq');

$contactPhone   = $cleanText($contact_phone ?? ($settings['contact_phone'] ?? '(021) 5382993'));
$contactEmail   = $cleanText($contact_email ?? ($settings['contact_email'] ?? 'sekretariat@ykkmb.or.id'));
$contactAddress = $cleanText($contact_address ?? ($settings['contact_address'] ?? 'Jl. Puspita Raya Blok L1 No. 1A, Sektor III.2 BSD City, Tangerang Selatan 15321'));

$tokensVer = @filemtime(FCPATH . 'themes/' . active_theme() . '/css/tokens.css') ?: '1';
$styleVer  = @filemtime(FCPATH . 'themes/' . active_theme() . '/css/style.css') ?: '1';

// Optional live news preview in Mega-Menu when available
$megaRecent = array_slice($latest_news ?? ($news ?? []), 0, 3);
$extraNavItems = function_exists('get_extra_nav_items') ? get_extra_nav_items() : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($pageTitle) ?></title>
<meta name="description" content="<?= esc($metaDesc) ?>">
<meta name="theme-color" content="#165229">
<link rel="canonical" href="<?= esc(current_url()) ?>">
<link rel="icon" type="image/png" href="<?= esc($logoUrl) ?>">
<link rel="apple-touch-icon" href="<?= esc($logoUrl) ?>">
<meta property="og:type" content="<?= esc($ogType) ?>">
<meta property="og:title" content="<?= esc($pageTitle) ?>">
<meta property="og:description" content="<?= esc($metaDesc) ?>">
<meta property="og:url" content="<?= esc(current_url()) ?>">
<meta property="og:image" content="<?= esc($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= esc(theme_asset('css/tokens.css')) ?>?v=<?= esc((string) $tokensVer) ?>">
<link rel="stylesheet" href="<?= esc(theme_asset('css/style.css')) ?>?v=<?= esc((string) $styleVer) ?>">
<?php if (! empty($ldjson)): ?>
<?= $ldjson . "\n" ?>
<?php else: ?>
<script type="application/ld+json">
<?= json_encode([
    '@context'    => 'https://schema.org',
    '@type'       => 'Organization',
    'name'        => $siteName,
    'alternateName' => 'YKKMB / KKMB BSD',
    'description' => $metaDesc,
    'url'         => base_url('/'),
    'logo'        => $logoUrl,
    'foundingDate' => '1993',
    'address'     => [
        '@type'          => 'PostalAddress',
        'streetAddress'  => $contactAddress,
        'addressLocality'=> 'Serpong, Tangerang Selatan',
        'addressRegion'  => 'Banten',
        'postalCode'     => '15321',
        'addressCountry' => 'ID',
    ],
    'email'       => $contactEmail !== '' ? $contactEmail : null,
    'telephone'   => $contactPhone !== '' ? $contactPhone : null,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<?php endif; ?>
</head>
<body<?= ! empty($data_page) ? ' data-page="' . esc($data_page) . '"' : '' ?>>
<a class="skip-link" href="#konten">Lewati ke konten utama</a>

<div class="mega-backdrop" id="megaBackdrop" aria-hidden="true"></div>

<header class="site-header" id="siteHeader">
  <div class="wrap header-inner">
    <div class="brand-group">
      <a class="brand-link" href="<?= esc(base_url('/')) ?>" aria-label="Beranda <?= esc($siteName) ?>">
        <img class="brand-logo" src="<?= esc($logoUrl) ?>" alt="Logo Resmi <?= esc($siteName) ?>" width="48" height="48">
        <span class="brand-lockup">
          <span class="brand-title">Yayasan Kerukunan</span>
          <span class="brand-title">Keluarga Muslim BSD</span>
          <span class="brand-sub">Al-Madinah Islamic Center KKMB</span>
        </span>
      </a>

      <a class="header-promo-badge" href="<?= esc(base_url('spmb')) ?>">
        <?= lucide_icon('graduation-cap', '', 14) ?>
        <span>PPDB Al-Madinah</span>
      </a>
    </div>

    <nav class="primary-nav" id="primaryNav" aria-label="Navigasi utama">
      <div class="nav-item">
        <a class="nav-link-top<?= $isActive('') ? ' active' : '' ?>" href="<?= esc(base_url('/')) ?>"<?= $isActive('') ? ' aria-current="page"' : '' ?>>
          Beranda
        </a>
      </div>

      <!-- Mega-Menu 1: Tentang Kami -->
      <div class="nav-item" data-mega-item="tentang">
        <button type="button" class="nav-trigger<?= $aboutActive ? ' active' : '' ?>" data-mega-trigger="tentang" aria-expanded="false" aria-controls="mega-tentang">
          <span>Tentang Kami</span>
          <?= lucide_icon('chevron-down', 'nav-caret', 14) ?>
        </button>

        <div class="mega-panel" id="mega-tentang" role="region" aria-label="Menu Tentang Kami">
          <div class="mega-body">
            <div class="mega-grid-3">
              <div>
                <div class="mega-heading">Profil Organisasi</div>
                <div class="mega-card-stack">
                  <a class="mega-card" href="<?= esc(base_url('profile')) ?>">
                    <span class="mega-card-ico"><?= lucide_icon('school', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Tentang YKKMB BSD</span>
                      <span class="mega-card-desc">Sejarah berdiri sejak 1993, identitas, dan pengabdian umat di BSD City.</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('teachers')) ?>">
                    <span class="mega-card-ico is-blue"><?= lucide_icon('users', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Dewan Pembina, Pengawas &amp; Pengurus</span>
                      <span class="mega-card-desc">Susunan lengkap 28 tokoh pimpinan &amp; pengurus Yayasan KKMB 2026 (1447–1448 H).</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('profile#visi-misi')) ?>">
                    <span class="mega-card-ico is-purple"><?= lucide_icon('compass', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Visi, Misi &amp; Nilai</span>
                      <span class="mega-card-desc">Semangat Al-Ukhuwah Al-Islamiyah dalam pendidikan, dakwah, dan sosial.</span>
                    </span>
                  </a>
                </div>
              </div>

              <div class="mega-spotlight is-emerald">
                <div>
                  <div class="mega-heading">Unit Pendidikan Resmi</div>
                  <div class="mega-card-title" style="font-size: 1.05rem;">Perguruan Islam Al-Madinah</div>
                  <p class="mega-card-desc" style="margin-top: 0.35rem;">Pendidikan Islam terpadu dari jenjang TK hingga SMA yang berlokasi di Sektor III.2 BSD City, Tangerang Selatan.</p>
                  <div class="mega-mini-stats">
                    <div class="mega-mini-tile"><span class="mega-mini-num">TK Islam</span><span class="mega-mini-lbl">Al-Madinah KKMB</span></div>
                    <div class="mega-mini-tile"><span class="mega-mini-num">SD IC</span><span class="mega-mini-lbl">NPSN 69754602</span></div>
                    <div class="mega-mini-tile"><span class="mega-mini-num">SMP IC</span><span class="mega-mini-lbl">NPSN 69761906</span></div>
                    <div class="mega-mini-tile"><span class="mega-mini-num">SMA IC</span><span class="mega-mini-lbl">NPSN 69830370</span></div>
                  </div>
                </div>
                <div style="margin-top: 1rem;">
                  <a class="text-link" href="<?= esc(base_url('program')) ?>">Jelajahi Unit &amp; Program <?= lucide_icon('arrow-right', '', 14) ?></a>
                </div>
              </div>

              <div class="mega-spotlight is-amethyst">
                <div>
                  <div class="mega-heading" style="color: var(--ykkmb-purple-700);">Kompleks Islamic Center</div>
                  <div class="mega-card-title" style="font-size: 1.05rem;">Ukhuwah Warga Muslim BSD</div>
                  <p class="mega-card-desc" style="margin-top: 0.35rem;">Mengintegrasikan masjid, pendidikan berkualitas, serta asrama rumah yatim dan dhuafa dalam satu ekosistem amanah.</p>
                  <div class="mega-mini-stats">
                    <div class="mega-mini-tile"><span class="mega-mini-num tabular-nums">1993</span><span class="mega-mini-lbl">Tahun Berdiri</span></div>
                    <div class="mega-mini-tile"><span class="mega-mini-num tabular-nums">4 Pilar</span><span class="mega-mini-lbl">Bidang Pengabdian</span></div>
                    <div class="mega-mini-tile"><span class="mega-mini-num">Sektor III.2</span><span class="mega-mini-lbl">BSD City, Serpong</span></div>
                    <div class="mega-mini-tile"><span class="mega-mini-num">Yatim</span><span class="mega-mini-lbl">Asrama &amp; Beasiswa</span></div>
                  </div>
                </div>
                <div style="margin-top: 1rem;">
                  <a class="text-link is-blue" href="<?= esc(base_url('contact')) ?>">Kunjungi Lokasi Kami <?= lucide_icon('arrow-right', '', 14) ?></a>
                </div>
              </div>
            </div>
          </div>
          <div class="mega-footer">
            <span><strong>Nilai Utama:</strong> Ukhuwah · Amanah · Transparan · Berkelanjutan</span>
            <a class="text-link" href="<?= esc(base_url('news')) ?>">Arsip Publikasi &amp; Berita <?= lucide_icon('arrow-right', '', 14) ?></a>
          </div>
        </div>
      </div>

      <!-- Mega-Menu 2: Program -->
      <div class="nav-item" data-mega-item="program">
        <button type="button" class="nav-trigger<?= $progActive ? ' active' : '' ?>" data-mega-trigger="program" aria-expanded="false" aria-controls="mega-program">
          <span>Program</span>
          <?= lucide_icon('chevron-down', 'nav-caret', 14) ?>
        </button>

        <div class="mega-panel" id="mega-program" role="region" aria-label="Menu Program">
          <div class="mega-body">
            <div class="mega-grid-12">
              <div class="mega-col-8">
                <div class="mega-heading">Empat Bidang Resmi Yayasan KKMB</div>
                <div class="mega-card-grid-2">
                  <a class="mega-card" href="<?= esc(base_url('program/bidang-keagamaan')) ?>">
                    <span class="mega-card-ico is-purple"><?= lucide_icon('book-open', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">I. Bidang Keagamaan</span>
                      <span class="mega-card-desc">Ketua I: DR. H. Agus Wahyudi — iman, taqwa, dakwah &amp; silaturrahim warga Muslim BSD.</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('program/bidang-pendidikan')) ?>">
                    <span class="mega-card-ico"><?= lucide_icon('graduation-cap', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">II. Bidang Pendidikan</span>
                      <span class="mega-card-desc">Ketua II: Ir. Hj. Tati Nuryanti Aristianto — Al-Madinah Islamic Center KKMB (TK–SMA).</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('program/bidang-sosial-kemanusiaan-dan-rumah-yatim')) ?>">
                    <span class="mega-card-ico is-blue"><?= lucide_icon('heart-handshake', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">III. Sosial Kemanusiaan &amp; Rumah Yatim</span>
                      <span class="mega-card-desc">Ketua III: Hj. Ruby Tirzana, SE, MM — Rumah Yatim, santunan &amp; kemanusiaan.</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('program/bidang-usaha-dan-pemakaman')) ?>">
                    <span class="mega-card-ico"><?= lucide_icon('briefcase', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">IV. Bidang Usaha &amp; Pemakaman</span>
                      <span class="mega-card-desc">Ketua IV: H. Heri Subagyo, SH, MH — ekonomi ummat &amp; layanan pemakaman muslim BSD.</span>
                    </span>
                  </a>
                </div>
              </div>

              <div class="mega-col-4">
                <div class="mega-spotlight is-dome">
                  <div>
                    <div class="mega-heading" style="color: var(--ykkmb-blue-700);">Penerimaan Murid Baru</div>
                    <div class="mega-card-title" style="font-size: 1.05rem;">SPMB Perguruan Al-Madinah</div>
                    <p class="mega-card-desc" style="margin-top: 0.35rem;">Pendaftaran peserta didik baru TK, SD, SMP, dan SMA Islam Al-Madinah secara daring.</p>
                    <div class="mega-mini-stats">
                      <div class="mega-mini-tile"><span class="mega-mini-num">TK–SMA</span><span class="mega-mini-lbl">Terintegrasi</span></div>
                      <div class="mega-mini-tile"><span class="mega-mini-num">Tahfidz</span><span class="mega-mini-lbl">&amp; Karakter</span></div>
                    </div>
                  </div>
                  <div style="margin-top: 1rem;">
                    <a class="btn btn-primary btn-sm" style="width: 100%;" href="<?= esc(base_url('spmb')) ?>">Daftar SPMB Online <?= lucide_icon('arrow-right', '', 14) ?></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mega-footer">
            <a class="text-link" href="<?= esc(base_url('extracurriculars')) ?>">Ekstrakurikuler &amp; Pembinaan Karakter <?= lucide_icon('arrow-right', '', 14) ?></a>
            <a class="text-link" href="<?= esc(base_url('program')) ?>">Lihat Semua Program YKKMB <?= lucide_icon('arrow-right', '', 14) ?></a>
          </div>
        </div>
      </div>

      <!-- Mega-Menu 3: Dampak & Kabar -->
      <div class="nav-item" data-mega-item="kabar">
        <button type="button" class="nav-trigger<?= $newsActive ? ' active' : '' ?>" data-mega-trigger="kabar" aria-expanded="false" aria-controls="mega-kabar">
          <span>Dampak &amp; Kabar</span>
          <?= lucide_icon('chevron-down', 'nav-caret', 14) ?>
        </button>

        <div class="mega-panel" id="mega-kabar" role="region" aria-label="Menu Dampak dan Kabar">
          <div class="mega-body">
            <div class="mega-grid-12">
              <div class="mega-col-7">
                <div class="mega-heading">Pusat Informasi, Dampak &amp; Dokumentasi</div>
                <div class="mega-card-grid-2">
                  <a class="mega-card" href="<?= esc(base_url('news')) ?>">
                    <span class="mega-card-ico"><?= lucide_icon('newspaper', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Berita &amp; Kegiatan</span>
                      <span class="mega-card-desc">Liputan terkini aksi sosial, pendidikan Al-Madinah, dan syiar umat.</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('achievements')) ?>">
                    <span class="mega-card-ico is-blue"><?= lucide_icon('trophy', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Prestasi &amp; Capaian</span>
                      <span class="mega-card-desc">Rekam jejak prestasi santri, siswa Al-Madinah, dan capaian yayasan.</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('downloads')) ?>">
                    <span class="mega-card-ico is-purple"><?= lucide_icon('file-text', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Laporan &amp; Publikasi</span>
                      <span class="mega-card-desc">Brosur PPDB, laporan kegiatan tahunan, dan dokumen resmi yayasan.</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('gallery')) ?>">
                    <span class="mega-card-ico"><?= lucide_icon('images', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Galeri &amp; Agenda</span>
                      <span class="mega-card-desc">Dokumentasi visual dan kalender kegiatan resmi YKKMB BSD.</span>
                    </span>
                  </a>
                </div>
              </div>

              <div class="mega-col-5">
                <div class="mega-heading">Terbaru dari Lapangan</div>
                <div class="mega-feed-list">
                  <?php if (! empty($megaRecent)): ?>
                    <?php foreach ($megaRecent as $mr): ?>
                      <a class="mega-feed-item" href="<?= esc(base_url('news/' . ($mr['slug'] ?? ''))) ?>">
                        <div class="mega-feed-meta">
                          <?= esc(trim(explode(',', (string) ($mr['category'] ?? 'Berita'))[0] ?? 'Berita')) ?>
                          <?php if (! empty($mr['published_at'])): ?>
                            · <?= esc(date('d M Y', strtotime((string) $mr['published_at']))) ?>
                          <?php endif; ?>
                        </div>
                        <div class="mega-feed-title"><?= esc($mr['title'] ?? '') ?></div>
                      </a>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <a class="mega-feed-item" href="<?= esc(base_url('agenda')) ?>">
                      <div class="mega-feed-meta">Agenda Terdekat</div>
                      <div class="mega-feed-title">Lihat Kalender Kegiatan Yayasan &amp; Perguruan Al-Madinah</div>
                    </a>
                    <a class="mega-feed-item" href="<?= esc(base_url('testimonials')) ?>">
                      <div class="mega-feed-meta">Suara Komunitas</div>
                      <div class="mega-feed-title">Kisah &amp; Testimoni Wali Murid, Alumni, dan Jamaah BSD</div>
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="mega-footer">
            <div class="mega-pills">
              <a class="mega-pill-chip" href="<?= esc(base_url('news')) ?>">Semua Publikasi</a>
              <a class="mega-pill-chip" href="<?= esc(base_url('news?category=Keagamaan')) ?>">Keagamaan</a>
              <a class="mega-pill-chip" href="<?= esc(base_url('news?category=Pendidikan')) ?>">Pendidikan</a>
              <a class="mega-pill-chip" href="<?= esc(base_url('news?category=Sosial')) ?>">Sosial &amp; Yatim</a>
              <a class="mega-pill-chip" href="<?= esc(base_url('news?category=Usaha')) ?>">Usaha &amp; Pemakaman</a>
              <a class="mega-pill-chip" href="<?= esc(base_url('agenda')) ?>">Agenda</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Mega-Menu 4: Mari Berkontribusi -->
      <div class="nav-item" data-mega-item="kontribusi">
        <button type="button" class="nav-trigger<?= $joinActive ? ' active' : '' ?>" data-mega-trigger="kontribusi" aria-expanded="false" aria-controls="mega-kontribusi">
          <span>Mari Berkontribusi</span>
          <?= lucide_icon('chevron-down', 'nav-caret', 14) ?>
        </button>

        <div class="mega-panel" id="mega-kontribusi" role="region" aria-label="Menu Mari Berkontribusi">
          <div class="mega-body">
            <div class="mega-grid-12">
              <div class="mega-col-7">
                <div class="mega-heading">Pilih Jalur Kebaikan &amp; Layanan</div>
                <div class="mega-card-stack">
                  <a class="mega-card" href="<?= esc(base_url('contact')) ?>">
                    <span class="mega-card-ico"><?= lucide_icon('heart-handshake', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Bermitra &amp; Donasi Program Sosial</span>
                      <span class="mega-card-desc">Kolaborasi CSR, dukungan Asrama Yatim &amp; Dhuafa, serta program ZISWAF YKKMB.</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('spmb')) ?>">
                    <span class="mega-card-ico is-blue"><?= lucide_icon('graduation-cap', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Pendaftaran Murid Baru (SPMB Online)</span>
                      <span class="mega-card-desc">Daftarkan putra-putri Anda di TK, SD, SMP, atau SMA Al-Madinah Islamic Center.</span>
                    </span>
                  </a>
                  <a class="mega-card" href="<?= esc(base_url('faq')) ?>">
                    <span class="mega-card-ico is-purple"><?= lucide_icon('help-circle', '', 18) ?></span>
                    <span>
                      <span class="mega-card-title">Tanya Jawab (FAQ) &amp; Sekretariat</span>
                      <span class="mega-card-desc">Panduan cepat seputar pendaftaran, jadwal layanan, dan program yayasan.</span>
                    </span>
                  </a>
                </div>
              </div>

              <div class="mega-col-5">
                <div class="mega-spotlight is-emerald">
                  <div>
                    <div class="mega-heading">Kolaborasi Terukur &amp; Amanah</div>
                    <div class="mega-card-title" style="font-size: 1.05rem;">Bersama Menguatkan Umat di BSD</div>
                    <p class="mega-card-desc" style="margin-top: 0.35rem;">Setiap dukungan pendidikan dan santunan dikelola transparan demi melahirkan generasi berilmu dan berakhlak.</p>
                    <div class="mega-mini-stats">
                      <div class="mega-mini-tile"><span class="mega-mini-num tabular-nums">33+ Thn</span><span class="mega-mini-lbl">Sejak 1993</span></div>
                      <div class="mega-mini-tile"><span class="mega-mini-num tabular-nums">4 Jenjang</span><span class="mega-mini-lbl">TK – SMA</span></div>
                    </div>
                  </div>
                  <div class="sec-actions" style="margin-top: 1rem;">
                    <a class="btn btn-primary btn-sm" href="<?= esc(base_url('contact')) ?>">Ajukan Kemitraan</a>
                    <a class="btn btn-secondary btn-sm" href="<?= esc(base_url('spmb')) ?>">SPMB Online</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <div class="header-utils">
      <button type="button" class="icon-util-btn" id="searchToggleBtn" aria-label="Buka pencarian" aria-expanded="false" aria-controls="headerSearchOverlay">
        <?= lucide_icon('search', '', 17) ?>
      </button>
      <span class="lang-pill" title="Semboyan: Al-Ukhuwah Al-Islamiyah">الأخوة الإسلامية</span>
      <button type="button" class="mobile-toggle-btn" id="mobileMenuBtn" aria-expanded="false" aria-controls="mobileDrawer">
        <?= lucide_icon('menu', '', 18) ?>
        <span>Menu</span>
      </button>
    </div>
  </div>

  <!-- Expandable Inline Search Bar (yiim.or.id full-width pattern) -->
  <div class="header-search-overlay" id="headerSearchOverlay" aria-hidden="true">
    <form class="header-search-form" action="<?= esc(base_url('news')) ?>" method="get" role="search">
      <div class="header-search-input-wrap">
        <?= lucide_icon('search', '', 18) ?>
        <label class="sr-only" for="headerSearchInput">Cari berita, program, atau informasi YKKMB</label>
        <input class="header-search-input" type="search" id="headerSearchInput" name="search" placeholder="Cari program, berita, kajian, atau info PPDB Al-Madinah...">
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Cari</button>
      <button type="button" class="icon-util-btn" id="searchCloseBtn" aria-label="Tutup pencarian">
        <?= lucide_icon('x', '', 18) ?>
      </button>
    </form>
  </div>
</header>

<!-- Mobile Navigation Drawer -->
<nav class="mobile-drawer" id="mobileDrawer" aria-label="Navigasi mobile">
  <div class="mobile-drawer-panel">
    <div class="mobile-drawer-head">
      <div style="display:flex;align-items:center;gap:0.65rem;">
        <img src="<?= esc($logoUrl) ?>" alt="Logo YKKMB" width="36" height="36" style="object-fit:contain;">
        <div>
          <div style="font-family:var(--font-display);font-weight:800;font-size:0.875rem;color:var(--ykkmb-ink-950);">YKKMB BSD</div>
          <div style="font-size:0.72rem;color:var(--ykkmb-green-700);">Al-Ukhuwah Al-Islamiyah</div>
        </div>
      </div>
      <button type="button" class="icon-util-btn" id="mobileDrawerClose" aria-label="Tutup menu">
        <?= lucide_icon('x', '', 18) ?>
      </button>
    </div>

    <div class="mobile-drawer-body">
      <form action="<?= esc(base_url('news')) ?>" method="get" role="search" style="display:flex;gap:0.5rem;">
        <input class="form-control" type="search" name="search" placeholder="Cari informasi YKKMB...">
        <button type="submit" class="btn btn-primary btn-sm" aria-label="Cari"><?= lucide_icon('search', '', 16) ?></button>
      </form>

      <div>
        <div class="mobile-nav-group-title">Profil &amp; Program</div>
        <div class="mobile-nav-list">
          <a class="mobile-nav-link<?= $isActive('') ? ' active' : '' ?>" href="<?= esc(base_url('/')) ?>">Beranda <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('profile') ? ' active' : '' ?>" href="<?= esc(base_url('profile')) ?>">Tentang YKKMB <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('program') ? ' active' : '' ?>" href="<?= esc(base_url('program')) ?>">Program &amp; Pilar <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('teachers') ? ' active' : '' ?>" href="<?= esc(base_url('teachers')) ?>">Pimpinan &amp; Pendidik <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('extracurriculars') ? ' active' : '' ?>" href="<?= esc(base_url('extracurriculars')) ?>">Ekstrakurikuler <?= lucide_icon('chevron-right', '', 15) ?></a>
        </div>
      </div>

      <div>
        <div class="mobile-nav-group-title">Dampak &amp; Kabar</div>
        <div class="mobile-nav-list">
          <a class="mobile-nav-link<?= $isActive('news') ? ' active' : '' ?>" href="<?= esc(base_url('news')) ?>">Berita &amp; Kegiatan <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('achievements') ? ' active' : '' ?>" href="<?= esc(base_url('achievements')) ?>">Prestasi &amp; Capaian <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('agenda') ? ' active' : '' ?>" href="<?= esc(base_url('agenda')) ?>">Agenda Yayasan <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('gallery') ? ' active' : '' ?>" href="<?= esc(base_url('gallery')) ?>">Galeri Foto <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('downloads') ? ' active' : '' ?>" href="<?= esc(base_url('downloads')) ?>">Laporan &amp; Unduhan <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('testimonials') ? ' active' : '' ?>" href="<?= esc(base_url('testimonials')) ?>">Testimoni <?= lucide_icon('chevron-right', '', 15) ?></a>
        </div>
      </div>

      <div>
        <div class="mobile-nav-group-title">Layanan &amp; Kontribusi</div>
        <div class="mobile-nav-list">
          <a class="mobile-nav-link<?= $isActive('spmb') ? ' active' : '' ?>" href="<?= esc(base_url('spmb')) ?>">Daftar PPDB / SPMB Online <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('faq') ? ' active' : '' ?>" href="<?= esc(base_url('faq')) ?>">Tanya Jawab (FAQ) <?= lucide_icon('chevron-right', '', 15) ?></a>
          <a class="mobile-nav-link<?= $isActive('contact') ? ' active' : '' ?>" href="<?= esc(base_url('contact')) ?>">Kontak &amp; Kemitraan <?= lucide_icon('chevron-right', '', 15) ?></a>
          <?php foreach ($extraNavItems as $extra): ?>
            <a class="mobile-nav-link" href="<?= esc($extra['url']) ?>" target="<?= esc($extra['target'] ?? '_self') ?>"><?= esc($extra['title']) ?> <?= lucide_icon('external-link', '', 14) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div style="margin-top:auto;padding-top:1rem;border-top:1px solid var(--ykkmb-border);display:grid;gap:0.6rem;">
        <a class="btn btn-primary" href="<?= esc(base_url('spmb')) ?>">Daftar PPDB Al-Madinah</a>
        <a class="btn btn-secondary" href="<?= esc(base_url('contact')) ?>">Hubungi &amp; Bermitra</a>
      </div>
    </div>
  </div>
</nav>

<main id="konten">
