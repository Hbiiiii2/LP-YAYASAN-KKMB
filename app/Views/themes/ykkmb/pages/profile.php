<?= view(theme_view('layouts/header')) ?>

<?php
$settings      = $settings ?? [];
$cleanText     = static fn (?string $s): string => strtr(trim((string) $s), ['Â·' => '·', 'â€”' => '—', 'â€“' => '–']);

$siteName      = $cleanText($site_name ?? ($settings['site_name'] ?? 'Yayasan Kerukunan Keluarga Muslim BSD')) ?: 'Yayasan Kerukunan Keluarga Muslim BSD';
$siteDesc      = $cleanText($site_description ?? ($settings['site_description'] ?? 'Mengenal perjalanan Yayasan Kerukunan Keluarga Muslim BSD (YKKMB / KKMB) sejak 1993, visi-misi, dan ekosistem Perguruan Islam Al-Madinah.'));
$aboutData     = is_array($about ?? null) ? $about : (json_decode((string) ($settings['about'] ?? '{}'), true) ?: []);
$principalData = is_array($principal ?? null) ? $principal : (json_decode((string) ($settings['principal'] ?? '{}'), true) ?: []);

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

$logoUrl    = theme_asset('img/logo-ykkmb.png');
$highlights = is_array($aboutData['highlights'] ?? null) ? $aboutData['highlights'] : [];
$misiRaw    = $cleanText($aboutData['misi'] ?? '');
$misiItems  = $misiRaw !== '' ? array_values(array_filter(array_map('trim', preg_split('/[;\n]+/', $misiRaw) ?: []))) : [];
?>

<?= view(theme_view('layouts/page_hero'), [
    'kicker'  => 'Profil Organisasi',
    'heading' => 'Tentang ' . $siteName,
    'lead'    => $siteDesc,
    'crumbs'  => [['label' => 'Tentang Kami']],
]) ?>

<section class="sec sec-white">
  <div class="wrap profile-grid">
    <div class="profile-crest-card">
      <div class="profile-crest-top">
        <img src="<?= esc($logoUrl) ?>" alt="Lambang Resmi <?= esc($siteName) ?>">
        <div>
          <h2 style="font-size: 1.15rem;"><?= esc($siteName) ?></h2>
          <p style="font-size: 0.85rem; color: var(--ykkmb-purple-700); font-weight: 700; margin: 0.25rem 0 0;">الأخوة الإسلامية · Al-Ukhuwah Al-Islamiyah</p>
        </div>
      </div>
      <div class="ledger-row">
        <span class="ledger-key">Kompleks</span>
        <span>Al-Madinah Islamic Center KKMB</span>
      </div>
      <div class="ledger-row">
        <span class="ledger-key">Ketua Pembina</span>
        <span>Ir. H. Eko Ariwandono</span>
      </div>
      <div class="ledger-row">
        <span class="ledger-key">Ketua Pengawas</span>
        <span>H. Djodjo Subagdja, SE</span>
      </div>
      <div class="ledger-row">
        <span class="ledger-key">Ketua Umum</span>
        <span>H. Herman A.E</span>
      </div>
      <div class="ledger-row">
        <span class="ledger-key">Website Resmi</span>
        <a class="text-link" href="https://almadinahkkmb.sch.id" target="_blank" rel="noopener noreferrer">almadinahkkmb.sch.id <?= lucide_icon('arrow-up-right', '', 14) ?></a>
      </div>
      <div class="ledger-row">
        <span class="ledger-key">Kepengurusan</span>
        <a class="text-link" href="<?= esc(base_url('teachers')) ?>">Lihat 28 Pengurus <?= lucide_icon('arrow-right', '', 14) ?></a>
      </div>
    </div>

    <div class="card">
      <div class="sec-kicker">Sejarah &amp; Identitas</div>
      <h2 class="sec-title" style="margin-bottom: 1rem;"><?= esc($cleanText($aboutData['content_title'] ?? ('Sejarah & Pengabdian ' . $siteName))) ?></h2>
      <?php if (! empty($aboutData['content_1'])): ?>
        <p class="prose"><?= esc($cleanText($aboutData['content_1'])) ?></p>
      <?php endif; ?>
      <?php if (! empty($aboutData['content_2'])): ?>
        <p class="prose" style="margin-top: 1rem;"><?= esc($cleanText($aboutData['content_2'])) ?></p>
      <?php endif; ?>
      <?php if (empty($aboutData['content_1']) && $siteDesc !== ''): ?>
        <p class="prose"><?= esc($siteDesc) ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php if (! empty($aboutData['visi']) || ! empty($misiItems)): ?>
  <section class="sec sec-alt" id="visi-misi">
    <div class="wrap">
      <div class="sec-kicker is-blue">Arah Pengabdian</div>
      <h2 class="sec-title" style="margin-bottom: 1.75rem;">Visi &amp; Misi Yayasan</h2>

      <div class="visi-grid">
        <?php if (! empty($aboutData['visi'])): ?>
          <article class="card">
            <div class="prog-head" style="margin-bottom: 1rem;">
              <span class="prog-icon-inline"><?= lucide_icon('compass', '', 20) ?></span>
              <h3 style="font-size: 1.2rem;">Visi Yayasan</h3>
            </div>
            <p class="principal-quote" style="margin-bottom: 0;"><?= esc($cleanText($aboutData['visi'])) ?></p>
          </article>
        <?php endif; ?>

        <?php if (! empty($misiItems)): ?>
          <article class="card">
            <div class="prog-head" style="margin-bottom: 1rem;">
              <span class="prog-icon-inline" style="background-color: var(--ykkmb-blue-50); color: var(--ykkmb-blue-600);"><?= lucide_icon('target', '', 20) ?></span>
              <h3 style="font-size: 1.2rem;">Misi Pengabdian</h3>
            </div>
            <ol class="misi-list">
              <?php foreach ($misiItems as $misi): ?>
                <li><?= esc($misi) ?></li>
              <?php endforeach; ?>
            </ol>
          </article>
        <?php endif; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if (! empty($principalData)): ?>
  <section class="sec sec-white" id="kepemimpinan">
    <div class="wrap">
      <div class="sec-kicker is-purple">Kepemimpinan Yayasan</div>
      <h2 class="sec-title" style="margin-bottom: 1.5rem;">Sambutan Pimpinan YKKMB</h2>

      <article class="card principal-card">
        <div class="principal-portrait">
          <?php $pPhoto = $resolveMedia($principalData['photo'] ?? ''); ?>
          <?php if ($pPhoto !== '' && ! str_contains($pPhoto, 'smkpgri5')): ?>
            <img src="<?= esc($pPhoto) ?>" alt="<?= esc($principalData['name'] ?? 'Pimpinan Yayasan') ?>" loading="lazy">
          <?php else: ?>
            <span><?= esc(mb_strtoupper(mb_substr(preg_replace('/^(Drs\.|H\.|Hj\.|KH\.)\s*/i', '', (string) ($principalData['name'] ?? 'UH')) ?: 'UH', 0, 2))) ?></span>
          <?php endif; ?>
        </div>
        <div>
          <span class="principal-role"><?= esc($principalData['role_title'] ?? ($principalData['role'] ?? 'Pimpinan Yayasan')) ?></span>
          <h3 class="principal-name"><?= esc($principalData['name'] ?? 'Drs. H. Usamah Hisyam') ?></h3>
          <?php if (! empty($principalData['education'])): ?>
            <div class="principal-edu"><?= esc($principalData['education']) ?></div>
          <?php endif; ?>
          <div class="prose">
            <?php if (! empty($principalData['quote'])): ?>
              <blockquote class="principal-quote"><?= esc($cleanText($principalData['quote'])) ?></blockquote>
            <?php endif; ?>
            <?php if (! empty($principalData['welcome_message'])): ?>
              <p><?= nl2br(esc($cleanText($principalData['welcome_message']))) ?></p>
            <?php elseif (! empty($principalData['sambutan'])): ?>
              <p><?= nl2br(esc($cleanText($principalData['sambutan']))) ?></p>
            <?php endif; ?>
          </div>
        </div>
      </article>
    </div>
  </section>
<?php endif; ?>

<?php if (! empty($highlights)): ?>
  <section class="sec sec-alt">
    <div class="wrap">
      <div class="sec-kicker">Keunggulan &amp; Komitmen</div>
      <h2 class="sec-title" style="margin-bottom: 1.5rem;">Pilar Amanah Yayasan</h2>
      <div class="highlight-list">
        <?php foreach ($highlights as $idx => $hl): ?>
          <div class="highlight-row">
            <span class="highlight-num tabular-nums"><?= esc(str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)) ?></span>
            <div>
              <h3 style="font-size: 1rem; margin-bottom: 0.25rem;"><?= esc(is_string($hl) ? $cleanText($hl) : $cleanText($hl['title'] ?? '')) ?></h3>
              <?php if (is_array($hl) && ! empty($hl['desc'])): ?>
                <p style="font-size: 0.875rem; color: var(--ykkmb-ink-600); margin: 0;"><?= esc($cleanText($hl['desc'])) ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?= view(theme_view('layouts/footer')) ?>
