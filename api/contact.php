<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');

function api_out(bool $ok, string $message, int $status = 200): void {
  http_response_code($status);
  echo json_encode(['ok' => $ok, 'message' => $message], JSON_UNESCAPED_UNICODE);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') api_out(false, 'Invalid request.', 405);

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($origin !== '') {
  $originParts = parse_url($origin);
  $hostParts = parse_url('https://' . $host);
  if (($originParts['host'] ?? '') !== ($hostParts['host'] ?? '')) api_out(false, 'Invalid request origin.', 403);
}

$csrf = $_POST['csrf'] ?? '';
$csrfCookie = $_COOKIE['portfolio_csrf'] ?? '';
if ($csrf === '' || $csrfCookie === '' || !hash_equals($csrfCookie, $csrf)) {
  api_out(false, 'Session expired. Reload the page and try again.', 403);
}

$clean = static fn($value) => trim(preg_replace('/[\r\n]+/', ' ', strip_tags((string)$value)));
$name = $clean($_POST['name'] ?? '');
$email = trim((string)($_POST['email'] ?? ''));
$subject = $clean($_POST['subject'] ?? '');
$message = trim(strip_tags((string)($_POST['message'] ?? '')));

if ($name === '' || $subject === '' || $message === '') api_out(false, 'Please fill in every field.', 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) api_out(false, 'Enter a valid email address.', 422);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

$smtpHost = getenv('SMTP_HOST');
$smtpPort = (int)(getenv('SMTP_PORT') ?: '587');
$smtpUser = getenv('SMTP_USER');
$smtpPass = getenv('SMTP_PASS');
$smtpTo = getenv('SMTP_TO');
$smtpFrom = getenv('SMTP_FROM') ?: $smtpUser;

if (!$smtpHost || !$smtpUser || !$smtpPass || !$smtpTo) {
  api_out(false, 'Mail service is not configured.', 500);
}

$mail = new PHPMailer(true);
try {
  $mail->isSMTP();
  $mail->Host = $smtpHost;
  $mail->Port = $smtpPort;
  $mail->SMTPAuth = true;
  $mail->Username = $smtpUser;
  $mail->Password = $smtpPass;
  $mail->SMTPSecure = $smtpPort === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
  $mail->setFrom($smtpFrom, 'Portfolio');
  $mail->addAddress($smtpTo);
  $mail->addReplyTo($email, $name);
  $mail->Subject = '[Portfolio] ' . $subject;
  $mail->CharSet = 'UTF-8';
  $mail->Body = "Name: {$name}\nEmail: {$email}\n\n{$message}";
  $mail->send();
  api_out(true, 'Message sent. Thank you!');
} catch (Exception $exception) {
  api_out(false, 'Your message could not be sent. Please email me directly instead.', 500);
}
