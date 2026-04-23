<?php
$page_title = $page_title ?? 'LearnerPrivacy.org';
$is_article = $is_article ?? false;
$base = base_path();
?>
<!DOCTYPE html>
<html lang="en-us">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="author" content="Learner Privacy" />
    <link rel="canonical" href="https://www.learnerprivacy.org<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/') ?>" />
    <link rel="stylesheet" href="<?= $base ?>/css/github-markdown.css" />
    <link rel="stylesheet" href="<?= $base ?>/css/semantic.min.css" />
    <link rel="stylesheet" href="<?= $base ?>/css/site.css" />
    <style>
    html {
        background-color: black;
        background: url(<?= $base ?>/me/low-angle-view-of-man-standing-at-night-316681.jpg) no-repeat center center fixed;
        -webkit-background-size: cover;
        -moz-background-size: cover;
        -o-background-size: cover;
        background-size: cover;
    }
    </style>
    <style>
.dream-overlay{
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 10;
  display: block;
  opacity: 0.0;
  text-align: center;
  background-color: rgba(0,0,0,0.5);  
}
.dream-splash-image {
    width:90%;margin-top: 50px; border:3px solid black;
}
</style>
  </head>
  <body style="background-color: transparent;">
<div id="dream-splash" class="dream-overlay" onclick="$('#dream-splash').fadeOut(1000);">
  <img src="<?= $base ?>/me/splashimage.png" id="dream-splash-image" class="dream-splash-image">
</div>
<script>
function createSplashCookie(name, value, days) {
    var date, expires;
    if (days) {
        date = new Date();
        date.setTime(date.getTime()+(days*24*60*60*1000));
        expires = "; expires="+date.toGMTString();
    } else { expires = ""; }
    document.cookie = name+"="+value+expires+"; path=/";
}
function getSplashCookie() {
    return document.cookie.replace(/(?:(?:^|.*;\s*)seenSplash\s*\=\s*([^;]*).*$)|^.*$/, "$1");
}
var seenSplash = getSplashCookie();
var windowWidth = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;
var windowHeight = window.innerHeight || document.documentElement.clientHeight || document.body.clientHeight;
var imgEl = document.getElementById('dream-splash-image');
var clientHeight = imgEl ? imgEl.clientHeight : 0;
var clientWidth = imgEl ? imgEl.clientWidth : 0;
if (seenSplash == 'true' || clientHeight < (windowHeight * 0.80) || windowWidth < 500) {
    if (imgEl && imgEl.parentNode) imgEl.parentNode.style.display = "none";
} else {
    createSplashCookie('seenSplash', 'true', 5);
    setTimeout(function(){ $("#dream-splash").fadeOut("slow"); }, 5000);
}
</script>
<nav class="ui secondary inverted menu dream-menu">
  <a class="item" href="<?= $base ?>/" title="Home">
    <i class="large home icon"></i>
  </a>
  <a class="item" href="https://podcast.learnerprivacy.org" target="_blank" title="Listen to the podcast">
    <i class="large headphones icon"></i>
  </a>
  <div class="item">
    <i class="large icon theme-switch" onclick="themeSwitch()"></i>
  </div>
</nav>
<div class="ui centered relaxed grid dream-grid<?= $is_article ? ' dream-grid-article' : '' ?>">
  <?php if (!$is_article): ?>
  <div class="sixteen wide mobile eight wide tablet four wide computer column dream-column">
    <article class="dream-header">
  <section class="ui top attached center aligned segment">
    <div class="ui small image">
      <img src="<?= $base ?>/me/learnerprivacy-org-avatar-light.png" class="lightonly" style="display:none;">
      <img src="<?= $base ?>/me/learnerprivacy-org-avatar-dark.png" class="darkonly" style="display:none;">
    </div>
    <h1 class="ui medium header">Learner Privacy<div class="sub header" style="margin-top: 0.5rem;">A Podcast about Learner Data</div></h1>
    <div class="ui horizontal list">
      <a class="item" href="<?= $base ?>/">
        <i class="archive icon" title="Articles"></i>
      </a>
      <a class="item" href="<?= $base ?>/lectures/">
        <i class="file icon" title="Lectures"></i>
      </a>
    </div>
  </section>
  <section class="ui attached center aligned segment dream-tags">
    <a class="ui label" href="<?= $base ?>/about" title="about">about</a>
    <a class="ui label" href="<?= $base ?>/urls" title="podcast">podcast</a>
    <a class="ui label" href="<?= $base ?>/references" title="references">references</a>
    <a class="ui label" href="<?= $base ?>/ims" title="resources">resources</a>
  </section>
  <section class="ui attached segment header-socials">
    <nav class="ui secondary menu dream-menu dream-socials">
      <div class="item"><a href="https://podcast.learnerprivacy.org" aria-label="podcast" target="_blank"><i class="podcast icon" title="podcast"></i></a></div>
      <div class="item"><a href="https://facebook.com/LearnerPrivacy" aria-label="facebook" target="_blank"><i class="facebook icon" title="facebook"></i></a></div>
      <div class="item"><a href="https://patreon.dr-chuck.com" aria-label="patreon" target="_blank"><i class="patreon icon" title="patreon"></i></a></div>
      <div class="item"><a href="https://www.linkedin.com/in/charlesseverance" aria-label="linkedin" target="_blank"><i class="linkedin icon" title="linkedin"></i></a></div>
      <div class="item"><a href="mailto:learnerprivacy@learnxp.com" aria-label="email"><i class="mail icon" title="email"></i></a></div>
      <div class="item"><a href="https://twitter.com/drchuck" aria-label="twitter" target="_blank"><i class="twitter icon" title="twitter"></i></a></div>
    </nav>
  </section>
  <section class="ui bottom attached center aligned segment">
    <p>© <?= date('Y') ?> LearnerPrivacy.org</p>
  </section>
</article>
  </div>
  <?php endif; ?>
