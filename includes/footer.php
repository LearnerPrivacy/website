</div>
<?php $base = $base ?? base_path(); ?>
<script src="<?= $base ?>/js/jquery.min.js"></script>
<script src="<?= $base ?>/js/semantic.min.js"></script>
<script src="<?= $base ?>/js/imagesloaded.pkgd.min.js"></script>
<script src="<?= $base ?>/js/masonry.pkgd.min.js"></script>
<script src="<?= $base ?>/js/nav.js"></script>
<script src="<?= $base ?>/js/header.js"></script>
<script src="<?= $base ?>/js/main.js"></script>
<script src="<?= $base ?>/js/theme.js"></script>
<?php if ($is_article ?? false): ?>
<script src="<?= $base ?>/js/html2canvas.min.js"></script>
<?php endif; ?>
<script>
function handleExternalLinks() {
  var links = document.links, hostname = window.location.hostname;
  for (var i = 0; i < links.length; i++) {
    var link = links[i], href = link.href;
    if (link.hostname != hostname && href !== 'javascript:void(0)' && href !== 'javascript:void(0);') {
      link.target = '_blank';
    }
  }
}
handleExternalLinks();
</script>
</body>
</html>
