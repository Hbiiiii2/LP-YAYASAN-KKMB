<?php
$item        = $item ?? [];
$level       = trim((string) ($item['level'] ?? 'Yayasan'));
$medal       = strtolower(trim((string) ($item['medal'] ?? 'gold')));
$year        = trim((string) ($item['year'] ?? ''));
$title       = trim((string) ($item['achievement'] ?? ($item['title'] ?? 'Capaian & Prestasi')));
$studentName = trim((string) ($item['student_name'] ?? ''));
$className   = trim((string) ($item['class_name'] ?? ''));

$medalLabelMap = [
    'gold'   => 'Medali Emas',
    'silver' => 'Medali Perak',
    'bronze' => 'Medali Perunggu',
];
$medalLabel = $medalLabelMap[$medal] ?? 'Penghargaan';
$levelKey   = mb_strtolower($level);
?>
<article class="ach-row" data-filter-value="<?= esc($levelKey) ?>">
  <div class="ach-year tabular-nums"><?= esc($year !== '' ? $year : '—') ?></div>
  <div>
    <span class="badge badge-amber">
      <?= lucide_icon('trophy', '', 13) ?>
      <span><?= esc($medalLabel) ?></span>
    </span>
  </div>
  <div>
    <h3 class="ach-title"><?= esc($title) ?></h3>
  </div>
  <div class="ach-meta">
    <?php if ($studentName !== ''): ?>
      <span><?= esc($studentName) ?><?= $className !== '' ? ' · ' . esc($className) : '' ?></span>
    <?php else: ?>
      <span><?= esc($className !== '' ? $className : 'Unit Al-Madinah') ?></span>
    <?php endif; ?>
  </div>
  <div>
    <span class="badge badge-green"><?= esc($level !== '' ? $level : 'BSD') ?></span>
  </div>
</article>
