<?php
// Contact form handler: validates, sanitizes, blocks header injection and basic spam.
ini_set('session.use_strict_mode', '1');
$secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params(['httponly'=>true,'secure'=>$secureCookie,'samesite'=>'Lax']);
session_start();
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
function out($ok, $msg, $code = 200){ http_response_code($code); echo json_encode(['ok'=>$ok,'message'=>$msg]); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(false, 'Invalid request.', 405);
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$host = $_SERVER['HTTP_HOST'] ?? '';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
if ($origin !== '') {
  $originHost = parse_url($origin, PHP_URL_HOST);
  $originPort = parse_url($origin, PHP_URL_PORT);
  $hostName = parse_url($scheme.'://'.$host, PHP_URL_HOST);
  $hostPort = parse_url($scheme.'://'.$host, PHP_URL_PORT);
  if (strcasecmp((string)$originHost, (string)$hostName) !== 0 || $originPort !== $hostPort) {
    out(false, 'Invalid request origin.', 403);
  }
}
$cfg = require __DIR__.'/config.php';
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) out(false, 'Session expired. Reload the page and try again.', 403);
if (!empty($_POST['website'])) out(true, 'Thank you.');                          // honeypot
if (time() - ($_SESSION['form_time'] ?? 0) < $cfg['min_seconds']) out(false, 'Please wait a moment and resubmit.', 429);
if (time() - ($_SESSION['last_sent'] ?? 0) < 60) out(false, 'Please wait a minute before sending another message.', 429);
$clean = fn($v) => trim(preg_replace('/[\r\n]+/', ' ', strip_tags((string)$v)));  // single-line fields
$name = $clean($_POST['name'] ?? ''); $email = trim((string)($_POST['email'] ?? ''));
$subject = $clean($_POST['subject'] ?? ''); $message = trim(strip_tags((string)($_POST['message'] ?? '')));
if ($name === '' || $subject === '' || $message === '') out(false, 'Please fill in every field.', 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) out(false, 'Enter a valid email address.', 422);
if (mb_strlen($message) > 3000 || mb_strlen($name) > 100) out(false, 'Your message or name is too long.', 422);
$headers = "From: {$cfg['from']}\r\nReply-To: {$email}\r\nTo: {$cfg['to']}\r\nSubject: [Portfolio] $subject\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$body = "Name: $name\nEmail: $email\n\n$message";
$mime = $headers."\r\n".$body;
$sendmail = 'C:\\xampp\\sendmail\\sendmail.exe';
$process = @proc_open($sendmail.' -t -i', [['pipe','r'],['pipe','w'],['pipe','w']], $pipes);
if (!is_resource($process)) out(false, 'Mail service unavailable. Please email me directly instead.', 500);
fwrite($pipes[0], $mime);
fclose($pipes[0]);
$sendOutput = stream_get_contents($pipes[1]);
$sendError = stream_get_contents($pipes[2]);
fclose($pipes[1]);
fclose($pipes[2]);
$sendStatus = proc_close($process);
if ($sendStatus !== 0 || preg_match('/(error|invalid|rejected|not accepted)/i', $sendOutput.$sendError)) {
  out(false, 'Your message could not be sent. Please email me directly instead.', 500);
}
$_SESSION['last_sent'] = time();
out(true, 'Message sent. Thank you!');
