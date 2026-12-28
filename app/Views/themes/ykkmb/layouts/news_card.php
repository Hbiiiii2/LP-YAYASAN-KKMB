<?php
$article   = $article ?? [];
$slug      = (string) ($article['slug'] ?? '');
$url       = base_url('news/' . $slug);
$category  = trim((string) ($article['category'] ?? 'Berita'));
$catFirst  = trim(explode(',', $category)[0] ?? 'Berita');
$rawDate   = (string) ($article['published_at'] ?? ($article['created_at'] ?? ''));

$monthsId = [
    1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL', 5 => 'MEI', 6 => 'JUNI',
    7 => 'JULI', 8 => 'AGUSTUS', 9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER',
];
$dateLabel = '';
if ($rawDate !== '') {
    $ts = strtotime($rawDate);
    if ($ts) {
        $dateLabel = ($monthsId[(int) date('n', $ts)] ?? strtoupper(date('F', $ts))) . ' ' . date('d, Y', $ts);
    }
}

$excerpt = trim((string) ($article['excerpt'] ?? ''));
if ($excerpt === '' && ! empty($article['content'])) {
    $plain = trim(strip_tags((string) $article['content']));
    $excerpt = mb_strlen($plain) > 125 ? mb_substr($plain, 0, 122) . ' [...]' : $plain;
}

$rawImg = trim((string) ($article['image'] ?? ''));
$imgSrc = '';
if ($rawImg !== '') {
    if (preg_match('#^https?://localhost(?::\d+)?/(.*)$#i', $rawImg, $m)) {
        $imgSrc = base_url(ltrim($m[1], '/'));
    } elseif (preg_match('#^https?://#i', $rawImg) || str_starts_with($rawImg, '/') || str_starts_with($rawImg, 'data:')) {
        $imgSrc = $rawImg;
    } else {
        $imgSrc = base_url(ltrim($rawImg, '/'));
    }
}
?>
<article class="yiim-news-card">
  <a class="yiim-news-thumb" href="<?= esc($url) ?>">
    <?php if ($imgSrc !== ''): ?>
      <img src="<?= esc($imgSrc) ?>" alt="<?= esc($article['title'] ?? 'Berita YKKMB') ?>" loading="lazy" decoding="async">
    <?php else: ?>
      <div class="news-thumb-fallback">
        <?= lucide_icon('newspaper', '', 26) ?>
        <span><?= esc($catFirst !== '' ? $catFirst : 'Kabar YKKMB') ?></span>
      </div>
    <?php endif; ?>
  </a>
  <div class="yiim-news-body">
    <div class="yiim-news-cat"><?= esc($catFirst !== '' ? $catFirst : 'BERITA YKKMB') ?></div>
    <h3 class="yiim-news-title">
      <a href="<?= esc($url) ?>"><?= esc($article['title'] ?? 'Tanpa Judul') ?></a>
    </h3>
    <?php if ($dateLabel !== ''): ?>
      <time class="yiim-news-date tabular-nums" datetime="<?= esc($rawDate) ?>"><?= esc($dateLabel) ?></time>
    <?php endif; ?>
    <?php if ($excerpt !== ''): ?>
      <p class="yiim-news-excerpt"><?= esc($excerpt) ?></p>
    <?php endif; ?>
    <a class="text-link" href="<?= esc($url) ?>">
      <span>Lihat Kegiatan</span>
      <?= lucide_icon('arrow-right', '', 14) ?>
    </a>
  </div>
</article>
