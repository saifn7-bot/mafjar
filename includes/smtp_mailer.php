<?php
/**
 * Minimal SMTP mailer — no library dependencies.
 * Supports TLS (port 587) and SSL (port 465).
 *
 * Usage:
 *   $ok = smtp_send($to, $subject, $body, $replyTo);
 */

function smtp_send(string $to, string $subject, string $body, string $replyTo = ''): bool {
  $host     = SMTP_HOST;
  $port     = SMTP_PORT;
  $secure   = SMTP_SECURE;   // 'tls', 'ssl', or ''
  $user     = SMTP_USERNAME;
  $pass     = SMTP_PASSWORD;
  $fromEmail = SMTP_FROM_EMAIL;
  $fromName  = SMTP_FROM_NAME;

  $errno = $errstr = null;
  $timeout = 15;

  // Open socket
  $prefix = ($secure === 'ssl') ? 'ssl://' : '';
  $conn = @fsockopen($prefix . $host, $port, $errno, $errstr, $timeout);
  if (!$conn) return false;

  stream_set_timeout($conn, $timeout);

  // Helper: send a command and read response
  $cmd = function(string $c = '') use ($conn): string {
    if ($c !== '') fwrite($conn, $c . "\r\n");
    $resp = '';
    while ($line = fgets($conn, 515)) {
      $resp .= $line;
      if ($line[3] === ' ') break; // last line of response (no dash after code)
    }
    return $resp;
  };

  $ok = function(string $resp, int $code): bool {
    return str_starts_with(trim($resp), (string)$code);
  };

  // SMTP handshake
  $resp = $cmd(); // greeting
  if (!$ok($resp, 220)) { fclose($conn); return false; }

  $resp = $cmd('EHLO ' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
  if (!$ok($resp, 250)) { fclose($conn); return false; }

  // STARTTLS upgrade (required for port 587)
  if ($secure === 'tls') {
    $resp = $cmd('STARTTLS');
    if (!$ok($resp, 220)) { fclose($conn); return false; }
    if (!stream_socket_enable_crypto($conn, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
      fclose($conn); return false;
    }
    $resp = $cmd('EHLO ' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    if (!$ok($resp, 250)) { fclose($conn); return false; }
  }

  // AUTH LOGIN
  $resp = $cmd('AUTH LOGIN');
  if (!$ok($resp, 334)) { fclose($conn); return false; }

  $resp = $cmd(base64_encode($user));
  if (!$ok($resp, 334)) { fclose($conn); return false; }

  $resp = $cmd(base64_encode($pass));
  if (!$ok($resp, 235)) { fclose($conn); return false; }

  // Envelope
  $resp = $cmd("MAIL FROM:<{$fromEmail}>");
  if (!$ok($resp, 250)) { fclose($conn); return false; }

  // Support multiple recipients (comma-separated)
  foreach (explode(',', $to) as $addr) {
    $addr = trim($addr);
    $resp = $cmd("RCPT TO:<{$addr}>");
    if (!$ok($resp, 250) && !$ok($resp, 251)) { fclose($conn); return false; }
  }

  $resp = $cmd('DATA');
  if (!$ok($resp, 354)) { fclose($conn); return false; }

  // Build message headers
  $replyToHeader = $replyTo ? "Reply-To: {$replyTo}\r\n" : '';
  $date = date('r');
  $msgId = '<' . time() . '.' . rand() . '@' . ($_SERVER['HTTP_HOST'] ?? 'seatekenergy.com') . '>';
  $fromHeader = $fromName ? "{$fromName} <{$fromEmail}>" : $fromEmail;

  $message  = "Date: {$date}\r\n";
  $message .= "Message-ID: {$msgId}\r\n";
  $message .= "From: {$fromHeader}\r\n";
  $message .= "To: {$to}\r\n";
  $message .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
  $message .= $replyToHeader;
  $message .= "MIME-Version: 1.0\r\n";
  $message .= "Content-Type: text/plain; charset=UTF-8\r\n";
  $message .= "Content-Transfer-Encoding: base64\r\n";
  $message .= "\r\n";
  $message .= chunk_split(base64_encode($body));
  $message .= "\r\n.\r\n"; // end of DATA

  fwrite($conn, $message);
  $resp = $cmd();
  if (!$ok($resp, 250)) { fclose($conn); return false; }

  $cmd('QUIT');
  fclose($conn);
  return true;
}
