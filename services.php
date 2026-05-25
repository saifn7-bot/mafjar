<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="favicon.png">
  <link rel="shortcut icon" type="image/png" href="favicon.png">
  <title>Our Services | SEAMS – Seatek Energy & Marine Services</title>
  <meta name="description" content="SEAMS offers Port Maintenance & Marine Support Services and Comprehensive Subsea Solutions — executed to IMCA and IACS standards.">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>body { font-family: 'Inter', sans-serif; } @keyframes pulse{0%,100%{opacity:1}50%{opacity:.5}} .animate-pulse{animation:pulse 2s cubic-bezier(.4,0,.6,1) infinite}</style>
</head>
<body class="antialiased">

<?php include 'includes/header.php'; ?>
<?php include 'includes/page_hero.php'; ?>

<?php renderPageHero([
  'label'      => 'What We Do',
  'title'      => 'Our Services',
  'subtitle'   => 'Two integrated service divisions — covering port maintenance & marine support, and comprehensive subsea solutions for the offshore energy sector.',
  'breadcrumb' => 'Services',
  'bgImage'    => 'services/port-maintenance.png',
]); ?>

<main>

  <!-- Service cards -->
  <section class="bg-white py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="grid md:grid-cols-2 gap-8">

        <!-- Port Maintenance -->
        <a href="services-port.php" class="group flex flex-col bg-white rounded-2xl border border-gray-200 overflow-hidden hover:border-[#1B6CA8]/40 hover:shadow-2xl hover:shadow-[#1B6CA8]/10 hover:-translate-y-1 transition-all duration-300">
          <div class="relative h-56 overflow-hidden">
            <img src="services/port-maintenance.png" alt="Port Maintenance" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0A1628]/80 via-[#0A1628]/30 to-transparent"></div>
          </div>
          <div class="flex flex-col flex-1 p-6">
            <h2 class="text-xl font-black text-[#0A1628] leading-snug mb-3 group-hover:text-[#1B6CA8] transition-colors">Port Maintenance &amp; Marine Support Services</h2>
            <p class="text-gray-500 text-sm leading-relaxed mb-5 flex-1">SEAMS has been delivering comprehensive port maintenance and marine support services since 2016, with an ongoing long-term contract at Mesaieed Port, Qatar, extended through 2027.</p>
            <div class="flex flex-wrap gap-2 mb-5">
              <?php foreach (['SPM Maintenance','Navigation Aids','Marine Electrical','Marine Mechanical','Civil & Structural','Crane Support'] as $sub): ?>
                <span class="inline-flex items-center text-[11px] font-medium text-[#1B6CA8] bg-[#1B6CA8]/8 px-2.5 py-1 rounded-full border border-[#1B6CA8]/15"><?= $sub ?></span>
              <?php endforeach; ?>
            </div>
            <div class="flex items-center gap-2 text-[#1B6CA8] text-sm font-bold group-hover:gap-3 transition-all">
              View Service Details
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </div>
          </div>
        </a>

        <!-- Subsea -->
        <a href="services-subsea.php" class="group flex flex-col bg-white rounded-2xl border border-gray-200 overflow-hidden hover:border-[#1B6CA8]/40 hover:shadow-2xl hover:shadow-[#1B6CA8]/10 hover:-translate-y-1 transition-all duration-300">
          <div class="relative h-56 overflow-hidden">
            <img src="services/diving.png" alt="Subsea Solutions" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0A1628]/80 via-[#0A1628]/30 to-transparent"></div>
          </div>
          <div class="flex flex-col flex-1 p-6">
            <h2 class="text-xl font-black text-[#0A1628] leading-snug mb-3 group-hover:text-[#1B6CA8] transition-colors">Comprehensive Subsea Solutions for Offshore Energy Sector</h2>
            <p class="text-gray-500 text-sm leading-relaxed mb-5 flex-1">Full-spectrum subsea and offshore engineering services executed to IMCA and IACS standards — from offshore construction and SPM maintenance to pipeline support and underwater NDT.</p>
            <div class="flex flex-wrap gap-2 mb-5">
              <?php foreach (['Offshore Construction','SPM Maintenance','Pipeline Support','Underwater NDT','Vessel Inspection','Civil Works'] as $sub): ?>
                <span class="inline-flex items-center text-[11px] font-medium text-[#1B6CA8] bg-[#1B6CA8]/8 px-2.5 py-1 rounded-full border border-[#1B6CA8]/15"><?= $sub ?></span>
              <?php endforeach; ?>
            </div>
            <div class="flex items-center gap-2 text-[#1B6CA8] text-sm font-bold group-hover:gap-3 transition-all">
              View Service Details
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </div>
          </div>
        </a>

      </div>
    </div>
  </section>

  <!-- Clients -->
  <section class="bg-[#0A1628] py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-[#60A5FA] bg-[#60A5FA]/10 px-3 py-1 rounded-full mb-3">Trusted By</span>
        <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Our Clients</h2>
        <p class="text-gray-400 max-w-2xl mx-auto">SEAMS has built lasting partnerships with major Oil &amp; Gas operators, port authorities, and energy companies across the Middle East, Africa, and Europe.</p>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2">
        <?php
        $clients = [
          ['QatarEnergy','QE','logos/qatar-energy.png'],['Bahrain LNG','BL','logos/bahrain-lng.png'],['MPA','MP','logos/mpa.jpg'],['QFZ','QF','logos/qfz.png'],['Bahri','BA','logos/bahri.jpg'],['QPMC','QP','logos/qpmc.png'],['MODEC','MD','logos/modec.jpg'],['APMC','AP','logos/apmc.png'],['SEPCO','SI','logos/sepco.png'],['Integrated','IN','logos/integrated.webp'],['Muttrah','MC','logos/muttrah.jpg'],['EMCO Qatar','EQ','logos/emco.png'],['GETP','GT','logos/getp.png'],['CHM Global','CH','logos/chm.png'],
        ];
        foreach ($clients as [$name,$init,$logo]): ?>
          <div class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/4 border border-white/8 hover:bg-white/8 transition-colors group">
            <?php if (file_exists(__DIR__.'/'.$logo)): ?>
              <img src="<?= $logo ?>" alt="<?= $name ?>" class="h-8 w-auto object-contain brightness-0 invert opacity-50 group-hover:opacity-80 transition-all">
            <?php else: ?>
              <div class="w-10 h-10 rounded bg-white/10 flex items-center justify-center">
                <span class="text-white text-xs font-black"><?= $init ?></span>
              </div>
            <?php endif; ?>
            <span class="text-gray-500 text-[9px] mt-1.5 font-medium text-center"><?= $name ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
