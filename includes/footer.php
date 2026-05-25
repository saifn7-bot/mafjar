<footer class="bg-[#060D1A] text-gray-300">

  <!-- Blue gradient top bar -->
  <div class="h-1 bg-gradient-to-r from-[#1B6CA8] via-[#60A5FA] to-[#1B6CA8]"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

      <!-- Brand -->
      <div class="lg:col-span-2">
        <!-- Logo on white card so original colors show -->
        <a href="index.php" class="inline-block bg-white rounded-xl px-4 py-3 mb-5 shadow-sm hover:shadow-md transition-shadow">
          <img src="assets/seams-logo.png" alt="SEATEK Energy and Marine Services" class="h-14 w-auto object-contain">
        </a>
        <p class="text-gray-400 text-sm leading-relaxed max-w-xs mb-5">
          Pioneer in execution of offshore and marine projects. Certified to ISO 9001:2015, ISO 14001:2015, and ISO 45001:2018 — delivering excellence in safety, quality, and environmental stewardship.
        </p>
        <div class="flex flex-col gap-2 text-sm">
          <a href="mailto:info@seatekenergy.com" class="flex items-center gap-2 text-gray-400 hover:text-[#60A5FA] transition-colors group">
            <span class="w-6 h-6 rounded-md bg-white/5 flex items-center justify-center group-hover:bg-[#1B6CA8]/20 transition-colors flex-shrink-0">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </span>
            info@seatekenergy.com
          </a>
          <a href="https://www.seatekenergy.com" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-gray-400 hover:text-[#60A5FA] transition-colors group">
            <span class="w-6 h-6 rounded-md bg-white/5 flex items-center justify-center group-hover:bg-[#1B6CA8]/20 transition-colors flex-shrink-0">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
            </span>
            www.seatekenergy.com
          </a>
        </div>
      </div>

      <!-- Navigation -->
      <div>
        <h4 class="text-white font-bold text-xs mb-5 tracking-widest uppercase border-b border-white/10 pb-2">Navigation</h4>
        <ul class="space-y-2.5">
          <?php foreach ([['Home','index.php'],['About','about.php'],['Services','services.php'],['Fleet &amp; Assets','fleet.php'],['Contact','contact.php']] as [$label,$href]): ?>
            <li>
              <a href="<?= $href ?>" class="flex items-center gap-2 text-gray-400 hover:text-white text-sm transition-colors group">
                <span class="w-1 h-1 bg-[#1B6CA8] rounded-full group-hover:bg-[#60A5FA] transition-colors flex-shrink-0"></span>
                <?= $label ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Offices -->
      <div>
        <h4 class="text-white font-bold text-xs mb-5 tracking-widest uppercase border-b border-white/10 pb-2">Offices</h4>

        <!-- Qatar -->
        <div class="mb-5">
          <div class="flex items-center gap-2 mb-1.5">
            <img src="https://flagcdn.com/w40/qa.png" alt="Qatar" class="w-6 h-4 rounded-sm object-cover flex-shrink-0">
            <span class="text-white font-semibold text-sm">Qatar</span>
          </div>
          <p class="text-gray-500 text-xs leading-relaxed mb-1.5">Office No. 305, New Mesaieed Souq, Mesaieed Industrial City, Qatar</p>
          <div class="text-gray-400 text-xs">Pradnesh Prakash Gaikar</div>
          <a href="tel:+97444566911" class="text-gray-500 text-xs hover:text-[#60A5FA] transition-colors">+974 4456 6911</a>
        </div>

        <!-- UK -->
        <div>
          <div class="flex items-center gap-2 mb-1.5">
            <img src="https://flagcdn.com/w40/gb.png" alt="United Kingdom" class="w-6 h-4 rounded-sm object-cover flex-shrink-0">
            <span class="text-white font-semibold text-sm">United Kingdom</span>
          </div>
          <p class="text-gray-500 text-xs leading-relaxed mb-1.5">The Pinnacle, 170 Midsummer Blvd, Milton Keynes, MK9 1BP</p>
          <div class="text-gray-400 text-xs">Christian Kumar</div>
          <a href="tel:+443301130311" class="text-gray-500 text-xs hover:text-[#60A5FA] transition-colors">+44 3301 130311</a>
        </div>
      </div>

    </div>

    <!-- Certifications strip -->
    <div class="border-t border-white/8 pt-6 mb-6">
      <p class="text-gray-600 text-[10px] uppercase tracking-widest mb-3 font-medium">Certifications &amp; Memberships</p>
      <div class="flex flex-wrap gap-2">
        <?php foreach (['ISO 9001:2015','ISO 14001:2015','ISO 31000:2018','ISO 45001:2018','IMCA','IACS-ABS','IACS-DNV','Workboat Association'] as $cert): ?>
          <span class="inline-flex items-center gap-1.5 border border-gray-700/80 bg-white/3 px-3 py-1 rounded-full text-xs text-gray-500 hover:border-[#1B6CA8]/40 hover:text-gray-300 transition-colors">
            <span class="w-1 h-1 bg-[#1B6CA8]/60 rounded-full"></span>
            <?= $cert ?>
          </span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="border-t border-white/8 pt-6 flex flex-col sm:flex-row justify-between items-center gap-3">
      <p class="text-gray-600 text-xs">&copy; <?= date('Y') ?> SEATEK ENERGY AND MARINE SERVICES. All rights reserved.</p>
      <p class="text-gray-700 text-xs tracking-wide">SEAMS – Offshore &amp; Marine Excellence</p>
    </div>
  </div>

</footer>
