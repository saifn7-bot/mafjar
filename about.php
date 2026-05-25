<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="favicon.png">
  <link rel="shortcut icon" type="image/png" href="favicon.png">
  <title>About Us | SEAMS – Seatek Energy & Marine Services</title>
  <meta name="description" content="Learn about SEAMS - a pioneer in offshore and marine services since 2015. Our history, certifications, and global presence across the Middle East, Africa, and Europe.">
  <meta property="og:title" content="About SEAMS - Offshore & Marine Pioneers">
  <meta property="og:description" content="Learn about SEAMS - a pioneer in offshore and marine services since 2015.">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>body{font-family:'Inter',sans-serif} @keyframes pulse{0%,100%{opacity:1}50%{opacity:.5}} .animate-pulse{animation:pulse 2s cubic-bezier(.4,0,.6,1) infinite}</style>
</head>
<body class="antialiased">

<?php include 'includes/header.php'; ?>
<?php include 'includes/page_hero.php'; ?>

<?php renderPageHero([
  'label'      => 'Who We Are',
  'title'      => 'About SEAMS',
  'subtitle'   => 'Pioneer in execution of offshore and marine projects, trusted by major Oil & Gas operators across the Middle East, Africa, and Europe since 2015.',
  'breadcrumb' => 'About',
  'bgImage'    => 'services/port-maintenance.png',
]); ?>

<main>

  <!-- About Us -->
  <section class="bg-white py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-16 items-start">

        <!-- Left: text -->
        <div>
          <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-[#1B6CA8] bg-[#1B6CA8]/10 px-3 py-1 rounded-full mb-4">About Us</span>
          <h2 class="text-3xl font-bold text-[#0A1628] mb-6 leading-tight">A Trusted Partner in<br><span class="text-[#1B6CA8]">Offshore &amp; Marine Services</span></h2>
          <div class="space-y-4 text-gray-600 leading-relaxed">
            <p>SEATEK ENERGY AND MARINE SERVICES (SEAMS) is a pioneer in the execution of offshore and marine projects. The company's global presence reflects a broad range of capabilities in the maritime sector, serving major Oil &amp; Gas operators, energy companies, and international clients.</p>
            <p>Founded in 2015, SEAMS implements Quality, Environment, Occupational Health &amp; Safety Management Systems and risk management certified to ISO 9001:2015, ISO 14001:2015, ISO 31000:2018 and ISO 45001:2018 - prioritizing safety of people, protection of assets, and environmental conservation.</p>
            <p>SEAMS employs highly competent and skilled personnel, delivering exceptional service in marine and offshore environments. Prioritizing the safety of people, protection of assets, and environmental conservation, SEAMS is positioned as a reliable and responsible industry partner.</p>
          </div>
        </div>

        <!-- Right: diving image with floating stats -->
        <div class="relative">
          <div class="rounded-2xl overflow-hidden shadow-2xl shadow-[#0A1628]/15">
            <img src="assets/diving.png" alt="Commercial diver performing subsea inspection and maintenance" class="w-full object-cover" style="max-height:520px">
          </div>
          <div class="absolute -bottom-5 -left-5 bg-[#1B6CA8] text-white rounded-xl px-5 py-4 shadow-xl">
            <div class="text-3xl font-black">25+</div>
            <div class="text-xs text-blue-200 mt-0.5">Major Projects Completed</div>
          </div>
          <div class="absolute -top-5 -right-5 bg-white border border-gray-100 rounded-xl px-5 py-4 shadow-xl">
            <div class="text-3xl font-black text-[#0A1628]">8+</div>
            <div class="text-xs text-gray-500 mt-0.5">Countries Operated</div>
          </div>
        </div>

      </div>

      <!-- Feature cards below -->
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-5 mt-16">
        <?php
        $features = [
          ['🌍','Global Presence','Operations spanning Qatar, Bahrain, Saudi Arabia, Mauritius, Somaliland, and the UK.'],
          ['🏆','ISO Certified','Certified to ISO 9001:2015, 14001:2015, 31000:2018 and 45001:2018 quality, risk and safety standards.'],
          ['👷','Expert Personnel','Highly competent and skilled workforce committed to delivery and safety excellence.'],
          ['🛡️','QHSE Focus','Built on technical precision, regulatory compliance, and unwavering QHSE commitment.'],
          ['📋','Regulatory Compliance','Full compliance with IMCA, IACS, and international marine safety standards.'],
          ['🤝','Long-term Partnerships','Extended contracts with clients like QTerminals reflect our trusted track record.'],
        ];
        foreach ($features as [$icon,$title,$desc]): ?>
          <div class="bg-gray-50 border border-gray-100 rounded-xl p-5 hover:border-[#1B6CA8]/30 hover:shadow-md transition-all">
            <div class="text-3xl mb-3"><?= $icon ?></div>
            <h3 class="font-bold text-[#0A1628] text-sm mb-2"><?= $title ?></h3>
            <p class="text-gray-500 text-xs leading-relaxed"><?= $desc ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Why Choose Us -->
  <section class="bg-gray-50 py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-14">
        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-[#1B6CA8] bg-[#1B6CA8]/10 px-3 py-1 rounded-full mb-3">Our Values</span>
        <h2 class="text-3xl sm:text-4xl font-bold text-[#0A1628] mb-4">Why Choose Us</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">Our core values define how we operate - from the way we serve our clients to how we uphold safety and integrity on every project.</p>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $values = [
          ['🏅','Quality','We are deeply committed to maintaining the highest quality and safety standards while striving for excellence in every commitment we undertake.'],
          ['🤝','Integrity','We conduct all business dealings with honesty, transparency, and ethical practices, while adhering to regional laws and regulations.'],
          ['🎯','Customer Centricity','We place our customers at the core of every decision and continuously strive to exceed their expectations.'],
          ['📋','Compliance','We comply with all regional and local laws, ensuring strict adherence to established policies and procedures.'],
          ['⏱️','Timeliness','We maintain a high level of commitment to schedules and timelines, ensuring timely delivery across all operations.'],
          ['🦺','HSE Commitment','We uphold an unwavering commitment to Health, Safety, and Environment (HSE), ensuring safe operations and full regulatory compliance.'],
        ];
        foreach ($values as [$icon,$title,$desc]): ?>
          <div class="bg-white rounded-2xl border border-gray-200 p-7 hover:border-[#1B6CA8]/40 hover:shadow-lg transition-all group">
            <div class="w-12 h-12 bg-gradient-to-br from-[#1B6CA8]/10 to-[#1B6CA8]/5 border border-[#1B6CA8]/15 rounded-xl flex items-center justify-center mb-5 text-2xl group-hover:scale-105 transition-transform"><?= $icon ?></div>
            <h3 class="text-[#0A1628] font-bold text-base mb-2 group-hover:text-[#1B6CA8] transition-colors"><?= $title ?></h3>
            <p class="text-gray-500 text-sm leading-relaxed"><?= $desc ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- History Timeline -->
  <section id="history" class="bg-[#0A1628] py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-14">
        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-[#60A5FA] bg-[#60A5FA]/10 px-3 py-1 rounded-full mb-3">Our Journey</span>
        <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Company History</h2>
        <p class="text-gray-400 max-w-2xl mx-auto">From our founding in 2015 to a globally recognised offshore and marine services company - every milestone reflects our commitment to excellence.</p>
      </div>

      <div class="relative">
        <!-- Center line -->
        <div class="absolute left-1/2 top-0 bottom-0 w-px bg-gradient-to-b from-[#1B6CA8] via-[#1B6CA8]/50 to-transparent hidden sm:block"></div>

        <div class="space-y-8">
          <?php
          $history = [
            ['2015','Company Founded','SEATEK ENERGY AND MARINE SERVICES (SEAMS), formerly Seatek Oil & Gas Services, was founded. The company began operations as a specialized service provider in the Oil & Gas sector, with core focus on Diving, Marine Maintenance, and Workboat Management services - built on technical precision, regulatory compliance, and QHSE commitment.'],
            ['2016','1st Project - Port Maintenance, Mesaieed Port, Qatar','SEAMS secured its first major project: Port Maintenance Services for Mesaieed Port, Qatar for 5 years. Due to satisfactory performance, the client extended this contract through Year 2027.'],
            ['2018','Bahrain - Platform & Pipelaying Barge Diving','SEAMS expanded into full-spectrum diving operations, completing a major project for Installation of Platform and Pipelaying, Barge Diving Services, Platform and Jacket installation at Bahrain. This established SEAMS as a recognized Diving Contractor.'],
            ['2018','SPM Subsea Hose Changeout - Arabian Gulf','SEAMS was awarded a diving project for SPM Subsea Hose Changeout in the Arabian Gulf. The project involved meticulous planning, strict safety compliance, and seamless coordination, demonstrating SEAMS\' readiness to deliver mission-critical subsea solutions.'],
            ['2019','Mauritius - Corrosion Protection, Port Louis Harbor','SEAMS extended its reach to Southeast Africa, successfully completing Corrosion Protection to Quay Structures at Port Louis Harbor, Mauritius. This marked SEAMS\' entry into African maritime infrastructure.'],
            ['2019','Saudi Arabia - Sheet Pile Repairs, Jizan','SEAMS partnered with Bahri Logistics for underwater repairs and inspection of sheet piles at Jizan, Saudi Arabia, completing the project within less than one month.'],
            ['2019','Somaliland - General Diving Services','SEAMS successfully executed Provision of General Diving Services in Somaliland, North East Africa - navigating complex logistics, regulatory environments, and security challenges.'],
            ['2020','5-Year Diving Contract - Mesaieed & Ras Laffan Ports','SEAMS was awarded a 5-year project for Diving Services for Mesaieed and Ras Laffan Ports. This contract has since been extended to Year 2026, with provision for optional extension through Year 2027.'],
            ['2023','Continued Growth & New Contracts','SEAMS continued its expansion with new project awards across the Middle East region, reinforcing its position as a trusted partner for major oil and gas operators and energy companies.'],
            ['2024','Global Presence Across 8+ Countries','With operations spanning Qatar, Bahrain, Saudi Arabia, Mauritius, Somaliland, and the UK, SEAMS has grown into a globally recognized marine and offshore services company.'],
          ];
          foreach ($history as $i => [$year,$title,$desc]):
            $isLeft = $i % 2 === 0;
          ?>
            <div class="relative flex flex-col sm:flex-row gap-4 sm:gap-0 <?= $isLeft ? 'sm:flex-row-reverse' : '' ?>">
              <!-- Year circle on center -->
              <div class="hidden sm:flex absolute left-1/2 top-6 -translate-x-1/2 w-12 h-12 bg-[#1B6CA8] rounded-full items-center justify-center z-10 shadow-lg shadow-[#1B6CA8]/30">
                <span class="text-white text-[10px] font-black"><?= $year ?></span>
              </div>

              <div class="sm:w-1/2 <?= $isLeft ? 'sm:pr-16' : 'sm:pl-16' ?>">
                <!-- Mobile year badge -->
                <div class="sm:hidden flex items-center gap-3 mb-3">
                  <div class="w-8 h-8 bg-[#1B6CA8] rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-[9px] font-black"><?= $year ?></span>
                  </div>
                </div>
                <div class="bg-[#0D1F3C] border border-white/10 rounded-xl p-6 hover:border-[#1B6CA8]/50 transition-colors">
                  <span class="text-[#60A5FA] text-xs font-bold tracking-widest uppercase mb-2 block"><?= $year ?></span>
                  <h3 class="text-white font-bold text-sm sm:text-base mb-3 leading-tight"><?= htmlspecialchars($title) ?></h3>
                  <p class="text-gray-400 text-xs sm:text-sm leading-relaxed"><?= htmlspecialchars($desc) ?></p>
                </div>
              </div>
              <div class="hidden sm:block sm:w-1/2"></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Certifications -->
  <section id="certifications" class="bg-gray-50 py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-14">
        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-[#1B6CA8] bg-[#1B6CA8]/10 px-3 py-1 rounded-full mb-3">Quality &amp; Compliance</span>
        <h2 class="text-3xl sm:text-4xl font-bold text-[#0A1628] mb-4">Certifications &amp; Standards</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">SEAMS operates to the highest international standards, demonstrating our commitment to quality, safety, and environmental responsibility.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $certs = [
          ['ISO 9001:2015','Quality Management','Systematic approach to managing quality across all operations and continuous improvement processes.'],
          ['ISO 14001:2015','Environmental Management','Environmental Management System ensuring our commitment to minimizing environmental impact.'],
          ['ISO 31000:2018','Risk Management','Risk Management System certification providing guidelines and principles for managing risk across all business activities.'],
          ['ISO 45001:2018','Occupational Health & Safety','Occupational Health & Safety Management System ensuring the highest safety standards for all personnel.'],
          ['IMCA','Marine Contractors Association','International Marine Contractors Association member - adhering to the highest standards for marine diving and offshore operations.'],
          ['IACS-ABS','Classification Society','International Association of Classification Societies - American Bureau of Shipping accreditation.'],
          ['IACS-DNV','Classification Society','International Association of Classification Societies - Det Norske Veritas classification and certification.'],
          ['Workboat Association','Industry Membership','Member of the Workboat Association, adhering to industry standards for workboat operations and safety.'],
        ];
        foreach ($certs as [$name,$cat,$desc]): ?>
          <div class="bg-white rounded-xl border border-gray-200 p-6 hover:border-[#1B6CA8]/40 hover:shadow-lg transition-all group">
            <div class="w-12 h-12 bg-gradient-to-br from-[#1B6CA8] to-[#0A2744] rounded-lg flex items-center justify-center mb-4 group-hover:scale-105 transition-transform">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
              </svg>
            </div>
            <div class="text-[#1B6CA8] text-xs font-bold tracking-wider uppercase mb-1"><?= $cat ?></div>
            <h3 class="text-[#0A1628] font-bold text-lg mb-3"><?= $name ?></h3>
            <p class="text-gray-500 text-sm leading-relaxed"><?= $desc ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
