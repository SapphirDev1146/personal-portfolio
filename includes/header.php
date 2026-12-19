<?php
$d = require __DIR__.'/data.php';
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('session.use_strict_mode', '1');
$secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params(['httponly'=>true,'secure'=>$secureCookie,'samesite'=>'Lax']);
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
setcookie('portfolio_csrf', $_SESSION['csrf'], [
  'expires' => 0,
  'path' => '/',
  'secure' => $secureCookie,
  'httponly' => true,
  'samesite' => 'Lax',
]);
$_SESSION['form_time'] = time();
$hasCv = is_file(__DIR__.'/../'.$d['resume']);
?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($d['name']) ?> — IT Portfolio</title>
<meta name="description" content="<?= e($d['intro']) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<script>
(() => {
  let theme = null;
  try { theme = localStorage.getItem('theme'); } catch (error) {}
  if (theme !== 'light' && theme !== 'dark') {
    theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  document.documentElement.setAttribute('data-theme', theme);
})();
</script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Space+Grotesk:wght@400;500;700&display=swap">
<link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__.'/../assets/css/style.css') ?>">
</head><body>
<a class="skip" href="#main">Skip to content</a><div class="glow" aria-hidden="true"></div>
<header class="nav"><a class="brand" href="#home"><?= e($d['name']) ?></a>
<button class="burger" aria-label="Toggle menu" aria-expanded="false" aria-controls="menu">Menu</button>
<nav id="menu" aria-label="Primary"><a href="#home">Home</a><a href="#projects">Projects</a><a href="#about">About</a><a href="#skills">Skills</a><a href="#experience">Experience</a><a href="#resume">Resume</a><a href="#contact">Contact</a></nav>
<button id="theme-toggle" class="theme-toggle" type="button" aria-label="Switch color theme" title="Switch color theme"><span aria-hidden="true">◐</span></button></header>
