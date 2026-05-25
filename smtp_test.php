<?php
// TEMPORARY DEBUG FILE — DELETE AFTER TESTING
require_once __DIR__ . '/includes/mail_config.php';
require_once __DIR__ . '/includes/smtp_mailer.php';

echo '<pre style="font:14px monospace;padding:20px">';
echo "Testing SMTP connection...\n";
echo "Host:     " . SMTP_HOST . "\n";
echo "Port:     " . SMTP_PORT . "\n";
echo "Secure:   " . SMTP_SECURE . "\n";
echo "Username: " . SMTP_USERNAME . "\n\n";

// Patch smtp_send to show debug output
$errno = $errstr = null;
$prefix = (SMTP_SECURE === 'ssl') ? 'ssl://' : '';
$conn = @fsockopen($prefix . SMTP_HOST, SMTP_PORT, $errno, $errstr, 10);

if (!$conn) {
    echo "❌ CANNOT CONNECT: [{$errno}] {$errstr}\n";
    echo "   → Port " . SMTP_PORT . " is likely blocked by your hosting provider.\n";
    echo "   → Try port 465 (SSL) or contact one.com support.\n";
} else {
    echo "✅ Connected to " . SMTP_HOST . ":" . SMTP_PORT . "\n\n";
    stream_set_timeout($conn, 10);

    $read = function() use ($conn) {
        $r = '';
        while ($l = fgets($conn, 515)) { $r .= $l; if ($l[3] === ' ') break; }
        return trim($r);
    };

    $resp = $read(); echo "S: $resp\n";
    fwrite($conn, "EHLO test\r\n"); $resp = $read(); echo "EHLO: $resp\n";

    if (SMTP_SECURE === 'tls') {
        fwrite($conn, "STARTTLS\r\n"); $resp = $read(); echo "STARTTLS: $resp\n";
        stream_socket_enable_crypto($conn, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
        fwrite($conn, "EHLO test\r\n"); $resp = $read(); echo "EHLO(tls): $resp\n";
    }

    fwrite($conn, "AUTH LOGIN\r\n"); $resp = $read(); echo "AUTH: $resp\n";
    fwrite($conn, base64_encode(SMTP_USERNAME) . "\r\n"); $resp = $read(); echo "USER: $resp\n";
    fwrite($conn, base64_encode(SMTP_PASSWORD) . "\r\n"); $resp = $read(); echo "PASS: $resp\n";

    if (str_starts_with($resp, '235')) {
        echo "\n✅ LOGIN SUCCESSFUL — SMTP is working!\n";
    } else {
        echo "\n❌ LOGIN FAILED\n";
        if (str_contains($resp, '534') || str_contains($resp, '535')) {
            echo "   → Google rejected the password.\n";
            echo "   → You need a Gmail App Password.\n";
            echo "   → Go to: myaccount.google.com → Security → 2-Step Verification → App passwords\n";
        }
    }
    fwrite($conn, "QUIT\r\n");
    fclose($conn);
}
echo '</pre>';
