<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="favicon.png">
  <link rel="shortcut icon" type="image/png" href="favicon.png">
  <title>Fleet & Assets | SEAMS – Seatek Energy & Marine Services</title>
  <meta name="description" content="SEAMS operates a modern fleet of offshore support vessels, dive support boats, and RIBs — certified to international classification standards.">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>body { font-family: 'Inter', sans-serif; } @keyframes pulse{0%,100%{opacity:1}50%{opacity:.5}} .animate-pulse{animation:pulse 2s cubic-bezier(.4,0,.6,1) infinite}</style>
</head>
<body class="antialiased">

<?php include 'includes/header.php'; ?>
<?php include 'includes/page_hero.php'; ?>

<?php renderPageHero([
  'label'      => 'Marine Operations',
  'title'      => 'Fleet & Assets',
  'subtitle'   => 'A modern, certified fleet of offshore support vessels, dive support boats, and RIBs — maintained to international standards.',
  'breadcrumb' => 'Fleet & Assets',
  'bgImage'    => 'services/port-maintenance.png',
]); ?>

<main>

  <!-- Fleet cards -->
  <section class="bg-gray-50 py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12">
        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-[#1B6CA8] bg-[#1B6CA8]/10 px-3 py-1 rounded-full mb-3">Our Vessels</span>
        <h2 class="text-3xl font-bold text-[#0A1628]">Fleet Register</h2>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $vessels = [
          ['HAVANAH','Multi-Purpose Offshore Support Vessel','gb',
            'fleet/havanah.png',
            ['IMO No.'=>'9705108','Year Built'=>'2013','LOA'=>'26.48 m','Beam'=>'11 m','Draft'=>'2.93 m','Max Speed'=>'10 Knots','Forward Crane'=>'Heila HLRM 240/4SL – 25T @ 7.5m','Aft Crane'=>'Heila HLRM 140/3SL – 10T @ 12.17m','Towing Winch'=>'50T','Gross Tonnage'=>'163.12','Safe Manning'=>'3 persons','Engine Power'=>'2,088 kW','Class'=>'BV – 1+ Hull & Mach','Operations'=>'Mesaieed Port, Qatar'],
          ],
          ['PANHALA','Dive Support Boat','qa',
            'fleet/panhala.png',
            ['Reg. No.'=>'18074','Year Built'=>'2021','LOA'=>'14.4 m','Beam'=>'5.26 m','Draft'=>'0.7 m','Max Speed'=>'20 Knots','Service Speed'=>'18 Knots','Capacity'=>'10 Persons','Gross Tonnage'=>'31 ton','Engine Power'=>'752 HP','Class'=>'DNV – 1A HSLC R3 (Dive Boat)','Operations'=>'Mesaieed Port, Qatar'],
          ],
          ['TORNA','Dive Support Boat','qa',
            'fleet/torna.png',
            ['Reg. No.'=>'19395','Year Built'=>'2021','LOA'=>'14.4 m','Beam'=>'5.26 m','Draft'=>'0.7 m','Max Speed'=>'20 Knots','Service Speed'=>'18 Knots','Capacity'=>'10 Persons','Gross Tonnage'=>'31 ton','Engine Power'=>'752 HP','Class'=>'DNV – 1A HSLC R3 (Dive Boat)','Operations'=>'Ras Laffan Port, Qatar'],
          ],
          ['SEAMS - SALHER',null,'qa',
            'assets/rib.png',
            ['Length OA'=>'8.00 m','Breadth (MLD.)'=>'2.40 m','Depth (MLD.)'=>'1.10 m','Draught'=>'0.50 m','Speed'=>'10 Knots @ 85% MCR','Complement'=>'6 (Including 1 - Boat Pilot)','Displacement'=>'Approx. 3.30 tons','Deck Area'=>'Approx. 6.90 M²'],
          ],
        ];
        foreach ($vessels as $idx => [$name, $type, $flagCode, $img, $specs]): ?>
          <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:border-[#1B6CA8]/30 hover:shadow-xl hover:shadow-[#1B6CA8]/8 transition-all group flex flex-col">
            <div class="h-48 relative overflow-hidden bg-gradient-to-br from-[#0A1628] to-[#0D2B4F]">
              <?php if (file_exists(__DIR__.'/'.$img)): ?>
                <img src="<?= $img ?>" alt="<?= $name ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
              <?php endif; ?>
              <div class="absolute inset-0 bg-gradient-to-t from-[#0A1628]/90 via-[#0A1628]/30 to-transparent"></div>
              <div class="absolute bottom-0 left-0 right-0 p-4">
                <div class="text-white font-black text-xl tracking-wide leading-tight drop-shadow-lg"><?= $name ?></div>
                <?php if ($type): ?>
                  <div class="text-[#60A5FA] text-xs mt-0.5 drop-shadow"><?= $type ?></div>
                <?php endif; ?>
              </div>
              <div class="absolute top-3 left-3">
                <img src="https://flagcdn.com/w40/<?= $flagCode ?>.png" alt="flag" class="w-8 h-5 rounded-sm object-cover shadow-md">
              </div>
            </div>
            <div class="p-5 flex-1 flex flex-col">
              <div class="flex items-center gap-2 mb-4">
                <img src="https://flagcdn.com/w40/<?= $flagCode ?>.png" alt="flag" class="w-5 h-3.5 rounded-sm object-cover">
                <p class="text-gray-500 text-xs"><?= $type ? $type.' · ' : '' ?><?= $flagCode === 'qa' ? 'Qatar' : 'United Kingdom' ?></p>
              </div>
              <div class="grid grid-cols-2 gap-y-3 gap-x-4 mb-3" id="specs-<?= $idx ?>">
                <?php $si = 0; foreach ($specs as $k => $v): $si++; ?>
                  <div class="<?= $si > 6 ? 'hidden extra-'.$idx : '' ?>">
                    <div class="text-[10px] text-gray-400 uppercase tracking-wide leading-none mb-0.5"><?= htmlspecialchars($k) ?></div>
                    <div class="text-xs font-semibold text-[#0A1628] leading-tight"><?= htmlspecialchars($v) ?></div>
                  </div>
                <?php endforeach; ?>
              </div>
              <?php if (count($specs) > 6): ?>
                <button onclick="toggleSpecs(<?= $idx ?>, <?= count($specs) - 6 ?>)" id="toggle-<?= $idx ?>" class="text-[#1B6CA8] text-xs font-semibold hover:underline text-left">
                  + <?= count($specs) - 6 ?> more specs ↓
                </button>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Assets -->
  <section class="bg-white py-20 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12">
        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-[#1B6CA8] bg-[#1B6CA8]/10 px-3 py-1 rounded-full mb-3">Equipment</span>
        <h2 class="text-3xl font-bold text-[#0A1628]">Asset Inventory</h2>
        <p class="text-gray-600 mt-3 max-w-xl">SEAMS maintains a comprehensive inventory of professional-grade diving and marine equipment, ensuring full operational readiness for any offshore or subsea operation.</p>
      </div>

      <div class="grid lg:grid-cols-2 gap-8 mb-16">
        <div class="bg-white rounded-xl border border-gray-200 p-7">
          <div class="mb-6">
            <h3 class="text-[#0A1628] font-bold text-base">Diving Equipment</h3>
            <p class="text-gray-400 text-xs">IMCA & IACS Compliant</p>
          </div>
          <ul class="space-y-3">
            <?php foreach (['Deck Decompression Chamber','Two-Diver Air Panel with CCTV','Diving Panels on Dive Boats','SCUBA Replacement Package – 2 nos','HP Breathing Air Compressors (Nardi & Buer)','10 ft Diving Station with 3-Diver Air Panel & Built-in Bottle Air Storage Bank','Diving Machinery Container (20 ft)','Three-Diver Mixed Gas Panel','Diving Helmets','Remote Operated Vehicle (ROV)','LP Compressors','Diving Umbilicals – 4 Element & 3 Element','40,000 PSI HP Water Jet','Subsea Rigging / Construction Equipment','Hanging Platform with Counterweight'] as $item): ?>
              <li class="flex items-start gap-3 text-sm text-gray-700">
                <svg class="w-4 h-4 text-[#1B6CA8] flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <?= htmlspecialchars($item) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="space-y-6">
          <div class="bg-white rounded-xl border border-gray-200 p-7">
            <div class="mb-6">
              <h3 class="text-[#0A1628] font-bold text-base">Mechanical & Power Equipment</h3>
              <p class="text-gray-400 text-xs">Offshore Grade</p>
            </div>
            <ul class="space-y-3">
              <?php foreach (['Underwater Cavit Cleaner','100 KVA Generator – 1 No','500A Welding Generators (Diesel Driven) – 2 nos','Air Compressor (Electric Driven) – 1 No','Launch and Recovery System – 2 nos'] as $item): ?>
                <li class="flex items-start gap-3 text-sm text-gray-700">
                  <svg class="w-4 h-4 text-[#475569] flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                  <?= htmlspecialchars($item) ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="bg-[#0A1628] rounded-xl p-7 text-white">
            <h4 class="font-bold text-lg mb-2">Full Operational Capability</h4>
            <p class="text-gray-400 text-sm leading-relaxed">SEAMS maintains and regularly updates its equipment inventory to meet evolving project demands. All diving equipment is maintained to IMCA and IACS standards with regular third-party inspection and certification.</p>
          </div>
        </div>
      </div>

      <!-- Asset Photo Gallery -->
      <?php
      $photos = [];
      $labels = ['SCUBA Replacement Package','HP Breathing Air Compressor','Diving Station','DDC Chamber','Diving Umbilicals','Subsea Rigging','HP Water Jet','ROV','Launch & Recovery System','Welding Generator'];
      $files = array_merge(
        glob(__DIR__.'/assets-img/*.jpg')  ?: [],
        glob(__DIR__.'/assets-img/*.jpeg') ?: [],
        glob(__DIR__.'/assets-img/*.png')  ?: [],
        glob(__DIR__.'/assets-img/*.webp') ?: []
      );
      sort($files);
      foreach ($files as $i => $f):
        $photos[] = ['src'=>'assets-img/'.basename($f),'label'=>$labels[$i] ?? 'Equipment'];
      endforeach;
      ?>
      <?php if ($photos): ?>
        <div>
          <h3 class="text-lg font-bold text-[#0A1628] mb-6 flex items-center gap-3">
            <span class="inline-block w-8 h-px bg-[#1B6CA8]"></span>Equipment Gallery
          </h3>
          <div class="columns-2 sm:columns-3 lg:columns-4 xl:columns-5 gap-3 space-y-3">
            <?php foreach ($photos as $photo): ?>
              <div class="break-inside-avoid rounded-xl overflow-hidden border border-gray-200 hover:border-[#1B6CA8]/40 hover:shadow-lg transition-all group relative">
                <img src="<?= $photo['src'] ?>" alt="<?= htmlspecialchars($photo['label']) ?>" class="w-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-[#0A1628]/80 to-transparent px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                  <p class="text-white text-[10px] font-semibold leading-tight"><?= htmlspecialchars($photo['label']) ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>

<script>
function toggleSpecs(idx, extra) {
  const items = document.querySelectorAll('.extra-' + idx);
  const btn = document.getElementById('toggle-' + idx);
  const hidden = items[0] && items[0].classList.contains('hidden');
  items.forEach(el => el.classList.toggle('hidden', !hidden));
  btn.textContent = hidden ? 'Show less ↑' : '+ ' + extra + ' more specs ↓';
}
</script>
</body>
</html>
