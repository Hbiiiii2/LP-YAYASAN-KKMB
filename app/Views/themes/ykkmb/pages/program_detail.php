<?= view(theme_view('layouts/header')) ?>

<?php
helper('theme');
$settings = $settings ?? [];
$siteName = trim((string) ($site_name ?? ($settings['site_name'] ?? 'Yayasan Kerukunan Keluarga Muslim BSD'))) ?: 'Yayasan Kerukunan Keluarga Muslim BSD';
$prog     = $program ?? [];
$allProgs = $programs ?? [];

$progId  = (int) ($prog['id'] ?? 0);
$rawIcon = trim((string) ($prog['icon'] ?? 'graduation-cap')) ?: 'graduation-cap';
$title   = trim((string) ($prog['title'] ?? 'Program Yayasan'));
$desc    = trim((string) ($prog['description'] ?? ''));

$codeIdx = 1;
foreach ($allProgs as $idx => $row) {
    if ((int) ($row['id'] ?? 0) === $progId) {
        $codeIdx = $idx + 1;
        break;
    }
}
$codeBadge   = 'PILAR-' . str_pad((string) $codeIdx, 2, '0', STR_PAD_LEFT);
$payload     = function_exists('program_detail_payload') ? program_detail_payload($prog) : [];
$imgUrl      = (string) ($payload['image_url'] ?? '');
$learning    = $payload['learning_points'] ?? [];
$careers     = $payload['career_prospects'] ?? [];
$contentHtml = (string) ($payload['content_html'] ?? '');
?>

<?= view(theme_view('layouts/page_hero'), [
    'kicker'  => 'Program Yayasan · ' . $codeBadge,
    'heading' => $title,
    'lead'    => $desc !== '' ? $desc : ('Rincian program pengabdian ' . $title . ' di ' . $siteName . '.'),
    'crumbs'  => [
        ['label' => 'Program', 'url' => base_url('program')],
        ['label' => $title],
    ],
]) ?>

<section class="sec sec-white">
  <div class="wrap">
    <div class="prog-detail-grid">
      <div>
        <?php if ($imgUrl !== ''): ?>
          <figure class="prog-detail-photo">
            <img src="<?= esc($imgUrl) ?>" alt="Foto kegiatan <?= esc($title) ?>">
          </figure>
        <?php endif; ?>

        <?php if (! empty($learning)): ?>
          <section class="prog-detail-section">
            <div class="sec-kicker">Cakupan Program</div>
            <h2 class="sec-title" style="font-size: 1.65rem; margin-bottom: 1rem;">Fokus Kegiatan &amp; Layanan Utama</h2>
            <div class="prog-module-list">
              <?php foreach ($learning as $mIdx => $point): ?>
                <div class="prog-module-item">
                  <span class="prog-module-num tabular-nums"><?= esc(str_pad((string) ($mIdx + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                  <span><?= esc($point) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endif; ?>

        <?php if ($contentHtml !== ''): ?>
          <section class="prog-detail-section">
            <div class="sec-kicker is-blue">Penjelasan Lengkap</div>
            <h2 class="sec-title" style="font-size: 1.65rem; margin-bottom: 1rem;">Gambaran Pelaksanaan Program</h2>
            <div class="card prose">
              <?= $contentHtml ?>
            </div>
          </section>
        <?php endif; ?>

        <?php if (! empty($careers)): ?>
          <section class="prog-detail-section">
            <div class="sec-kicker is-purple">Dampak &amp; Luaran</div>
            <h2 class="sec-title" style="font-size: 1.65rem; margin-bottom: 1rem;">Penerima Manfaat &amp; Capaian</h2>
            <div class="prog-career-grid">
              <?php foreach ($careers as $career): ?>
                <div class="prog-career-card">
                  <?= lucide_icon('check-circle', '', 16) ?>
                  <span><?= esc($career) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endif; ?>
      </div>

      <aside class="sidebar-stack">
        <div class="card">
          <div class="prog-matrix-top">
            <span class="prog-icon-inline"><?= lucide_icon($rawIcon, '', 22) ?></span>
            <span class="prog-code tabular-nums"><?= esc($codeBadge) ?></span>
          </div>

          <h2 style="font-size: 1.25rem; margin-bottom: 0.5rem;"><?= esc($title) ?></h2>
          <?php if ($desc !== ''): ?>
            <p style="font-size: 0.9rem; color: var(--ykkmb-ink-600);"><?= esc($desc) ?></p>
          <?php endif; ?>

          <dl class="prog-summary-meta">
            <div>
              <dt>Poin Layanan</dt>
              <dd class="tabular-nums"><?= count($learning) ?> Fokus</dd>
            </div>
            <div>
              <dt>Dampak &amp; Luaran</dt>
              <dd class="tabular-nums"><?= count($careers) ?> Sasaran</dd>
            </div>
          </dl>

          <div class="prog-summary-actions">
            <a class="btn btn-primary" href="<?= esc(base_url('spmb')) ?>">
              <span>PPDB Al-Madinah Online</span>
              <?= lucide_icon('arrow-right', '', 15) ?>
            </a>
            <a class="btn btn-secondary" href="<?= esc(base_url('contact')) ?>">
              <?= lucide_icon('message-circle', '', 15) ?>
              <span>Kolaborasi &amp; Informasi</span>
            </a>
            <a class="text-link" href="<?= esc(base_url('program')) ?>" style="justify-content: center; padding-top: 0.35rem;">
              <?= lucide_icon('arrow-left', '', 14) ?>
              <span>Lihat Semua Program</span>
            </a>
          </div>
        </div>

        <?php if (count($allProgs) > 1): ?>
          <div class="card">
            <div class="prog-block-label">
              <?= lucide_icon('compass', '', 15) ?>
              <span>Pilar Program Lainnya</span>
            </div>
            <div class="prog-switcher-list">
              <?php foreach ($allProgs as $other): ?>
                <?php
                $isCurrent = ((int) ($other['id'] ?? 0) === $progId);
                $otherIcon = trim((string) ($other['icon'] ?? 'graduation-cap')) ?: 'graduation-cap';
                $otherHref = function_exists('program_link') ? program_link($other, 'program') : base_url('program');
                ?>
                <a class="prog-switcher-link<?= $isCurrent ? ' active' : '' ?>" href="<?= esc($otherHref) ?>">
                  <span class="prog-tab-icon"><?= lucide_icon($otherIcon, '', 15) ?></span>
                  <span class="prog-switcher-name"><?= esc($other['title'] ?? '') ?></span>
                  <?= lucide_icon('chevron-right', '', 14) ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>

<?= view(theme_view('layouts/footer')) ?>
