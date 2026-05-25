<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require_once __DIR__ . '/includes/mail_config.php';
require_once __DIR__ . '/includes/smtp_mailer.php';

// Use PHPMailer if available, otherwise fall back to built-in smtp_mailer
$phpmailerAvailable = file_exists(__DIR__ . '/includes/phpmailer/src/PHPMailer.php');
if ($phpmailerAvailable) {
  require_once __DIR__ . '/includes/phpmailer/src/Exception.php';
  require_once __DIR__ . '/includes/phpmailer/src/PHPMailer.php';
  require_once __DIR__ . '/includes/phpmailer/src/SMTP.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="favicon.png">
  <link rel="shortcut icon" type="image/png" href="favicon.png">
  <title>Contact Us | SEAMS – Seatek Energy & Marine Services</title>
  <meta name="description" content="Get in touch with SEAMS — offices in Qatar and the United Kingdom. Contact us to discuss your offshore and marine project requirements.">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>body { font-family: 'Inter', sans-serif; } @keyframes pulse{0%,100%{opacity:1}50%{opacity:.5}} .animate-pulse{animation:pulse 2s cubic-bezier(.4,0,.6,1) infinite}</style>
</head>
<body class="antialiased">
<?php include 'includes/header.php'; ?>
<?php include 'includes/page_hero.php'; ?>

<?php
$success = isset($_GET['sent']) && $_GET['sent'] === '1';
$error   = '';
$form    = ['name'=>'','email'=>'','company'=>'','phone'=>'','message'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $error = 'Invalid request. Please try again.';
  } else {
  $form['name']    = trim(strip_tags($_POST['name']    ?? ''));
  $form['email']   = str_replace(["\r", "\n"], '', trim(strip_tags($_POST['email'] ?? '')));
  $form['company'] = trim(strip_tags($_POST['company'] ?? ''));
  $form['phone']   = trim(strip_tags($_POST['phone']   ?? ''));
  $form['message'] = trim(strip_tags($_POST['message'] ?? ''));

  if (!$form['name'] || !$form['email'] || !$form['message']) {
    $error = 'Please fill in all required fields.';
  } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
    $error = 'Please enter a valid email address.';
  } else {
    $adminBody = "You have received a new enquiry from the SEAMS website.\n\n"
               . "----------------------------------------\n"
               . "Name:    {$form['name']}\n"
               . "Email:   {$form['email']}\n"
               . "Company: {$form['company']}\n"
               . "Phone:   {$form['phone']}\n"
               . "----------------------------------------\n\n"
               . "Message:\n{$form['message']}\n\n"
               . "----------------------------------------\n"
               . "Sent from: www.seatekenergy.com/contact";

    $userBody = "Dear {$form['name']},\n\n"
              . "Thank you for contacting SEATEK ENERGY AND MARINE SERVICES (SEAMS).\n\n"
              . "We have received your enquiry and a member of our team will get back to you within 1-2 business days.\n\n"
              . "Your message:\n"
              . "----------------------------------------\n"
              . "{$form['message']}\n"
              . "----------------------------------------\n\n"
              . "In the meantime, if you need urgent assistance please call us:\n"
              . "  Qatar:  +974 4456 6911\n"
              . "  UK:     +44 3301 130311\n\n"
              . "Best regards,\n"
              . "SEAMS - SEATEK Energy & Marine Services\n"
              . "www.seatekenergy.com | info@seatekenergy.com";

    $smtpConfigured = SMTP_PASSWORD !== 'YOUR_EMAIL_PASSWORD';
    $adminSubject   = 'New Website Enquiry from ' . $form['name'];
    $userSubject    = 'We received your enquiry - SEATEK Energy & Marine Services';

    if ($smtpConfigured && $phpmailerAvailable) {
      // Level 1: PHPMailer + SMTP
      try {
        $mailer = new PHPMailer\PHPMailer\PHPMailer(true);
        $mailer->isSMTP();
        $mailer->Host       = SMTP_HOST;
        $mailer->SMTPAuth   = true;
        $mailer->Username   = SMTP_USERNAME;
        $mailer->Password   = SMTP_PASSWORD;
        $mailer->SMTPSecure = SMTP_SECURE;
        $mailer->Port       = SMTP_PORT;
        $mailer->CharSet    = 'UTF-8';
        $mailer->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);

        $mailer->addAddress(ADMIN_EMAIL);
        $mailer->addReplyTo($form['email'], $form['name']);
        $mailer->Subject = $adminSubject;
        $mailer->Body    = $adminBody;
        $mailer->send();

        $mailer->clearAddresses();
        $mailer->clearReplyTos();
        $mailer->addAddress($form['email'], $form['name']);
        $mailer->addReplyTo(ADMIN_EMAIL, 'SEAMS');
        $mailer->Subject = $userSubject;
        $mailer->Body    = $userBody;
        $mailer->send();

        header('Location: contact.php?sent=1#enquiry');
        exit;
      } catch (\Exception $e) {
        $error = 'Something went wrong sending your message. Please email us directly at info@seatekenergy.com.';
      }

    } elseif ($smtpConfigured) {
      // Level 2: built-in SMTP mailer
      $adminSent = smtp_send(ADMIN_EMAIL, $adminSubject, $adminBody, $form['name'] . ' <' . $form['email'] . '>');
      if ($adminSent) {
        smtp_send($form['email'], $userSubject, $userBody, 'SEAMS <' . ADMIN_EMAIL . '>');
        header('Location: contact.php?sent=1#enquiry');
        exit;
      } else {
        $error = 'Something went wrong sending your message. Please email us directly at info@seatekenergy.com.';
      }

    } else {
      // Level 3: native PHP mail() — no SMTP config needed
      $headers  = "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
      $headers .= "Reply-To: {$form['email']}\r\n";
      $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
      $headers .= "X-Mailer: PHP/" . phpversion();

      $adminSent = mail(ADMIN_EMAIL, $adminSubject, $adminBody, $headers);
      if ($adminSent) {
        $confirmHeaders  = "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
        $confirmHeaders .= "Reply-To: " . SMTP_FROM_EMAIL . "\r\n";
        $confirmHeaders .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $confirmHeaders .= "X-Mailer: PHP/" . phpversion();
        mail($form['email'], $userSubject, $userBody, $confirmHeaders);
        header('Location: contact.php?sent=1#enquiry');
        exit;
      } else {
        $error = 'Something went wrong sending your message. Please email us directly at info@seatekenergy.com.';
      }
    }
  }
  } // end CSRF else
}
?>

<?php renderPageHero([
  'label'      => 'Get in Touch',
  'title'      => 'Contact Us',
  'subtitle'   => 'With offices in Qatar and the United Kingdom, SEAMS provides global reach with local expertise. Reach out to discuss your project requirements.',
  'breadcrumb' => 'Contact',    'bgImage'    => 'services/port-maintenance.png',  
]); ?>

<main>
  <section class="bg-white py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- Office cards -->
      <div class="grid lg:grid-cols-2 gap-8 mb-16">

        <!-- Qatar -->
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-8 hover:border-[#1B6CA8]/40 hover:shadow-lg transition-all">
          <div class="flex items-center gap-3 mb-5">
            <img src="https://flagcdn.com/w80/qa.png" alt="Qatar" class="w-12 h-8 rounded object-cover flex-shrink-0 shadow-sm">
            <div>
              <h3 class="text-[#0A1628] font-bold text-xl">Qatar</h3>
              <span class="text-[#1B6CA8] text-xs font-semibold uppercase tracking-wide">Regional Office</span>
            </div>
          </div>
          <div class="flex items-start gap-3 mb-6">
            <svg class="w-5 h-5 text-[#1B6CA8] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <p class="text-gray-600 text-sm leading-relaxed">Office No. 305, Bldg C # 77, New Mesaieed Souq, P O Box 17533, Mesaieed, Mesaieed Industrial City – QATAR</p>
          </div>
          <div class="border-t border-gray-200 pt-5">
            <div class="text-[#0A1628] font-bold text-sm mb-3">Pradnesh Prakash Gaikar</div>
            <div class="space-y-2">
              <?php foreach (['+974 4456 6911','+974 3375 4873'] as $p): ?>
                <div class="flex items-center gap-3 text-gray-600">
                  <svg class="w-4 h-4 text-[#1B6CA8] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                  <a href="tel:<?= str_replace(' ','',$p) ?>" class="text-sm hover:text-[#1B6CA8] transition-colors"><?= $p ?></a>
                </div>
              <?php endforeach; ?>
              <div class="flex items-center gap-3 text-gray-600">
                <svg class="w-4 h-4 text-[#1B6CA8] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <a href="mailto:info@seatekenergy.com" class="text-sm hover:text-[#1B6CA8] transition-colors">info@seatekenergy.com</a>
              </div>
              <div class="flex items-center gap-3 text-gray-600">
                <svg class="w-4 h-4 text-[#1B6CA8] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                <a href="https://www.seatekenergy.com" target="_blank" rel="noopener noreferrer" class="text-sm hover:text-[#1B6CA8] transition-colors">www.seatekenergy.com</a>
              </div>
            </div>
          </div>
        </div>

        <!-- UK -->
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-8 hover:border-[#1B6CA8]/40 hover:shadow-lg transition-all">
          <div class="flex items-center gap-3 mb-5">
            <img src="https://flagcdn.com/w80/gb.png" alt="United Kingdom" class="w-12 h-8 rounded object-cover flex-shrink-0 shadow-sm">
            <div>
              <h3 class="text-[#0A1628] font-bold text-xl">United Kingdom</h3>
              <span class="text-[#1B6CA8] text-xs font-semibold uppercase tracking-wide">Regional Office</span>
            </div>
          </div>
          <div class="flex items-start gap-3 mb-6">
            <svg class="w-5 h-5 text-[#1B6CA8] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <p class="text-gray-600 text-sm leading-relaxed">The Pinnacle, 170 Midsummer Boulevard, Milton Keynes – MK9 1BP, United Kingdom</p>
          </div>
          <div class="border-t border-gray-200 pt-5">
            <div class="text-[#0A1628] font-bold text-sm mb-3">Christian Kumar</div>
            <div class="space-y-2">
              <?php foreach (['+44 3301 130311','+44 7774 044461'] as $p): ?>
                <div class="flex items-center gap-3 text-gray-600">
                  <svg class="w-4 h-4 text-[#1B6CA8] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                  <a href="tel:<?= str_replace(' ','',$p) ?>" class="text-sm hover:text-[#1B6CA8] transition-colors"><?= $p ?></a>
                </div>
              <?php endforeach; ?>
              <div class="flex items-center gap-3 text-gray-600">
                <svg class="w-4 h-4 text-[#1B6CA8] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <a href="mailto:info@seatekenergy.com" class="text-sm hover:text-[#1B6CA8] transition-colors">info@seatekenergy.com</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div id="enquiry" class="max-w-2xl mx-auto" style="scroll-margin-top:6rem">
        <div class="text-center mb-10">
          <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-[#1B6CA8] bg-[#1B6CA8]/10 px-3 py-1 rounded-full mb-3">Enquire Now</span>
          <h2 class="text-3xl font-bold text-[#0A1628]">Send an Enquiry</h2>
          <p class="text-gray-500 mt-2 text-sm">Fill in the form and our team will get back to you promptly.</p>
        </div>

        <?php if ($success): ?>
          <div class="bg-green-50 border border-green-200 rounded-xl p-10 text-center">
            <svg class="w-14 h-14 text-green-500 mx-auto mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h4 class="text-[#0A1628] font-bold text-xl mb-2">Enquiry Received!</h4>
            <p class="text-gray-500 text-sm mb-1">Thank you for contacting SEATEK Energy and Marine Services.</p>
            <p class="text-gray-500 text-sm">A confirmation has been sent to your email. Our team will respond within 1–2 business days.</p>
            <a href="contact.php" class="mt-6 inline-block text-[#1B6CA8] text-sm font-semibold hover:underline">Send another message</a>
          </div>
        <?php else: ?>
          <form method="POST" action="contact.php" class="space-y-5 bg-gray-50 border border-gray-200 rounded-xl p-8">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <?php if ($error): ?>
              <p class="text-red-600 text-sm text-center bg-red-50 border border-red-200 rounded-lg px-4 py-3"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <div class="grid sm:grid-cols-2 gap-5">
              <div>
                <label class="block text-gray-700 text-xs font-semibold uppercase tracking-wide mb-2">Full Name *</label>
                <input type="text" name="name" required value="<?= htmlspecialchars($form['name']) ?>" placeholder="John Smith" class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-[#0A1628] text-sm placeholder-gray-400 focus:outline-none focus:border-[#1B6CA8] focus:ring-1 focus:ring-[#1B6CA8]/30 transition-colors">
              </div>
              <div>
                <label class="block text-gray-700 text-xs font-semibold uppercase tracking-wide mb-2">Email Address *</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($form['email']) ?>" placeholder="john@company.com" class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-[#0A1628] text-sm placeholder-gray-400 focus:outline-none focus:border-[#1B6CA8] focus:ring-1 focus:ring-[#1B6CA8]/30 transition-colors">
              </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-5">
              <div>
                <label class="block text-gray-700 text-xs font-semibold uppercase tracking-wide mb-2">Company</label>
                <input type="text" name="company" value="<?= htmlspecialchars($form['company']) ?>" placeholder="Your Company Name" class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-[#0A1628] text-sm placeholder-gray-400 focus:outline-none focus:border-[#1B6CA8] focus:ring-1 focus:ring-[#1B6CA8]/30 transition-colors">
              </div>
              <div>
                <label class="block text-gray-700 text-xs font-semibold uppercase tracking-wide mb-2">Phone Number</label>
                <input type="tel" name="phone" value="<?= htmlspecialchars($form['phone']) ?>" placeholder="+974 XXXX XXXX" class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-[#0A1628] text-sm placeholder-gray-400 focus:outline-none focus:border-[#1B6CA8] focus:ring-1 focus:ring-[#1B6CA8]/30 transition-colors">
              </div>
            </div>
            <div>
              <label class="block text-gray-700 text-xs font-semibold uppercase tracking-wide mb-2">Message *</label>
              <textarea name="message" required rows="5" placeholder="Describe your project or enquiry in detail..." class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-[#0A1628] text-sm placeholder-gray-400 focus:outline-none focus:border-[#1B6CA8] focus:ring-1 focus:ring-[#1B6CA8]/30 transition-colors resize-none"><?= htmlspecialchars($form['message']) ?></textarea>
            </div>

            <button type="submit" class="w-full bg-[#1B6CA8] hover:bg-[#1557A0] text-white font-bold py-4 rounded-lg text-sm tracking-wide transition-colors flex items-center justify-center gap-2">
              Send Enquiry
            </button>
            <p class="text-gray-500 text-xs text-center">Or email us directly at <a href="mailto:info@seatekenergy.com" class="text-[#1B6CA8] hover:underline">info@seatekenergy.com</a></p>
          </form>
        <?php endif; ?>
      </div>

    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
