<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="favicon.png">
  <link rel="shortcut icon" type="image/png" href="favicon.png">
  <title>Offshore & Marine Excellence | SEAMS – Seatek Energy & Marine Services</title>
  <meta name="description" content="SEATEK ENERGY AND MARINE SERVICES (SEAMS) - pioneers in offshore and marine projects. ISO 9001, 14001 & 45001 certified. Serving Oil & Gas operators across the Middle East, Africa, and Europe since 2015.">
  <meta property="og:title" content="SEAMS – Offshore & Marine Excellence">
  <meta property="og:description" content="Pioneer in offshore and marine projects. ISO certified. Middle East, Africa & Europe.">
  <meta property="og:type" content="website">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { theme: { extend: { colors: { navy: '#0A1628', ocean: '#1B6CA8', light: '#60A5FA' } } } }</script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="antialiased">

<?php include 'includes/header.php'; ?>

<main>

  <!-- Hero -->
  <section class="relative min-h-screen flex flex-col justify-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat scale-105" style="background-image:url('assets/hero.png')"></div>
    <div class="absolute inset-0 bg-[#0A1628]/70"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#0A1628]/80 via-[#0A1628]/50 to-transparent"></div>
    <div class="absolute inset-0 opacity-[0.025]" style="background-image:linear-gradient(#fff 1px,transparent 1px),linear-gradient(90deg,#fff 1px,transparent 1px);background-size:60px 60px"></div>
    <div class="absolute bottom-1/3 right-1/4 w-80 h-80 bg-[#1B6CA8]/12 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/4 left-2/3 w-48 h-48 bg-[#60A5FA]/8 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-20">
      <div class="max-w-3xl">
        <!-- ISO badge -->
        <div class="inline-flex items-center gap-2 bg-[#1B6CA8]/20 border border-[#1B6CA8]/40 rounded-full px-4 py-2 mb-5 backdrop-blur-sm">
          <span class="w-1.5 h-1.5 bg-[#60A5FA] rounded-full animate-pulse"></span>
          <span class="text-[#93C5FD] text-xs font-bold tracking-wider uppercase">ISO 9001 · ISO 14001 · ISO 31000 · ISO 45001 Certified</span>
        </div>

        <!-- Cert badges -->
        <div class="flex flex-wrap gap-2 mb-8">
          <?php foreach (['IMCA Member','Workboat Association','IACS · ABS','IACS · DNV'] as $b): ?>
            <span class="inline-flex items-center bg-white/8 backdrop-blur-sm border border-white/15 hover:border-[#60A5FA]/40 hover:bg-white/12 text-white/80 hover:text-white text-[11px] font-semibold px-3 py-1.5 rounded-full transition-all duration-200"><?= $b ?></span>
          <?php endforeach; ?>
        </div>

        <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-white leading-[1.04] mb-6 tracking-tight">
          Offshore &amp; Marine<br>
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#60A5FA] via-[#38BDF8] to-[#60A5FA]">Excellence</span>
        </h1>

        <div class="flex items-center gap-2 mb-7">
          <div class="h-0.5 w-14 bg-[#1B6CA8] rounded-full"></div>
          <div class="h-0.5 w-5 bg-[#60A5FA]/40 rounded-full"></div>
        </div>

        <p class="text-lg sm:text-xl text-gray-200/90 leading-relaxed max-w-2xl mb-10">
          Pioneer in Execution of Offshore and Marine Projects. Trusted by major Oil &amp; Gas operators across the Middle East, Africa, and beyond — delivering mission-critical subsea and marine solutions since 2015.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 mb-16">
          <a href="services.php" class="inline-flex items-center justify-center gap-2 bg-[#1B6CA8] hover:bg-[#1557A0] text-white font-bold px-8 py-4 rounded-lg text-sm tracking-wide transition-all duration-200 shadow-lg shadow-[#1B6CA8]/30 hover:shadow-xl hover:-translate-y-0.5">
            Explore Our Services
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </a>
          <a href="contact.php" class="inline-flex items-center justify-center bg-white/10 backdrop-blur-sm border border-white/25 hover:bg-white/20 hover:border-white/40 text-white font-semibold px-8 py-4 rounded-lg text-sm tracking-wide transition-all duration-200 hover:-translate-y-0.5">
            Get in Touch
          </a>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
          <?php foreach ([['10+','Years of Experience'],['25+','Completed Projects'],['8+','Countries Operated'],['100+','Qualified Personnel']] as [$val,$lbl]): ?>
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl px-4 py-4 hover:border-[#1B6CA8]/40 transition-colors">
              <div class="text-3xl font-black text-white mb-1"><?= $val ?></div>
              <div class="text-gray-400 text-xs leading-tight"><?= $lbl ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-1.5 text-gray-500">
      <span class="text-[10px] tracking-widest uppercase font-medium">Scroll</span>
      <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
  </section>

  <!-- About teaser -->
  <section class="bg-white py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
        <div>
          <span class="inline-flex items-center gap-1.5 text-xs font-bold tracking-[0.2em] uppercase text-[#1B6CA8] bg-[#1B6CA8]/8 px-3 py-1.5 rounded-full mb-5 border border-[#1B6CA8]/15">
            <span class="w-1.5 h-1.5 bg-[#1B6CA8] rounded-full"></span>About SEAMS
          </span>
          <h2 class="text-3xl sm:text-4xl font-black text-[#0A1628] mb-4 leading-tight">A Pioneer in<br><span class="text-[#1B6CA8]">Offshore & Marine Services</span></h2>
          <div class="flex items-center gap-2 mb-6">
            <div class="h-0.5 w-10 bg-[#1B6CA8] rounded-full"></div>
            <div class="h-0.5 w-4 bg-[#1B6CA8]/30 rounded-full"></div>
          </div>
          <p class="text-gray-600 leading-relaxed mb-4">SEATEK ENERGY AND MARINE SERVICES (SEAMS) is a pioneer in the execution of offshore and marine projects. The company's global presence reflects a broad range of capabilities in the maritime sector, serving major Oil &amp; Gas operators, energy companies, and international clients.</p>
          <p class="text-gray-600 leading-relaxed mb-8">Founded in 2015, SEAMS implements Quality, Environment, Occupational Health &amp; Safety Management Systems certified to ISO 9001:2015, ISO 14001:2015, and ISO 45001:2018 — prioritising safety of people, protection of assets, and environmental conservation.</p>

          <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="flex gap-3 items-start bg-gray-50 rounded-xl p-4 border border-gray-100 hover:border-[#1B6CA8]/20 hover:bg-[#1B6CA8]/3 transition-all">
              <span class="text-xl flex-shrink-0">🌍</span>
              <div>
                <div class="font-bold text-[#0A1628] text-sm mb-0.5">Global Presence</div>
                <div class="text-gray-500 text-xs leading-tight">8+ countries across Middle East, Africa &amp; Europe</div>
              </div>
            </div>
            <div class="flex gap-3 items-start bg-gray-50 rounded-xl p-4 border border-gray-100 hover:border-[#1B6CA8]/20 hover:bg-[#1B6CA8]/3 transition-all">
              <span class="text-xl flex-shrink-0">🏆</span>
              <div>
                <div class="font-bold text-[#0A1628] text-sm mb-0.5">ISO Certified</div>
                <div class="text-gray-500 text-xs leading-tight">ISO 9001, 14001, 31000 &amp; 45001 certified operations</div>
              </div>
            </div>
            <div class="flex gap-3 items-start bg-gray-50 rounded-xl p-4 border border-gray-100 hover:border-[#1B6CA8]/20 hover:bg-[#1B6CA8]/3 transition-all">
              <span class="text-xl flex-shrink-0">👷</span>
              <div>
                <div class="font-bold text-[#0A1628] text-sm mb-0.5">Expert Personnel</div>
                <div class="text-gray-500 text-xs leading-tight">100+ qualified marine &amp; diving professionals</div>
              </div>
            </div>
            <div class="flex gap-3 items-start bg-gray-50 rounded-xl p-4 border border-gray-100 hover:border-[#1B6CA8]/20 hover:bg-[#1B6CA8]/3 transition-all">
              <img src="assets/qhse.png" alt="QHSE" class="w-6 h-6 flex-shrink-0 object-contain">
              <div>
                <div class="font-bold text-[#0A1628] text-sm mb-0.5">QHSE First</div>
                <div class="text-gray-500 text-xs leading-tight">Safety, quality, and compliance at every level</div>
              </div>
            </div>
          </div>

          <a href="about.php" class="inline-flex items-center gap-2 text-[#1B6CA8] font-bold text-sm hover:gap-3 transition-all group">
            Learn more about SEAMS
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
          </a>
        </div>

        <div class="relative">
          <div class="rounded-2xl overflow-hidden shadow-2xl shadow-[#0A1628]/15 ring-1 ring-[#0A1628]/5">
            <img src="assets/diving.png" alt="Commercial diver performing subsea inspection" class="w-full h-full object-cover" style="max-height:500px">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0A1628]/30 to-transparent"></div>
          </div>
          <div class="absolute -bottom-5 -left-5 bg-[#1B6CA8] text-white rounded-2xl px-5 py-4 shadow-xl shadow-[#1B6CA8]/30">
            <div class="text-2xl font-black">10+</div>
            <div class="text-xs text-blue-200 font-medium">Years of Excellence</div>
          </div>
          <div class="absolute -top-4 -right-4 bg-white border border-gray-100 rounded-2xl px-4 py-3 shadow-xl">
            <div class="text-2xl font-black text-[#0A1628]">25+</div>
            <div class="text-xs text-gray-500 font-medium">Completed Projects</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services teaser -->
  <section class="bg-gray-50 py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-14">
        <span class="inline-flex items-center gap-1.5 text-xs font-bold tracking-[0.2em] uppercase text-[#1B6CA8] bg-[#1B6CA8]/8 px-3 py-1.5 rounded-full mb-4 border border-[#1B6CA8]/15">
          <span class="w-1.5 h-1.5 bg-[#1B6CA8] rounded-full"></span>What We Do
        </span>
        <h2 class="text-3xl sm:text-4xl font-black text-[#0A1628] mb-4">Our Services</h2>
        <div class="flex items-center justify-center gap-2 mb-4">
          <div class="h-0.5 w-10 bg-[#1B6CA8] rounded-full"></div>
          <div class="h-0.5 w-4 bg-[#1B6CA8]/30 rounded-full"></div>
        </div>
        <p class="text-gray-500 max-w-2xl mx-auto leading-relaxed">Two integrated service divisions — covering port maintenance &amp; marine support, and comprehensive subsea solutions for the offshore energy sector.</p>
      </div>

      <div class="grid md:grid-cols-2 gap-6 mb-12">
        <?php
        $svc_cards = [
          ['Port Maintenance & Marine Support Services','services-port.php','services/port-maintenance.png','Since 2016, SEAMS has delivered comprehensive port maintenance and marine support with an ongoing contract at Mesaieed Port, Qatar, extended through 2027.','9'],
          ['Comprehensive Subsea Solutions for Offshore Energy Sector','services-subsea.php','services/diving.png','Full-spectrum subsea and offshore engineering services executed to IMCA and IACS standards — from offshore construction to pipeline support and underwater NDT.','6'],
        ];
        foreach ($svc_cards as [$title,$href,$img,$desc,$count]): ?>
          <a href="<?= $href ?>" class="group relative rounded-2xl overflow-hidden border border-gray-200 hover:border-[#1B6CA8]/40 hover:shadow-2xl hover:shadow-[#1B6CA8]/10 hover:-translate-y-1 transition-all duration-300 flex flex-col min-h-[320px]">
            <div class="absolute inset-0">
              <img src="<?= $img ?>" alt="<?= $title ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-[#0A1628]/95 via-[#0A1628]/60 to-[#0A1628]/20"></div>
            </div>
            <div class="relative z-10 flex flex-col flex-1 p-8 justify-end">
              <h3 class="text-white font-black text-xl leading-tight mb-3 group-hover:text-[#93C5FD] transition-colors"><?= $title ?></h3>
              <p class="text-gray-300 text-sm leading-relaxed line-clamp-3"><?= $desc ?></p>
              <div class="flex items-center justify-between mt-4 pt-4 border-t border-white/10">
                <span class="text-[#60A5FA] text-xs font-semibold"><?= $count ?> sub-services</span>
                <span class="inline-flex items-center gap-1.5 text-[#60A5FA] text-xs font-bold group-hover:gap-3 transition-all duration-200">
                  View Details
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="text-center">
        <a href="services.php" class="inline-flex items-center gap-2 bg-[#1B6CA8] hover:bg-[#1557A0] text-white font-bold px-8 py-3.5 rounded-lg text-sm tracking-wide transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
          Explore All Services
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- Certifications strip -->
  <section class="bg-[#0A1628] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <p class="text-gray-600 text-[10px] text-center uppercase tracking-widest mb-7 font-semibold">Certifications & Memberships</p>
      <div class="flex flex-wrap justify-center gap-3">
        <?php foreach ([['ISO 9001:2015','Quality Management'],['ISO 14001:2015','Environmental Management'],['ISO 31000:2018','Risk Management'],['ISO 45001:2018','Occupational Health & Safety'],['IMCA','Marine Contractors Association'],['IACS-ABS','Classification Society'],['IACS-DNV','Classification Society'],['Workboat Association','Industry Membership']] as [$name,$cat]): ?>
          <div class="group bg-white/4 border border-white/10 rounded-xl px-5 py-3 text-center hover:border-[#1B6CA8]/50 hover:bg-[#1B6CA8]/8 transition-all duration-200 cursor-default">
            <div class="text-white font-bold text-sm group-hover:text-[#60A5FA] transition-colors"><?= $name ?></div>
            <div class="text-gray-600 text-xs mt-0.5"><?= $cat ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Clients strip -->
  <section class="bg-white py-16 border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <p class="text-gray-400 text-[10px] text-center uppercase tracking-widest mb-6 font-semibold">Trusted by leading operators across the Middle East, Africa &amp; Europe</p>
      <div class="grid grid-cols-3 sm:grid-cols-5 lg:grid-cols-7 gap-1">
        <?php
        $clients = [
          ['QatarEnergy','QE','logos/qatar-energy.png'],['Bahrain LNG','BL','logos/bahrain-lng.png'],['MPA','MP','logos/mpa.jpg'],['QFZ','QF','logos/qfz.png'],['Bahri','BA','logos/bahri.jpg'],['QPMC','QP','logos/qpmc.png'],['MODEC','MD','logos/modec.jpg'],['APMC','AP','logos/apmc.png'],['SEPCO','SI','logos/sepco.png'],['Integrated','IN','logos/integrated.webp'],['Muttrah','MC','logos/muttrah.jpg'],['EMCO Qatar','EQ','logos/emco.png'],['GETP','GT','logos/getp.png'],['CHM Global','CH','logos/chm.png'],
        ];
        foreach ($clients as [$name,$init,$logo]): ?>
          <div class="flex flex-col items-center justify-center p-3 rounded-xl border border-gray-100 hover:border-gray-300 hover:shadow-sm transition-all group">
            <?php if (file_exists(__DIR__.'/'.$logo)): ?>
              <img src="<?= $logo ?>" alt="<?= $name ?>" class="h-8 w-auto object-contain grayscale group-hover:grayscale-0 transition-all opacity-60 group-hover:opacity-100">
            <?php else: ?>
              <div class="w-10 h-10 rounded-lg bg-[#0A1628] flex items-center justify-center">
                <span class="text-white text-xs font-black"><?= $init ?></span>
              </div>
            <?php endif; ?>
            <span class="text-gray-500 text-[9px] mt-1.5 font-medium text-center leading-tight"><?= $name ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Quick links -->
  <section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-2xl font-black text-[#0A1628] mb-2">Explore More</h2>
        <div class="flex items-center justify-center gap-2">
          <div class="h-0.5 w-8 bg-[#1B6CA8] rounded-full"></div>
          <div class="h-0.5 w-3 bg-[#1B6CA8]/30 rounded-full"></div>
        </div>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="about.php" class="group bg-white border border-gray-200 rounded-2xl p-8 hover:border-[#1B6CA8]/30 hover:shadow-xl hover:shadow-[#1B6CA8]/8 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
          <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-5 text-3xl group-hover:bg-[#1B6CA8]/8 transition-colors border border-gray-100">📖</div>
          <h3 class="font-black text-[#0A1628] text-lg mb-2 group-hover:text-[#1B6CA8] transition-colors">Company History</h3>
          <p class="text-gray-500 text-sm leading-relaxed mb-5 flex-1">Explore our journey from 2015 to today — 10 milestones across 8+ countries.</p>
          <span class="inline-flex items-center gap-1.5 text-[#1B6CA8] font-bold text-sm">View History <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
        </a>
        <a href="fleet.php" class="group bg-white border border-gray-200 rounded-2xl p-8 hover:border-[#1B6CA8]/30 hover:shadow-xl hover:shadow-[#1B6CA8]/8 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
          <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-5 group-hover:bg-[#1B6CA8]/8 transition-colors border border-gray-100">
            <img src="assets/fleet-icon.png" alt="Fleet" class="w-10 h-10 object-contain">
          </div>
          <h3 class="font-black text-[#0A1628] text-lg mb-2 group-hover:text-[#1B6CA8] transition-colors">Our Fleet</h3>
          <p class="text-gray-500 text-sm leading-relaxed mb-5 flex-1">A modern fleet of offshore support vessels, dive boats, and RIBs.</p>
          <span class="inline-flex items-center gap-1.5 text-[#1B6CA8] font-bold text-sm">See Fleet <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
        </a>
        <a href="contact.php" class="group bg-white border border-gray-200 rounded-2xl p-8 hover:border-[#1B6CA8]/30 hover:shadow-xl hover:shadow-[#1B6CA8]/8 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
          <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-5 text-3xl group-hover:bg-[#1B6CA8]/8 transition-colors border border-gray-100">📍</div>
          <h3 class="font-black text-[#0A1628] text-lg mb-2 group-hover:text-[#1B6CA8] transition-colors">Contact & Offices</h3>
          <p class="text-gray-500 text-sm leading-relaxed mb-5 flex-1">Qatar and UK offices ready to support your next project.</p>
          <span class="inline-flex items-center gap-1.5 text-[#1B6CA8] font-bold text-sm">Get in Touch <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></span>
        </a>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
