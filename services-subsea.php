<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="favicon.png">
  <link rel="shortcut icon" type="image/png" href="favicon.png">
  <title>Comprehensive Subsea Solutions | SEAMS</title>
  <meta name="description" content="SEAMS delivers full-spectrum subsea and offshore engineering services — offshore construction, SPM maintenance, pipeline support, underwater NDT, vessel inspection.">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>body{font-family:'Inter',sans-serif}</style>
</head>
<body class="antialiased">

<?php include 'includes/header.php'; ?>

<?php
$serviceTitle = 'Comprehensive Subsea Solutions for Offshore Energy Sector';
$serviceDesc  = 'Full-spectrum subsea and offshore engineering services executed to IMCA and IACS standards. From offshore construction and SPM maintenance to pipeline support, vessel inspection, underwater NDT, and civil works - SEAMS delivers mission-critical subsea solutions across the region.';
$serviceImg   = 'services/diving.png';
$subs = [
  ['Offshore Construction Support',['Pre-Engineering Survey for Platform / Jacket Installation & Modification','Riser & Clamp Installation','Conductor Clamp & J-Tube Installation','Subsea Spool Piece Installation','Barge Bumpers & Boat Landing Installation','Riser Protectors Installation','As-Built & Post-Construction Surveys','Marine Growth Removal & Inspection','Anode Installations on Offshore Structures']],
  ['Single Point Mooring Maintenance Work',['Installation of SPM Hoses - Subsea & Floating','SBM / SPM Chains Inspections','Subsea PLEM Change-out','MGR / NDT & Class Survey of Buoy and Chains']],
  ['Subsea Pipeline Support Work',['Route Survey for Pipeline','Free Span Correction Using Underwater Grouting','Damage Assessment & Clamp / Connector Installation','Decommissioning of Pipeline','Installation of Cathodic Protection on Pipeline','Assistance in Pipeline Laying & Trenching']],
  ['Underwater Non-Destructive Testing (NDT)',['Magnetic Particle Inspection (MPI) for Welds on Platforms / Jackets / Jack-up Rigs','Cathodic Protection on Offshore Structures','Thickness Gauging on Offshore Structures','UWILDD Survey of Jack-Up Rigs (ABS, DNV, Lloyds, BV, IRS, NKK)','Underwater Visual Inspection of Rigs / Vessels','Flooded Member Detection']],
  ['Vessel Inspection',['Vessel / Barge Inspection for Propeller Clearing','Hull Cleaning & Propeller Polishing','Sea Chest Cleaning & Video Recording','Underwater Welding & Patching','Recovery of Fallen Cargo','Class Survey of Vessel and Barge']],
  ['Civil Construction Works',['Underwater Block Placing for Breakwater / Jetty Construction','Seabed Leveling & Underwater Grouting','Underwater Geo-Textile Installation','Underwater Video Recording','Underwater Control Blasting','Underwater Cutting & Welding Works','Third-Party Inspection Survey & Reporting']],
];
?>

<main class="pt-16 lg:pt-20">

  <!-- Hero banner with image -->
  <div class="relative h-72 lg:h-80 overflow-hidden">
    <img src="<?= $serviceImg ?>" alt="<?= htmlspecialchars($serviceTitle) ?>" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-r from-[#0A1628]/85 via-[#0A1628]/60 to-[#0A1628]/20"></div>
    <div class="absolute inset-0 flex flex-col justify-end px-6 sm:px-10 lg:px-16 pb-10 max-w-7xl mx-auto">
      <nav class="flex items-center gap-2 text-xs text-white/50 mb-4 font-medium">
        <a href="index.php" class="hover:text-white transition-colors">Home</a>
        <span>/</span>
        <a href="services.php" class="hover:text-white transition-colors">Services</a>
        <span>/</span>
        <span class="text-white/80"><?= htmlspecialchars($serviceTitle) ?></span>
      </nav>
      <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white leading-tight max-w-2xl"><?= htmlspecialchars($serviceTitle) ?></h1>
    </div>
  </div>

  <!-- Description -->
  <section class="bg-white border-b border-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-16">
      <p class="text-gray-600 text-base leading-relaxed max-w-3xl"><?= htmlspecialchars($serviceDesc) ?></p>
    </div>
  </section>

  <!-- Sub-services: vertical tabs + content panel -->
  <section class="bg-gray-50 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <div class="mb-8">
        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Sub-Services (<?= count($subs) ?>)</span>
      </div>

      <div class="flex flex-col lg:flex-row gap-6">

        <!-- Left: tab list -->
        <div class="lg:w-72 flex-shrink-0">
          <nav class="flex flex-col gap-1.5">
            <?php foreach ($subs as $idx => [$title, $items]): ?>
              <button onclick="showTab(<?= $idx ?>)" data-tab="<?= $idx ?>"
                class="tab-btn flex items-center gap-3 w-full text-left px-4 py-3.5 rounded-xl border transition-all duration-150 text-sm font-semibold <?= $idx === 0 ? 'bg-[#1B6CA8] text-white border-[#1B6CA8] shadow-md shadow-[#1B6CA8]/20 active' : 'bg-white text-[#0A1628] border-gray-200 hover:border-[#1B6CA8]/30 hover:bg-[#1B6CA8]/5 hover:text-[#1B6CA8]' ?>">
                <span class="leading-snug"><?= htmlspecialchars($title) ?></span>
                <svg class="tab-arrow w-4 h-4 ml-auto flex-shrink-0 opacity-70 <?= $idx === 0 ? '' : 'hidden' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
              </button>
            <?php endforeach; ?>
          </nav>
        </div>

        <!-- Right: tab content panels -->
        <div class="flex-1 min-w-0">
          <?php foreach ($subs as $idx => [$title, $items]): ?>
            <div class="tab-panel <?= $idx === 0 ? '' : 'hidden' ?>" data-panel="<?= $idx ?>">
              <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 lg:p-8">
                <div class="flex items-center gap-3 mb-6 pb-5 border-b border-gray-100">
                  <div>
                    <h2 class="text-lg font-black text-[#0A1628] leading-snug"><?= htmlspecialchars($title) ?></h2>
                    <p class="text-xs text-gray-400 mt-0.5"><?= count($items) ?> scope items</p>
                  </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                  <?php foreach ($items as $item): ?>
                    <div class="flex items-start gap-3 bg-gray-50 rounded-xl px-4 py-3 border border-gray-100">
                      <svg class="w-4 h-4 text-[#1B6CA8] flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                      </svg>
                      <span class="text-sm text-gray-700 leading-snug"><?= htmlspecialchars($item) ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

      </div>

      <!-- Back link -->
      <div class="mt-10">
        <a href="services.php" class="inline-flex items-center gap-2 text-[#1B6CA8] text-sm font-bold hover:gap-3 transition-all">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
          </svg>
          Back to all services
        </a>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>

<script>
function showTab(idx) {
  document.querySelectorAll('.tab-btn').forEach(btn => {
    const isActive = parseInt(btn.dataset.tab) === idx;
    if (isActive) {
      btn.className = 'tab-btn flex items-center gap-3 w-full text-left px-4 py-3.5 rounded-xl border transition-all duration-150 text-sm font-semibold bg-[#1B6CA8] text-white border-[#1B6CA8] shadow-md shadow-[#1B6CA8]/20 active';
    } else {
      btn.className = 'tab-btn flex items-center gap-3 w-full text-left px-4 py-3.5 rounded-xl border transition-all duration-150 text-sm font-semibold bg-white text-[#0A1628] border-gray-200 hover:border-[#1B6CA8]/30 hover:bg-[#1B6CA8]/5 hover:text-[#1B6CA8]';
    }
    const arrow = btn.querySelector('.tab-arrow');
    if (arrow) arrow.classList.toggle('hidden', !isActive);
  });
  document.querySelectorAll('.tab-panel').forEach(p => {
    p.classList.toggle('hidden', parseInt(p.dataset.panel) !== idx);
  });
}
</script>
</body>
</html>
