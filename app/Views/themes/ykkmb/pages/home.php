<?= view(theme_view('layouts/header')) ?>

<?php
helper('theme');
$settings    = $settings ?? [];
$cleanText   = static fn (?string $s): string => strtr(trim((string) $s), ['Â·' => '·', 'â€”' => '—', 'â€“' => '–']);

$siteName    = $cleanText($site_name ?? ($settings['site_name'] ?? 'Yayasan Kerukunan Keluarga Muslim BSD')) ?: 'Yayasan Kerukunan Keluarga Muslim BSD';
$aboutData     = is_array($about ?? null) ? $about : (json_decode((string) ($settings['about'] ?? '{}'), true) ?: []);
$principalData = is_array($principal ?? null) ? $principal : (json_decode((string) ($settings['principal'] ?? '{}'), true) ?: []);
$counterStats  = is_array($counter_stats ?? null) ? $counter_stats : (json_decode((string) ($settings['counter_stats'] ?? '[]'), true) ?: []);

$resolveMedia = static function (?string $raw): string {
    $v = trim((string) $raw);
    if ($v === '') {
        return '';
    }
    if (preg_match('#^https?://localhost(?::\d+)?/(.*)$#i', $v, $m)) {
        return base_url(ltrim($m[1], '/'));
    }
    if (str_starts_with($v, 'http://') || str_starts_with($v, 'https://') || str_starts_with($v, '/') || str_starts_with($v, 'data:')) {
        return $v;
    }
    return base_url(ltrim($v, '/'));
};

// Merge & deduplicate recent + featured news for 4-column Field Updates section
$mergedNews = [];
$seenIds    = [];
foreach (array_merge($latest_news ?? [], $news ?? []) as $nItem) {
    $nid = $nItem['id'] ?? ($nItem['slug'] ?? uniqid());
    if (! isset($seenIds[$nid])) {
        $seenIds[$nid] = true;
        $mergedNews[] = $nItem;
    }
}
$newsCards = array_slice($mergedNews, 0, 4);

// Prepare 4 Official Bidang Yayasan KKMB (exact from 2026 profile poster)
$defaultPillarMeta = [
    [
        'kicker' => 'BIDANG I · KEAGAMAAN',
        'accent' => 'purple',
        'image'  => theme_asset('img/hero-dakwah.jpg'),
        'title'  => 'I. Bidang Keagamaan',
        'desc'   => 'Ketua I: DR. H. Agus Wahyudi — meningkatkan iman dan taqwa serta mempererat tali silaturrahim antar warga Muslim BSD melalui dakwah dan kajian rutin.',
        'url'    => base_url('program/bidang-keagamaan'),
    ],
    [
        'kicker' => 'BIDANG II · PENDIDIKAN',
        'accent' => 'green',
        'image'  => theme_asset('img/hero-pendidikan.jpg'),
        'title'  => 'II. Bidang Pendidikan',
        'desc'   => 'Ketua II: Ir. Hj. Tati Nuryanti Aristianto — menaungi Al-Madinah Islamic Center KKMB jenjang TK, SD, SMP, hingga SMA di Sektor III.2 BSD City.',
        'url'    => base_url('program/bidang-pendidikan'),
    ],
    [
        'kicker' => 'BIDANG III · SOSIAL & YATIM',
        'accent' => 'blue',
        'image'  => theme_asset('img/hero-yatim.jpg'),
        'title'  => 'III. Bidang Sosial Kemanusiaan & Rumah Yatim',
        'desc'   => 'Ketua III: Hj. Ruby Tirzana, SE, MM — mengelola Rumah Yatim KKMB, beasiswa pendidikan, santunan dhuafa, dan aksi kemanusiaan warga Muslim BSD.',
        'url'    => base_url('program/bidang-sosial-kemanusiaan-dan-rumah-yatim'),
    ],
    [
        'kicker' => 'BIDANG IV · USAHA & PEMAKAMAN',
        'accent' => 'green',
        'image'  => theme_asset('img/pillar-pemberdayaan.jpg'),
        'title'  => 'IV. Bidang Usaha & Pemakaman',
        'desc'   => 'Ketua IV: H. Heri Subagyo, SH, MH — menggerakkan pemberdayaan ekonomi ummat, unit usaha yayasan, serta layanan pemakaman muslim bagi warga BSD.',
        'url'    => base_url('program/bidang-usaha-dan-pemakaman'),
    ],
];

$pillarCards = [];
$dbPrograms  = array_slice($programs ?? [], 0, 4);
if (count($dbPrograms) >= 4) {
    foreach ($dbPrograms as $i => $prog) {
        $fallback = $defaultPillarMeta[$i] ?? $defaultPillarMeta[0];
        $progImg  = function_exists('program_image_url') ? program_image_url($prog) : '';
        $pillarCards[] = [
            'kicker' => $fallback['kicker'],
            'accent' => $fallback['accent'],
            'image'  => $progImg !== '' ? $progImg : $fallback['image'],
            'title'  => $cleanText($prog['title'] ?? $fallback['title']),
            'desc'   => $cleanText($prog['description'] ?? $fallback['desc']),
            'url'    => function_exists('program_link') ? program_link($prog, 'program') : $fallback['url'],
        ];
    }
} else {
    $pillarCards = $defaultPillarMeta;
}

// Impact stats (verified official 2026 KKMB milestones)
$impactItems = ! empty($counterStats) ? array_slice($counterStats, 0, 4) : [
    ['number' => '1993', 'suffix' => '', 'label' => 'Berdiri di BSD City'],
    ['number' => '4', 'suffix' => '', 'label' => 'Bidang Resmi Yayasan'],
    ['number' => '4', 'suffix' => '', 'label' => 'Jenjang Al-Madinah (TK–SMA)'],
    ['number' => '28', 'suffix' => '', 'label' => 'Pembina, Pengawas & Pengurus'],
];

// Official Ketua Umum Dewan Pengurus 2026 (H. Herman A.E)
$leaderName  = $cleanText($principalData['name'] ?? 'H. Herman A.E') ?: 'H. Herman A.E';
$leaderRole  = $cleanText($principalData['role_title'] ?? ($principalData['role'] ?? 'Ketua Umum Dewan Pengurus Yayasan KKMB')) ?: 'Ketua Umum Dewan Pengurus Yayasan KKMB';
$leaderQuote = $cleanText($principalData['quote'] ?? 'Yayasan KKMB berkhidmat meningkatkan iman dan taqwa, mempererat tali silaturrahim antar warga Muslim BSD, serta menumbuhkan kepedulian sosial dalam rangka pemberdayaan ekonomi ummat.');
$leaderMsg   = $cleanText($principalData['welcome_message'] ?? 'Bersama Dewan Pembina (Ir. H. Eko Ariwandono), Dewan Pengawas (H. Djodjo Subagdja, SE), dan seluruh jajaran Dewan Pengurus, kami menguatkan 4 bidang pengabdian: Keagamaan, Pendidikan, Sosial Kemanusiaan & Rumah Yatim, serta Usaha & Pemakaman.');
$leaderPhoto = $resolveMedia($principalData['photo'] ?? '/themes/ykkmb/img/pengurus/ketua-umum-herman-ae.jpg');
$leaderInit  = 'HA';

$aboutPhotoRaw = trim((string) ($aboutData['image'] ?? ''));
$aboutPhoto    = ($aboutPhotoRaw !== '' && ! str_contains($aboutPhotoRaw, 'smkpgri5'))
    ? $resolveMedia($aboutPhotoRaw)
    : theme_asset('img/gedung-almadinah-kkmb.jpg');

$aboutCopy = $cleanText($aboutData['content_1'] ?? 'Yayasan Kerukunan Keluarga Muslim BSD (KKMB / YKKMB) merupakan lembaga sosial, keagamaan, kemanusiaan, dan pendidikan warga Muslim BSD yang berpusat di Al-Madinah Islamic Center KKMB, Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong, Tangerang Selatan.');
?>

<!-- ======================================================================
     SECTION 1: ORBIT GLASS HERO SLIDER (yiim.or.id Signature Hero)
     ====================================================================== -->
<section class="ykkmb-hero" id="ykkmbHeroSlider" aria-roledescription="carousel" aria-label="Sorotan Yayasan Kerukunan Keluarga Muslim BSD">
  <div class="hero-track" id="heroTrack">

    <!-- SLIDE 1: Emerald Forest — Al-Madinah Islamic Center KKMB -->
    <article class="hero-slide" data-theme="emerald" data-slide-index="0" aria-label="Slide 1 dari 3: Al-Madinah Islamic Center KKMB">
      <img class="hero-bg-photo" src="<?= esc(theme_asset('img/hero-pendidikan.jpg')) ?>" alt="Siswa Al-Madinah Islamic Center KKMB BSD sedang belajar bersama" fetchpriority="high">
      <div class="hero-scrim" aria-hidden="true"></div>
      <svg class="hero-orbit-svg" viewBox="0 0 1440 640" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
        <circle cx="1050" cy="300" r="210" fill="none" stroke="rgba(181,234,194,0.48)" stroke-width="1.5" stroke-dasharray="6 8"></circle>
        <circle cx="1050" cy="300" r="300" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1"></circle>
        <circle cx="840" cy="300" r="5" fill="#b5eac2"></circle>
        <circle cx="1220" cy="115" r="4" fill="#ffffff"></circle>
      </svg>

      <div class="wrap hero-grid">
        <div>
          <div class="hero-pill-tag">
            <span class="hero-pill-dot"><?= lucide_icon('graduation-cap', '', 13) ?></span>
            <span>Al-Madinah Islamic Center KKMB · 2026 / 1447–1448 H</span>
          </div>

          <h1 class="hero-heading">
            Meningkatkan Iman, Ukhuwah
            <span class="hero-heading-accent">&amp; Kepedulian Warga Muslim BSD.</span>
          </h1>

          <p class="hero-desc">
            Yayasan Kerukunan Keluarga Muslim BSD (KKMB) berkhidmat di Bidang Keagamaan, Pendidikan (TK–SMA Al-Madinah Islamic Center), Sosial Kemanusiaan &amp; Rumah Yatim, serta Usaha &amp; Pemakaman di BSD City.
          </p>

          <div class="hero-meta-row">
            <span class="hero-meta-item"><?= lucide_icon('map-pin', '', 15) ?> Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Tangsel 15321</span>
            <span class="hero-meta-item"><?= lucide_icon('globe', '', 15) ?> almadinahkkmb.sch.id</span>
          </div>

          <div class="hero-stats-grid">
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('layers', '', 16) ?></span>
              <span>
                <span class="hero-stat-val tabular-nums">4 Bidang</span>
                <span class="hero-stat-lbl">Resmi Yayasan KKMB</span>
              </span>
            </div>
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('school', '', 16) ?></span>
              <span>
                <span class="hero-stat-val">TK–SMA</span>
                <span class="hero-stat-lbl">Al-Madinah IC KKMB</span>
              </span>
            </div>
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('users', '', 16) ?></span>
              <span>
                <span class="hero-stat-val tabular-nums">28 Tokoh</span>
                <span class="hero-stat-lbl">Pembina, Pengawas &amp; Pengurus</span>
              </span>
            </div>
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('phone', '', 16) ?></span>
              <span>
                <span class="hero-stat-val tabular-nums">5382 993</span>
                <span class="hero-stat-lbl">Sekretariat KKMB</span>
              </span>
            </div>
          </div>

          <div class="hero-actions">
            <a class="btn-hero-primary" href="<?= esc(base_url('spmb')) ?>">
              <span>Daftar PPDB Al-Madinah</span>
              <?= lucide_icon('arrow-right', '', 15) ?>
            </a>
            <a class="btn-hero-outline" href="<?= esc(base_url('teachers')) ?>">
              <span>Struktur Pengurus 2026</span>
            </a>
          </div>
        </div>

        <div class="hero-float-col">
          <aside class="hero-float-card" aria-label="Ringkasan Al-Madinah Islamic Center KKMB">
            <div class="hero-float-top">
              <span class="hero-float-badge">Sekretariat Resmi KKMB</span>
              <span class="hero-float-ico"><?= lucide_icon('school', '', 17) ?></span>
            </div>
            <div class="hero-float-number">Al-Madinah IC</div>
            <div class="hero-float-caption">Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City, Serpong - Tangsel 15321</div>
            <div class="hero-float-sub">
              <div>
                <span class="hero-float-sub-val tabular-nums">(021) 2223 2616</span>
                <span class="hero-float-sub-lbl">Telp. / Fax 5382 993</span>
              </div>
              <div>
                <span class="hero-float-sub-val tabular-nums">0877 7164 5274</span>
                <span class="hero-float-sub-lbl">Hotline Layanan</span>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </article>

    <!-- SLIDE 2: Dome Steel Navy — III. Bidang Sosial Kemanusiaan & Rumah Yatim -->
    <article class="hero-slide" data-theme="dome" data-slide-index="1" aria-label="Slide 2 dari 3: Bidang Sosial Kemanusiaan dan Rumah Yatim">
      <img class="hero-bg-photo" src="<?= esc(theme_asset('img/hero-yatim.jpg')) ?>" alt="Kegiatan pembinaan dan santunan Rumah Yatim KKMB BSD" loading="lazy">
      <div class="hero-scrim" aria-hidden="true"></div>
      <svg class="hero-orbit-svg" viewBox="0 0 1440 640" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
        <circle cx="1050" cy="300" r="210" fill="none" stroke="rgba(232,201,131,0.45)" stroke-width="1.5" stroke-dasharray="6 8"></circle>
        <circle cx="1050" cy="300" r="300" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1"></circle>
        <circle cx="840" cy="300" r="5" fill="#e8c983"></circle>
        <circle cx="1220" cy="115" r="4" fill="#ffffff"></circle>
      </svg>

      <div class="wrap hero-grid">
        <div>
          <div class="hero-pill-tag">
            <span class="hero-pill-dot"><?= lucide_icon('heart-handshake', '', 13) ?></span>
            <span>III. Bidang Sosial Kemanusiaan &amp; Rumah Yatim</span>
          </div>

          <h2 class="hero-heading">
            Merawat Harapan Yatim
            <span class="hero-heading-accent">&amp; Kepedulian Sosial Warga BSD.</span>
          </h2>

          <p class="hero-desc">
            Dikoordinasikan oleh Ketua III Hj. Ruby Tirzana, SE, MM, Bidang Sosial Kemanusiaan &amp; Rumah Yatim KKMB menghadirkan pengasuhan bermartabat, beasiswa pendidikan Al-Madinah, serta santunan dhuafa yang amanah.
          </p>

          <div class="hero-meta-row">
            <span class="hero-meta-item"><?= lucide_icon('home', '', 15) ?> Rumah Yatim Kompleks Al-Madinah BSD</span>
            <span class="hero-meta-item"><?= lucide_icon('shield-check', '', 15) ?> Dikelola Transparan &amp; Akuntabel</span>
          </div>

          <div class="hero-stats-grid">
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('home', '', 16) ?></span>
              <span>
                <span class="hero-stat-val">Rumah Yatim</span>
                <span class="hero-stat-lbl">Pengasuhan Terpadu</span>
              </span>
            </div>
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('graduation-cap', '', 16) ?></span>
              <span>
                <span class="hero-stat-val">Beasiswa</span>
                <span class="hero-stat-lbl">Sekolah Al-Madinah</span>
              </span>
            </div>
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('heart-handshake', '', 16) ?></span>
              <span>
                <span class="hero-stat-val">Santunan</span>
                <span class="hero-stat-lbl">Rutin &amp; Ramadhan</span>
              </span>
            </div>
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('briefcase', '', 16) ?></span>
              <span>
                <span class="hero-stat-val">Pemakaman</span>
                <span class="hero-stat-lbl">Bidang IV Warga BSD</span>
              </span>
            </div>
          </div>

          <div class="hero-actions">
            <a class="btn-hero-primary" href="<?= esc(base_url('contact')) ?>">
              <span>Salurkan Kepedulian &amp; Bermitra</span>
              <?= lucide_icon('arrow-right', '', 15) ?>
            </a>
            <a class="btn-hero-outline" href="<?= esc(base_url('program/bidang-sosial-kemanusiaan-dan-rumah-yatim')) ?>">
              <span>Detail Bidang III</span>
            </a>
          </div>
        </div>

        <div class="hero-float-col">
          <aside class="hero-float-card" aria-label="Koordinator Bidang Sosial">
            <div class="hero-float-top">
              <span class="hero-float-badge">Bidang III Yayasan KKMB</span>
              <span class="hero-float-ico"><?= lucide_icon('heart-handshake', '', 17) ?></span>
            </div>
            <div class="hero-float-number">Rumah Yatim</div>
            <div class="hero-float-caption">Meningkatkan kepedulian sosial dalam rangka pemberdayaan ekonomi ummat</div>
            <div class="hero-float-sub">
              <div>
                <span class="hero-float-sub-val">Ketua III</span>
                <span class="hero-float-sub-lbl">Hj. Ruby Tirzana, SE, MM</span>
              </div>
              <div>
                <span class="hero-float-sub-val">Ketua IV</span>
                <span class="hero-float-sub-lbl">H. Heri Subagyo, SH, MH</span>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </article>

    <!-- SLIDE 3: Deep Amethyst — I. Bidang Keagamaan & Ukhuwah BSD -->
    <article class="hero-slide" data-theme="amethyst" data-slide-index="2" aria-label="Slide 3 dari 3: Bidang Keagamaan dan Silaturrahim Warga Muslim BSD">
      <img class="hero-bg-photo" src="<?= esc(theme_asset('img/hero-dakwah.jpg')) ?>" alt="Suasana silaturrahim dan kajian keagamaan warga Muslim BSD" loading="lazy">
      <div class="hero-scrim" aria-hidden="true"></div>
      <svg class="hero-orbit-svg" viewBox="0 0 1440 640" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
        <circle cx="1050" cy="300" r="210" fill="none" stroke="rgba(223,206,240,0.45)" stroke-width="1.5" stroke-dasharray="6 8"></circle>
        <circle cx="1050" cy="300" r="300" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1"></circle>
        <circle cx="840" cy="300" r="5" fill="#dfcef0"></circle>
        <circle cx="1220" cy="115" r="4" fill="#ffffff"></circle>
      </svg>

      <div class="wrap hero-grid">
        <div>
          <div class="hero-pill-tag">
            <span class="hero-pill-dot"><?= lucide_icon('sparkles', '', 13) ?></span>
            <span>الأخوة الإسلامية · I. Bidang Keagamaan KKMB</span>
          </div>

          <h2 class="hero-heading">
            Merajut Tali Silaturrahim
            <span class="hero-heading-accent">Antar Warga Muslim BSD.</span>
          </h2>

          <p class="hero-desc">
            Dikoordinasikan oleh Ketua I DR. H. Agus Wahyudi bersama seluruh Dewan Pembina, Pengawas, dan Pengurus untuk meningkatkan iman dan taqwa serta menjaga kerukunan keluarga muslim di BSD City.
          </p>

          <div class="hero-meta-row">
            <span class="hero-meta-item"><?= lucide_icon('users', '', 15) ?> Halal Bi Halal &amp; Silaturrahim Keluarga Muslim BSD</span>
            <span class="hero-meta-item"><?= lucide_icon('calendar', '', 15) ?> Tahun 2026 · 1447–1448 H</span>
          </div>

          <div class="hero-stats-grid">
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('users', '', 16) ?></span>
              <span>
                <span class="hero-stat-val tabular-nums">8 Tokoh</span>
                <span class="hero-stat-lbl">Dewan Pembina</span>
              </span>
            </div>
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('shield-check', '', 16) ?></span>
              <span>
                <span class="hero-stat-val tabular-nums">7 Tokoh</span>
                <span class="hero-stat-lbl">Dewan Pengawas</span>
              </span>
            </div>
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('briefcase', '', 16) ?></span>
              <span>
                <span class="hero-stat-val tabular-nums">13 Tokoh</span>
                <span class="hero-stat-lbl">Dewan Pengurus</span>
              </span>
            </div>
            <div class="hero-stat-tile">
              <span class="hero-stat-ico"><?= lucide_icon('compass', '', 16) ?></span>
              <span>
                <span class="hero-stat-val">Ukhuwah</span>
                <span class="hero-stat-lbl">Warga Muslim BSD</span>
              </span>
            </div>
          </div>

          <div class="hero-actions">
            <a class="btn-hero-primary" href="<?= esc(base_url('agenda')) ?>">
              <span>Lihat Agenda &amp; Kajian</span>
              <?= lucide_icon('arrow-right', '', 15) ?>
            </a>
            <a class="btn-hero-outline" href="<?= esc(base_url('profile')) ?>">
              <span>Visi, Misi &amp; Profil</span>
            </a>
          </div>
        </div>

        <div class="hero-float-col">
          <aside class="hero-float-card" aria-label="Pimpinan Organ Yayasan KKMB">
            <div class="hero-float-top">
              <span class="hero-float-badge">Pimpinan Yayasan 2026</span>
              <span class="hero-float-ico"><?= lucide_icon('compass', '', 17) ?></span>
            </div>
            <div class="hero-float-number">الأخوة الإسلامية</div>
            <div class="hero-float-caption">Ketua Pembina: Ir. H. Eko Ariwandono · Ketua Pengawas: H. Djodjo Subagdja, SE</div>
            <div class="hero-float-sub">
              <div>
                <span class="hero-float-sub-val">H. Herman A.E</span>
                <span class="hero-float-sub-lbl">Ketua Umum Pengurus</span>
              </div>
              <div>
                <span class="hero-float-sub-val">1447–1448 H</span>
                <span class="hero-float-sub-lbl">Periode Berjalan</span>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </article>

  </div>

  <!-- Floating Glass Pill Control Bar -->
  <div class="hero-controls-wrap">
    <div class="hero-controls-pill" role="group" aria-label="Kontrol slide sorotan">
      <button type="button" class="hero-ctrl-icon" id="heroPrev" aria-label="Slide sebelumnya">
        <?= lucide_icon('chevron-left', '', 16) ?>
      </button>

      <div class="hero-slide-tabs" role="tablist" aria-label="Pilih sorotan">
        <button type="button" class="hero-tab-btn active" data-hero-go="0" data-theme="emerald" role="tab" aria-selected="true">Al-Madinah</button>
        <button type="button" class="hero-tab-btn" data-hero-go="1" data-theme="dome" role="tab" aria-selected="false">Rumah Yatim</button>
        <button type="button" class="hero-tab-btn" data-hero-go="2" data-theme="amethyst" role="tab" aria-selected="false">Ukhuwah BSD</button>
      </div>

      <span class="hero-counter tabular-nums" id="heroCounter" aria-live="polite">1 / 3</span>

      <button type="button" class="hero-ctrl-icon" id="heroNext" aria-label="Slide berikutnya">
        <?= lucide_icon('chevron-right', '', 16) ?>
      </button>

      <button type="button" class="hero-pause-btn" id="heroPauseBtn" aria-pressed="false">
        <span id="heroPauseLabel">Jeda</span>
      </button>
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 2A: ORGANIZATIONAL VALUES STRIP
     ====================================================================== -->
<section class="ykkmb-values-band" aria-label="Nilai-nilai Utama Yayasan KKMB">
  <div class="wrap">
    <div class="values-grid">
      <div class="value-item">
        <span class="value-icon"><?= lucide_icon('users', '', 19) ?></span>
        <div>
          <h2 class="value-title">Iman &amp; Taqwa</h2>
          <p class="value-desc">Meningkatkan kualitas ibadah, keilmuan Islam, dan akhlak warga Muslim BSD.</p>
        </div>
      </div>
      <div class="value-item">
        <span class="value-icon is-blue"><?= lucide_icon('heart-handshake', '', 19) ?></span>
        <div>
          <h2 class="value-title">Silaturrahim</h2>
          <p class="value-desc">Mempererat kerukunan dan ukhuwah Islamiyah antar keluarga muslim di BSD City.</p>
        </div>
      </div>
      <div class="value-item">
        <span class="value-icon is-purple"><?= lucide_icon('shield-check', '', 19) ?></span>
        <div>
          <h2 class="value-title">Kepedulian Sosial</h2>
          <p class="value-desc">Mengelola Rumah Yatim, santunan kemanusiaan, dan layanan pemakaman muslim.</p>
        </div>
      </div>
      <div class="value-item">
        <span class="value-icon"><?= lucide_icon('leaf', '', 19) ?></span>
        <div>
          <h2 class="value-title">Ekonomi Ummat</h2>
          <p class="value-desc">Menggerakkan pemberdayaan ekonomi ummat dan kemandirian amal usaha yayasan.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 2B: CUMULATIVE IMPACT METRICS BAND
     ====================================================================== -->
<section class="ykkmb-impact-band" aria-label="Jejak Pengabdian Yayasan KKMB">
  <div class="wrap impact-layout">
    <div class="impact-lead">
      <div class="impact-kicker">Al-Madinah Islamic Center KKMB</div>
      <h2 class="impact-title">Berkhidmat untuk Warga Muslim BSD</h2>
      <p class="impact-sub">Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City · 2026 / 1447–1448 H</p>
    </div>

    <div class="impact-metrics">
      <?php foreach ($impactItems as $mItem): ?>
        <div class="impact-metric-item">
          <div class="impact-num tabular-nums"><?= esc((string) ($mItem['number'] ?? '0') . (string) ($mItem['suffix'] ?? '')) ?></div>
          <div class="impact-lbl"><?= esc($cleanText($mItem['label'] ?? '')) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 3: SIAPA KAMI & VISI MISI RESMI (50/50 Split — Real Building Photo)
     ====================================================================== -->
<section class="sec sec-white" id="siapa-kami">
  <div class="wrap about-split">
    <div class="about-photo-frame">
      <img src="<?= esc($aboutPhoto) ?>" alt="Gedung Al-Madinah Islamic Center — Kerukunan Keluarga Muslim BSD, Sektor III.2 BSD City" loading="lazy" decoding="async">
      <div class="about-arabic-tag">
        <span class="about-arabic-script">الأخوة الإسلامية</span>
        <span>Sektor III.2 BSD City</span>
      </div>
    </div>

    <div>
      <div class="sec-kicker">Visi, Misi &amp; Tujuan Yayasan KKMB</div>
      <h2 class="sec-title">Sosial, Keagamaan, Kemanusiaan &amp; Pendidikan.</h2>
      <p class="about-body"><?= str_replace('(الأخوة الإسلامية)', '<span style="white-space:nowrap;">(الأخوة الإسلامية)</span>', esc($aboutCopy)) ?></p>

      <div class="about-vision-block">
        <div class="about-vision-kicker">Tiga Amanah Utama Yayasan KKMB</div>
        <ol class="misi-list" style="margin-bottom: 1.35rem; font-weight: 600; color: var(--ykkmb-ink-950);">
          <li>Meningkatkan Iman dan Taqwa warga Muslim BSD</li>
          <li>Meningkatkan tali silaturrahim antar warga Muslim BSD</li>
          <li>Meningkatkan kepedulian sosial dalam rangka pemberdayaan ekonomi ummat</li>
        </ol>

        <div class="about-cta-row">
          <a class="btn btn-outline-green" href="<?= esc(base_url('teachers')) ?>">
            <span>Dewan Pembina &amp; Pengurus</span>
            <?= lucide_icon('arrow-right', '', 15) ?>
          </a>
          <a class="btn btn-outline-blue" href="<?= esc(base_url('spmb')) ?>">
            <span>PPDB Al-Madinah</span>
            <?= lucide_icon('arrow-up-right', '', 15) ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 4: EMPAT BIDANG RESMI YAYASAN KKMB (4-Column Card Grid)
     ====================================================================== -->
<section class="sec sec-alt" id="pilar-program">
  <div class="wrap">
    <div class="sec-kicker">Empat Bidang Resmi Yayasan KKMB</div>
    <h2 class="sec-title">Keagamaan, Pendidikan, Sosial &amp; Usaha Pemakaman</h2>

    <div class="pillars-grid">
      <?php foreach ($pillarCards as $card): ?>
        <article class="pillar-card" data-accent="<?= esc($card['accent']) ?>">
          <div class="pillar-card-media">
            <img src="<?= esc($card['image']) ?>" alt="<?= esc($card['title']) ?>" loading="lazy" decoding="async">
          </div>
          <div class="pillar-card-body">
            <div class="pillar-card-kicker"><?= esc($card['kicker']) ?></div>
            <h3 class="pillar-card-title"><?= esc($card['title']) ?></h3>
            <p class="pillar-card-desc"><?= esc($card['desc']) ?></p>
            <a class="pillar-card-btn" href="<?= esc($card['url']) ?>">
              <span>Jelajahi Bidang</span>
              <?= lucide_icon('arrow-right', '', 15) ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 5: SAMBUTAN & KEPEMIMPINAN YAYASAN (Georgia Serif Editorial Contrast)
     ====================================================================== -->
<section class="sec sec-white" id="kisah-pilihan">
  <div class="wrap">
    <div class="sec-kicker is-purple">Kepemimpinan &amp; Sambutan</div>

    <div class="story-split">
      <div class="story-photo">
        <img src="<?= esc(theme_asset('img/about-ukhuwah.jpg')) ?>" alt="Kebersamaan Dewan Pembina, Dewan Pengawas, dan Dewan Pengurus Yayasan KKMB BSD" loading="lazy" decoding="async">
      </div>

      <article class="story-card">
        <span class="story-tag">Ketua Umum Dewan Pengurus Yayasan KKMB</span>
        <h2 class="story-headline">“<?= esc($leaderQuote) ?>”</h2>
        <p class="story-excerpt"><?= esc($leaderMsg) ?></p>

        <div class="story-author-line">
          <?php if ($leaderPhoto !== ''): ?>
            <img class="story-author-avatar" src="<?= esc($leaderPhoto) ?>" alt="<?= esc($leaderName) ?>" width="46" height="46" loading="lazy">
          <?php else: ?>
            <span class="story-author-badge"><?= esc($leaderInit) ?></span>
          <?php endif; ?>
          <div>
            <div class="story-author-name"><?= esc($leaderName) ?></div>
            <div class="story-author-role"><?= esc($leaderRole) ?></div>
          </div>
        </div>

        <div class="sec-actions">
          <a class="btn btn-primary" href="<?= esc(base_url('teachers')) ?>">
            <span>Lihat Struktur 28 Pengurus</span>
            <?= lucide_icon('arrow-right', '', 15) ?>
          </a>
          <a class="btn btn-secondary" href="<?= esc(base_url('profile')) ?>">Profil Lengkap</a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 6: ORGAN KEPENGURUSAN, UNIT & AKUNTABILITAS (65/35 + Navy Bar)
     ====================================================================== -->
<section class="sec sec-alt" id="ekosistem-akuntabilitas">
  <div class="wrap">
    <div class="sec-kicker is-blue">Tata Kelola, Pimpinan &amp; Unit Layanan</div>
    <h2 class="sec-title">Dikelola Kolektif oleh Dewan Pembina, Pengawas &amp; Pengurus</h2>

    <div class="partner-row">
      <div class="units-carousel-card">
        <div class="units-label">Pimpinan Organ Yayasan KKMB &amp; Unit Al-Madinah Islamic Center</div>
        <div class="units-grid">
          <a class="unit-chip" href="<?= esc(base_url('teachers#dewan-pembina')) ?>">
            <span class="unit-chip-ico is-purple"><?= lucide_icon('shield-check', '', 16) ?></span>
            <span>
              <span class="unit-chip-name">Ir. H. Eko Ariwandono</span>
              <span class="unit-chip-sub">Ketua Dewan Pembina (8)</span>
            </span>
          </a>
          <a class="unit-chip" href="<?= esc(base_url('teachers#dewan-pengawas')) ?>">
            <span class="unit-chip-ico is-blue"><?= lucide_icon('eye', '', 16) ?></span>
            <span>
              <span class="unit-chip-name">H. Djodjo Subagdja, SE</span>
              <span class="unit-chip-sub">Ketua Dewan Pengawas (7)</span>
            </span>
          </a>
          <a class="unit-chip" href="<?= esc(base_url('teachers#dewan-pengurus')) ?>">
            <span class="unit-chip-ico"><?= lucide_icon('users', '', 16) ?></span>
            <span>
              <span class="unit-chip-name">H. Herman A.E</span>
              <span class="unit-chip-sub">Ketua Umum Pengurus (13)</span>
            </span>
          </a>
          <a class="unit-chip" href="<?= esc(base_url('program/bidang-pendidikan')) ?>">
            <span class="unit-chip-ico"><?= lucide_icon('graduation-cap', '', 16) ?></span>
            <span>
              <span class="unit-chip-name">Al-Madinah IC KKMB</span>
              <span class="unit-chip-sub">TK · SD · SMP · SMA</span>
            </span>
          </a>
          <a class="unit-chip" href="<?= esc(base_url('program/bidang-sosial-kemanusiaan-dan-rumah-yatim')) ?>">
            <span class="unit-chip-ico is-blue"><?= lucide_icon('heart-handshake', '', 16) ?></span>
            <span>
              <span class="unit-chip-name">Rumah Yatim KKMB</span>
              <span class="unit-chip-sub">Sosial &amp; Kemanusiaan</span>
            </span>
          </a>
          <a class="unit-chip" href="<?= esc(base_url('program/bidang-usaha-dan-pemakaman')) ?>">
            <span class="unit-chip-ico is-purple"><?= lucide_icon('briefcase', '', 16) ?></span>
            <span>
              <span class="unit-chip-name">Usaha &amp; Pemakaman</span>
              <span class="unit-chip-sub">Layanan Warga Muslim BSD</span>
            </span>
          </a>
        </div>
      </div>

      <div class="credentials-pair">
        <div class="credential-card">
          <span class="credential-eyebrow">Kalender Resmi</span>
          <span class="credential-emblem tabular-nums">2026</span>
          <span class="credential-caption">1447–1448 H · almadinahkkmb.sch.id</span>
        </div>
        <div class="credential-card">
          <span class="credential-eyebrow" style="color: var(--ykkmb-purple-700);">Semboyan Resmi</span>
          <span class="credential-emblem is-purple">الأخوة الإسلامية</span>
          <span class="credential-caption">Al-Ukhuwah Al-Islamiyah</span>
        </div>
      </div>
    </div>

    <div class="accountability-bar" aria-label="Empat Bidang Resmi Yayasan KKMB">
      <span>I. Bidang Keagamaan</span>
      <span class="accountability-sep" aria-hidden="true">●</span>
      <span>II. Bidang Pendidikan</span>
      <span class="accountability-sep" aria-hidden="true">●</span>
      <span>III. Sosial Kemanusiaan &amp; Rumah Yatim</span>
      <span class="accountability-sep" aria-hidden="true">●</span>
      <span>IV. Usaha &amp; Pemakaman</span>
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 7: KABAR TERBARU DARI LAPANGAN (4-Column News Grid)
     ====================================================================== -->
<section class="sec sec-white" id="kabar-terbaru">
  <div class="wrap">
    <div class="sec-kicker">Kabar Terbaru dari Lapangan</div>
    <h2 class="sec-title">Keagamaan, Pendidikan, Rumah Yatim &amp; Layanan Umat</h2>

    <?php if (! empty($newsCards)): ?>
      <div class="news-grid-4">
        <?php foreach ($newsCards as $article): ?>
          <?= view(theme_view('layouts/news_card'), ['article' => $article]) ?>
        <?php endforeach; ?>
      </div>

      <div class="news-footer-row">
        <a class="text-link is-lg" href="<?= esc(base_url('news')) ?>">
          <span>Lihat Semua Cerita</span>
          <?= lucide_icon('arrow-right', '', 18) ?>
        </a>
      </div>
    <?php else: ?>
      <div class="empty-state" style="margin-top: 1.5rem;">
        <?= lucide_icon('newspaper', '', 32) ?>
        <p>Belum ada kabar terbaru yang dipublikasikan.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ======================================================================
     SECTION 8: LAPORAN & PUBLIKASI (50/50 Split on #f5f7f6)
     ====================================================================== -->
<section class="sec sec-alt" id="laporan-publikasi">
  <div class="wrap pub-split">
    <div>
      <div class="sec-kicker">Laporan &amp; Publikasi</div>
      <h2 class="sec-title">Lihat Hasil Pengabdian. Ikuti Transparansi Kami.</h2>
      <p class="pub-copy">
        Publikasi dan pusat unduhan Yayasan KKMB menyediakan informasi resmi profil dan struktur pengurus 2026 (1447–1448 H), brosur PPDB Al-Madinah Islamic Center KKMB, serta panduan layanan Rumah Yatim dan Bidang Usaha &amp; Pemakaman.
      </p>

      <div class="pub-quick-docs">
        <a class="pub-doc-chip" href="<?= esc(theme_asset('img/poster-ykkmb-2026.jpg')) ?>" data-lightbox-src="<?= esc(theme_asset('img/poster-ykkmb-2026.jpg')) ?>" data-lightbox-title="Profil & Struktur Pengurus Yayasan KKMB 2026 (1447–1448 H)">
          <?= lucide_icon('image', '', 14) ?>
          <span>Poster Profil KKMB 2026</span>
        </a>
        <a class="pub-doc-chip" href="<?= esc(base_url('downloads')) ?>">
          <?= lucide_icon('file-text', '', 14) ?>
          <span>Brosur PPDB Al-Madinah</span>
        </a>
        <a class="pub-doc-chip" href="<?= esc(base_url('teachers')) ?>">
          <?= lucide_icon('users', '', 14) ?>
          <span>Daftar 28 Pengurus Resmi</span>
        </a>
      </div>

      <a class="text-link" href="<?= esc(base_url('downloads')) ?>">
        <span>Lihat Semua Laporan &amp; Unduhan</span>
        <?= lucide_icon('arrow-right', '', 15) ?>
      </a>
    </div>

    <div class="pub-photo-frame">
      <img src="<?= esc(theme_asset('img/publikasi-laporan.jpg')) ?>" alt="Publikasi dan laporan pengabdian Yayasan Kerukunan Keluarga Muslim BSD" loading="lazy" decoding="async">
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 9: PRE-FOOTER COLLABORATION CTA BANNER
     ====================================================================== -->
<section class="cta-banner" aria-label="Ajakan Kemitraan dan Layanan Yayasan KKMB">
  <div class="wrap cta-banner-grid">
    <div>
      <div class="cta-banner-kicker">Sekretariat Al-Madinah Islamic Center KKMB</div>
      <h2 class="cta-banner-title">Kolaborasi &amp; Kepedulian Anda Membuka Keberkahan Bersama.</h2>
      <p class="cta-banner-desc">
        Hubungi kami di Jl. Puspita Raya L1 No. 1A, Sektor III.2 BSD City · Telp. (021) 2223 2616, (021) 5382 993, atau 0877 7164 5274 untuk PPDB Al-Madinah, dukungan Rumah Yatim, maupun layanan warga Muslim BSD.
      </p>
    </div>

    <div class="cta-banner-action">
      <a class="btn btn-bright-green" href="<?= esc(base_url('contact')) ?>">
        <span>Hubungi Yayasan KKMB</span>
      </a>
    </div>
  </div>
</section>

<?= view(theme_view('layouts/footer')) ?>
