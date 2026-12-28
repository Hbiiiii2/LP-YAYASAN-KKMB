<?= view(theme_view('layouts/header')) ?>

<?php
$settings = $settings ?? [];
$siteName = trim((string) ($site_name ?? ($settings['site_name'] ?? 'Yayasan Kerukunan Keluarga Muslim BSD'))) ?: 'Yayasan Kerukunan Keluarga Muslim BSD';
$list     = $teachers ?? [];

$initials = static function (string $name): string {
    $clean = preg_replace('/^(DR\.|Drs\.|Drh\.|Dr\.|Ir\.|H\.|Hj\.|KH\.|Ust\.)\s*/i', '', trim($name)) ?: $name;
    $clean = preg_replace('/^(H\.|Hj\.|M\.)\s*/i', '', trim($clean)) ?: $clean;
    $parts = preg_split('/\s+/', trim($clean)) ?: [];
    $letters = '';
    foreach (array_slice($parts, 0, 2) as $p) {
        $letters .= mb_strtoupper(mb_substr($p, 0, 1));
    }
    return $letters !== '' ? $letters : 'KK';
};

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

// Group official 2026 governance records into the 3 boards: Dewan Pembina, Dewan Pengawas, Dewan Pengurus
$boards = [
    'dewan-pembina'  => ['title' => 'Dewan Pembina Yayasan KKMB', 'kicker' => 'Organ Pembina · 8 Tokoh', 'accent' => 'purple', 'items' => []],
    'dewan-pengawas' => ['title' => 'Dewan Pengawas', 'kicker' => 'Organ Pengawas · 7 Tokoh', 'accent' => 'blue', 'items' => []],
    'dewan-pengurus' => ['title' => 'Dewan Pengurus', 'kicker' => 'Organ Pelaksana & Empat Bidang · 13 Tokoh', 'accent' => 'green', 'items' => []],
];
$otherItems = [];

foreach ($list as $person) {
    $org = mb_strtolower(trim((string) ($person['experience'] ?? '')));
    if (str_contains($org, 'pembina')) {
        $boards['dewan-pembina']['items'][] = $person;
    } elseif (str_contains($org, 'pengawas')) {
        $boards['dewan-pengawas']['items'][] = $person;
    } elseif (str_contains($org, 'pengurus')) {
        $boards['dewan-pengurus']['items'][] = $person;
    } else {
        $otherItems[] = $person;
    }
}
?>

<?= view(theme_view('layouts/page_hero'), [
    'kicker'  => 'Tata Kelola Resmi · 2026 / 1447–1448 H',
    'heading' => 'Struktur Kepengurusan Yayasan KKMB',
    'lead'    => 'Susunan resmi Dewan Pembina, Dewan Pengawas, dan Dewan Pengurus ' . $siteName . ' — Al-Madinah Islamic Center KKMB.',
    'crumbs'  => [['label' => 'Dewan Pembina & Pengurus']],
]) ?>

<section class="sec sec-white" style="padding-bottom: 1.5rem;">
  <div class="wrap">
    <div class="filter-tabs" role="navigation" aria-label="Lompat ke organ yayasan">
      <a class="filter-btn active" href="#dewan-pembina">Dewan Pembina (<?= count($boards['dewan-pembina']['items']) ?>)</a>
      <a class="filter-btn" href="#dewan-pengawas">Dewan Pengawas (<?= count($boards['dewan-pengawas']['items']) ?>)</a>
      <a class="filter-btn" href="#dewan-pengurus">Dewan Pengurus (<?= count($boards['dewan-pengurus']['items']) ?>)</a>
      <button type="button" class="filter-btn" data-lightbox-src="<?= esc(theme_asset('img/poster-ykkmb-2026.jpg')) ?>" data-lightbox-title="Bagan Profil & Susunan Pengurus Resmi Yayasan KKMB 2026 (1447–1448 H)">
        <?= lucide_icon('image', '', 14) ?>
        <span>Lihat Bagan Resmi 2026</span>
      </button>
    </div>
  </div>
</section>

<?php
$boardIdx = 0;
foreach ($boards as $slugId => $board):
    if (empty($board['items'])) {
        continue;
    }
    $secBg = ($boardIdx % 2 === 0) ? 'sec-white' : 'sec-alt';
    $boardIdx++;
    $chair   = $board['items'][0];
    $members = array_slice($board['items'], 1);
    $chairPhoto = $resolveMedia($chair['photo'] ?? '');
?>
<section class="sec <?= esc($secBg) ?>" id="<?= esc($slugId) ?>">
  <div class="wrap">
    <div class="sec-kicker<?= $board['accent'] === 'purple' ? ' is-purple' : ($board['accent'] === 'blue' ? ' is-blue' : '') ?>">
      <?= esc($board['kicker']) ?>
    </div>
    <h2 class="sec-title" style="margin-bottom: 1.5rem;"><?= esc($board['title']) ?></h2>

    <!-- Highlighted Board Chairperson -->
    <article class="gov-chair-card" data-accent="<?= esc($board['accent']) ?>">
      <div class="gov-chair-avatar">
        <?php if ($chairPhoto !== ''): ?>
          <img src="<?= esc($chairPhoto) ?>" alt="<?= esc($chair['name'] ?? '') ?>" loading="lazy">
        <?php else: ?>
          <span><?= esc($initials((string) ($chair['name'] ?? ''))) ?></span>
        <?php endif; ?>
      </div>
      <div>
        <span class="badge <?= $board['accent'] === 'purple' ? 'badge-purple' : ($board['accent'] === 'blue' ? 'badge-blue' : 'badge-green') ?>">
          <?= esc($chair['role'] ?? '') ?>
        </span>
        <h3 class="gov-chair-name"><?= esc($chair['name'] ?? '') ?></h3>
        <p class="gov-chair-sub"><?= esc($board['title']) ?> · Al-Madinah Islamic Center KKMB</p>
      </div>
    </article>

    <!-- Board Members Grid -->
    <?php if (! empty($members)): ?>
      <div class="gov-members-grid">
        <?php foreach ($members as $m): ?>
          <?php $mPhoto = $resolveMedia($m['photo'] ?? ''); ?>
          <article class="gov-member-card">
            <div class="gov-member-avatar" data-accent="<?= esc($board['accent']) ?>">
              <?php if ($mPhoto !== ''): ?>
                <img src="<?= esc($mPhoto) ?>" alt="<?= esc($m['name'] ?? '') ?>" loading="lazy">
              <?php else: ?>
                <span><?= esc($initials((string) ($m['name'] ?? ''))) ?></span>
              <?php endif; ?>
            </div>
            <div style="min-width: 0;">
              <h3 class="gov-member-name"><?= esc($m['name'] ?? '') ?></h3>
              <div class="gov-member-role"><?= esc($m['role'] ?? 'Anggota') ?></div>
              <?php if (! empty($m['education']) && strcasecmp((string) $m['education'], (string) ($m['role'] ?? '')) !== 0 && strtolower((string) $m['education']) !== 'anggota'): ?>
                <div class="gov-member-tag"><?= esc($m['education']) ?></div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endforeach; ?>

<?php if (! empty($otherItems)): ?>
<section class="sec sec-white">
  <div class="wrap">
    <div class="sec-kicker">Pendidik &amp; Tim</div>
    <h2 class="sec-title" style="margin-bottom: 1.5rem;">Tenaga Pendidik &amp; Staf</h2>
    <div class="gov-members-grid">
      <?php foreach ($otherItems as $m): ?>
        <article class="gov-member-card">
          <div class="gov-member-avatar" data-accent="green">
            <span><?= esc($initials((string) ($m['name'] ?? ''))) ?></span>
          </div>
          <div>
            <h3 class="gov-member-name"><?= esc($m['name'] ?? '') ?></h3>
            <div class="gov-member-role"><?= esc($m['role'] ?? '') ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?= view(theme_view('layouts/footer')) ?>
