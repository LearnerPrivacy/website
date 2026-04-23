<?php
/**
 * LearnerPrivacy.org - Static PHP site with Markdown articles
 * Film noir theme preserved from lp-dream
 */
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/includes/functions.php';

$base = base_path();

// Route: /about, /ims, etc. -> article; empty -> home
$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
// Strip base from path when in subdirectory (e.g. LearnerPrivacy/about -> about)
if ($base) {
    $baseTrim = ltrim($base, '/');
    if ($baseTrim && strpos($path, $baseTrim) === 0) {
        $path = trim(substr($path, strlen($baseTrim)), '/');
    }
}
$path = preg_replace('/\?.*/', '', $path); // strip query string
$slug = $path ?: null;

$Parsedown = new Parsedown();
$Parsedown->setSafeMode(true);

if ($slug) {
    // Article view
    $article_path = __DIR__ . '/articles/' . $slug . '.md';
    if (!file_exists($article_path)) {
        http_response_code(404);
        $page_title = 'Page Not Found';
        include __DIR__ . '/includes/header.php';
        echo '<div class="sixteen wide column"><div class="dream-404-container"><img class="dream-404-image" src="' . $base . '/img/404.png" alt="404"></div></div>';
        include __DIR__ . '/includes/footer.php';
        exit;
    }

    $article = parse_article($article_path);
    $meta = $article['meta'];
    $page_title = $meta['title'] ?? ucfirst($slug);
    $is_article = true;

    $html = $Parsedown->text($article['body']);
    $html = fix_internal_links($html, $base);

    include __DIR__ . '/includes/header.php';
    ?>
  <div class="sixteen wide mobile sixteen wide tablet twelve wide computer column markdown-body dream-single">
    <section class="ui top attached segment" id="dream-save-post-as-img">
      <header style="margin-top: 0 !important;">
        <h2 class="ui header">
          <?= htmlspecialchars($page_title) ?>
          <div class="sub header">@ <?= htmlspecialchars($meta['author'] ?? 'drchuck') ?></div>
        </h2>
      </header>
      <article style="margin-top: 2rem;"><?= $html ?></article>
    </section>
    <footer class="ui attached segment dream-tags">
      <div class="ui label" style="float: right; background: #1b1c1d !important; cursor: pointer;" onclick="savePostAsImg()">
        <i class="save icon"></i> Save as image
      </div>
    </footer>
  </div>
  <div class="sixteen wide mobile sixteen wide tablet four wide computer column">
    <?php $cover = ($meta['cover'] ?? '/img/default3.jpg'); $cover = (strpos($cover, '/') === 0 ? $base . $cover : $cover); ?>
    <a href="<?= $base ?>/" class="image" title="Back to home">
      <img width="100%;" src="<?= htmlspecialchars($cover) ?>" alt="<?= htmlspecialchars($page_title) ?>" style="border: 1px solid #555; border-radius: .28571429rem;"/>
    </a>
  </div>
<?php
} else {
    // Home view - article cards
    $page_title = 'LearnerPrivacy.org';
    $articles = get_articles();

    include __DIR__ . '/includes/header.php';

    foreach ($articles as $slug => $data):
        $meta = $data['meta'];
        $title = $meta['title'] ?? ucfirst($slug);
        $cover = $meta['cover'] ?? '/img/default3.jpg';
        $cover = (strpos($cover, '/') === 0 ? $base . $cover : $cover);
        $excerpt_html = $Parsedown->line($data['excerpt']);
        $excerpt_text = strip_tags($excerpt_html);
        if (strlen($excerpt_text) > 120) $excerpt_text = substr($excerpt_text, 0, 117) . '...';
    ?>
    <div class="sixteen wide mobile eight wide tablet four wide computer column dream-column">
      <article class="ui raised card dream-card" style="border: 1px solid #555; box-shadow: none;">
        <div class="image">
          <img src="<?= htmlspecialchars($cover) ?>" alt="<?= htmlspecialchars($title) ?>" />
        </div>
        <div class="content">
          <h2 class="ui medium header">
            <a href="<?= $base ?>/<?= htmlspecialchars($slug) ?>"><?= htmlspecialchars($title) ?></a>
          </h2>
          <div class="description">
            <p><?= $excerpt_text ?></p>
            <div><a href="<?= $base ?>/<?= htmlspecialchars($slug) ?>">Read More…</a></div>
          </div>
        </div>
      </article>
    </div>
    <?php endforeach; ?>
<?php
}

include __DIR__ . '/includes/footer.php';
