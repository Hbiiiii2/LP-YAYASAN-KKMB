<?= view(theme_view('layouts/header')) ?>

<?php
helper('theme');
$settings   = $settings ?? [];
$siteName   = trim((string) ($site_name ?? ($settings['site_name'] ?? 'Yayasan Kerukunan Keluarga Muslim BSD'))) ?: 'Yayasan Kerukunan Keluarga Muslim BSD';
$list       = $programs ?? [];
$activeReq  = strtolower(trim((string) ($active_program_slug ?? '')));
$activeIdx  = 0;

if ($activeReq !== '' && ! empty($list)) {
    foreach ($list as $i => $p) {
        $pSlug = strtolower(trim((string) ($p['slug'] ?? '')));
        $pId   = (string) ($p['id'] ?? '');
        if ($activeReq === $pSlug || $activeReq === $pId) {
            $activeIdx = $i;
            break;
        }
    }
}
?>

<?= view(theme_view('layouts/page_hero'), [
    'kicker'  => 'Pilar Pengabdian & Unit',
    'heading' => 'Program Strategis YKKMB BSD',
    'lead'    => 'Jelajahi empat pilar utama pengabdian ' . $siteName . ' di bidang pendidikan Islam Al-Madinah, pengasuhan yatim-dhuafa, dakwah masjid, dan pemberdayaan umat.',
    'crumbs'  => [['label' => 'Program']],
]) ?>

<?php if (! empty($list)): ?>
<section class="sec sec-white" id="fokus-program">
  <div class="wrap">
    <div class="sec-kicker">Penjelajah Pilar Program</div>
    <h2 class="sec-title" style="margin-bottom: 1.5rem;">Fokus Program &amp; Layanan Umat</h2>

    <div class="prog-explorer">
      <div class="prog-explorer-rail" role="tablist" aria-label="Pilih Pilar Program">
        <?php foreach ($list as $idx => $prog): ?>
          <?php
          $isSelected = $idx === $activeIdx;
          $progSlug   = trim((string) ($prog['slug'] ?? ($prog['id'] ?? '')));
          $panelId    = 'prog-panel-' . (int) ($prog['id'] ?? $idx);
          $rawIcon    = trim((string) ($prog['icon'] ?? 'graduation-cap')) ?: 'graduation-cap';
          $thumbUrl   = function_exists('program_image_url') ? program_image_url($prog) : '';
          ?>
          <button type="button"
                  class="prog-tab<?= $isSelected ? ' active' : '' ?>"
                  role="tab"
                  aria-selected="<?= $isSelected ? 'true' : 'false' ?>"
                  aria-controls="<?= esc($panelId) ?>"
                  data-prog-tab="<?= esc($panelId) ?>"
                  data-prog-slug="<?= esc($progSlug) ?>">
            <?php if ($thumbUrl !== ''): ?>
              <span class="prog-tab-thumb"><img src="<?= esc($thumbUrl) ?>" alt="" loading="lazy"></span>
            <?php else: ?>
              <span class="prog-tab-icon"><?= lucide_icon($rawIcon, '', 17) ?></span>
            <?php endif; ?>
            <span class="prog-tab-body">
              <span class="prog-tab-code tabular-nums">PILAR-<?= esc(str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)) ?></span>
              <span class="prog-tab-title"><?= esc($prog['title'] ?? '') ?></span>
            </span>
            <?= lucide_icon('chevron-right', '', 15) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="prog-explorer-stage" id="progExplorerStage">
        <?php foreach ($list as $idx => $prog): ?>
          <?php
          $isSelected  = $idx === $activeIdx;
          $panelId     = 'prog-panel-' . (int) ($prog['id'] ?? $idx);
          $rawIcon     = trim((string) ($prog['icon'] ?? 'graduation-cap')) ?: 'graduation-cap';
          $payload     = function_exists('program_detail_payload') ? program_detail_payload($prog) : [];
          $imgUrl      = (string) ($payload['image_url'] ?? '');
          $learning    = $payload['learning_points'] ?? [];
          $careers     = $payload['career_prospects'] ?? [];
          $contentHtml = (string) ($payload['content_html'] ?? '');
          $detailHref  = function_exists('program_link') ? program_link($prog, 'program') : base_url('program');
          ?>
          <article class="prog-focus-panel<?= $isSelected ? ' active' : '' ?>"
                   id="<?= esc($panelId) ?>"
                   role="tabpanel"
                   <?= $isSelected ? '' : 'hidden' ?>>
            <div class="prog-focus-head">
              <div class="prog-focus-id">
                <span class="prog-icon-inline"><?= lucide_icon($rawIcon, '', 22) ?></span>
                <div>
                  <div class="prog-code tabular-nums">PILAR-<?= esc(str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)) ?></div>
                  <h3 class="prog-focus-title"><?= esc($prog['title'] ?? '') ?></h3>
                </div>
              </div>
              <a class="btn btn-outline-primary btn-sm" href="<?= esc($detailHref) ?>">
                <span>Halaman Khusus</span>
                <?= lucide_icon('arrow-up-right', '', 15) ?>
              </a>
            </div>

            <?php if (! empty($prog['description'])): ?>
              <p class="prog-focus-lead"><?= esc($prog['description']) ?></p>
            <?php endif; ?>

            <?php if ($imgUrl !== ''): ?>
              <figure class="prog-focus-photo">
                <img src="<?= esc($imgUrl) ?>" alt="Visual <?= esc($prog['title'] ?? '') ?>" loading="lazy">
              </figure>
            <?php endif; ?>

            <?php if (! empty($learning)): ?>
              <div class="prog-focus-block">
                <div class="prog-block-label">
                  <?= lucide_icon('book-open', '', 15) ?>
                  <span>Fokus Kegiatan &amp; Layanan</span>
                </div>
                <div class="prog-module-list">
                  <?php foreach ($learning as $mIdx => $point): ?>
                    <div class="prog-module-item">
                      <span class="prog-module-num tabular-nums"><?= esc(str_pad((string) ($mIdx + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                      <span><?= esc($point) ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($contentHtml !== ''): ?>
              <div class="prog-focus-block">
                <div class="prog-block-label">
                  <?= lucide_icon('layers', '', 15) ?>
                  <span>Penjelasan Program</span>
                </div>
                <div class="prose">
                  <?= $contentHtml ?>
                </div>
              </div>
            <?php endif; ?>

            <?php if (! empty($careers)): ?>
              <div class="prog-focus-block">
                <div class="prog-block-label">
                  <?= lucide_icon('sparkles', '', 15) ?>
                  <span>Penerima Manfaat &amp; Luaran</span>
                </div>
                <div class="prog-career-list">
                  <?php foreach ($careers as $career): ?>
                    <span class="prog-career-item">
                      <?= lucide_icon('check-circle', '', 14) ?>
                      <span><?= esc($career) ?></span>
                    </span>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <div class="prog-focus-foot">
              <a class="btn btn-primary" href="<?= esc($detailHref) ?>">
                <span>Buka Detail Lengkap</span>
                <?= lucide_icon('arrow-right', '', 16) ?>
              </a>
              <a class="btn btn-secondary" href="<?= esc(base_url('contact')) ?>">Hubungi &amp; Kolaborasi</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="sec sec-alt">
  <div class="wrap">
    <?php if (! empty($list)): ?>
      <div class="sec-kicker is-blue">Ringkasan Pilar</div>
      <h2 class="sec-title" style="margin-bottom: 1.5rem;">Seluruh Program <?= esc($siteName) ?></h2>

      <div class="programs-matrix">
        <?php foreach ($list as $idx => $prog): ?>
          <?= view(theme_view('layouts/program_card'), ['item' => $prog, 'index' => $idx]) ?>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <?= lucide_icon('book-open', '', 32) ?>
        <p>Belum ada data program yang ditampilkan.</p>
      </div>
    <?php endif; ?>

    <div class="spmb-cta-box">
      <div>
        <h3>Ingin Mendaftar di Perguruan Islam Al-Madinah atau Bermitra?</h3>
        <p>Layanan pendaftaran peserta didik baru tersedia daring, serta terbuka kolaborasi untuk program sosial dan dakwah YKKMB.</p>
      </div>
      <div class="sec-actions">
        <a class="btn btn-primary" href="<?= esc(base_url('spmb')) ?>">Daftar PPDB / SPMB Online</a>
        <a class="btn btn-secondary" href="<?= esc(base_url('contact')) ?>">Hubungi Sekretariat</a>
      </div>
    </div>
  </div>
</section>

<?= view(theme_view('layouts/footer')) ?>
