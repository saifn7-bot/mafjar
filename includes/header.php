<?php
$current = basename($_SERVER['PHP_SELF'], '.php');
$isServices = in_array($current, ['services','services-port','services-subsea']);
?>
<header class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 shadow-sm transition-shadow duration-300" id="site-header">
  <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16 lg:h-20">

      <!-- Logo -->
      <a href="index.php" class="flex items-center flex-shrink-0">
        <img src="assets/seams-logo.png" alt="SEATEK Energy and Marine Services" class="h-12 lg:h-16 w-auto object-contain">
      </a>

      <!-- Desktop Nav -->
      <div class="hidden lg:flex items-center gap-1">

        <!-- Home -->
        <a href="index.php" class="relative px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-200 <?= $current === 'index' ? 'text-[#1B6CA8] bg-[#1B6CA8]/8' : 'text-gray-600 hover:text-[#0A1628] hover:bg-gray-100' ?>">
          Home
          <?php if ($current === 'index'): ?>
            <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-4 h-0.5 bg-[#1B6CA8] rounded-full"></span>
          <?php endif; ?>
        </a>

        <!-- About -->
        <a href="about.php" class="relative px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-200 <?= $current === 'about' ? 'text-[#1B6CA8] bg-[#1B6CA8]/8' : 'text-gray-600 hover:text-[#0A1628] hover:bg-gray-100' ?>">
          About
          <?php if ($current === 'about'): ?>
            <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-4 h-0.5 bg-[#1B6CA8] rounded-full"></span>
          <?php endif; ?>
        </a>

        <!-- Services dropdown -->
        <div class="relative" id="services-dropdown">
          <button id="services-btn"
            class="relative flex items-center gap-1 px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-200 <?= $isServices ? 'text-[#1B6CA8] bg-[#1B6CA8]/8' : 'text-gray-600 hover:text-[#0A1628] hover:bg-gray-100' ?>">
            Services
            <svg id="services-chevron" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
            </svg>
            <?php if ($isServices): ?>
              <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-4 h-0.5 bg-[#1B6CA8] rounded-full"></span>
            <?php endif; ?>
          </button>

          <!-- Dropdown panel -->
          <div id="services-panel" class="hidden absolute top-full left-1/2 -translate-x-1/2 mt-2 w-[580px] bg-white rounded-2xl shadow-2xl shadow-gray-200/80 border border-gray-100 p-5 z-50">
            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-white border-l border-t border-gray-100 rotate-45"></div>
            <p class="text-[10px] font-bold tracking-[0.15em] uppercase text-gray-400 mb-3 pl-1">Our Services</p>
            <div class="grid grid-cols-2 gap-2">
               <a href="services-subsea.php" class="group flex items-start gap-3 p-3 rounded-xl hover:bg-[#1B6CA8]/5 border border-transparent hover:border-[#1B6CA8]/10 transition-all duration-150">
                <div class="min-w-0">
                  <div class="text-[#0A1628] font-semibold text-xs leading-snug group-hover:text-[#1B6CA8] transition-colors">Comprehensive Subsea Solutions for Offshore Energy Sector</div>
                  <div class="text-gray-400 text-[11px] leading-snug mt-0.5">Offshore Construction Support & more</div>
                </div>
              </a>
			  
			  <a href="services-port.php" class="group flex items-start gap-3 p-3 rounded-xl hover:bg-[#1B6CA8]/5 border border-transparent hover:border-[#1B6CA8]/10 transition-all duration-150">
                <div class="min-w-0">
                  <div class="text-[#0A1628] font-semibold text-xs leading-snug group-hover:text-[#1B6CA8] transition-colors">Port Maintenance & Marine Support Services</div>
                  <div class="text-gray-400 text-[11px] leading-snug mt-0.5">Single Point Mooring Maintenance Work & more</div>
                </div>
              </a>
             
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100">
              <a href="services.php" class="flex items-center justify-center gap-2 text-[#1B6CA8] text-xs font-bold hover:gap-3 transition-all">
                View all services
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
              </a>
            </div>
          </div>
        </div>

        <!-- Fleet & Assets -->
        <a href="fleet.php" class="relative px-4 py-2 text-sm font-semibold rounded-lg transition-all duration-200 <?= $current === 'fleet' ? 'text-[#1B6CA8] bg-[#1B6CA8]/8' : 'text-gray-600 hover:text-[#0A1628] hover:bg-gray-100' ?>">
          Fleet & Assets
          <?php if ($current === 'fleet'): ?>
            <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-4 h-0.5 bg-[#1B6CA8] rounded-full"></span>
          <?php endif; ?>
        </a>

      </div>

      <!-- CTA + Mobile toggle -->
      <div class="flex items-center gap-3">
        <a href="contact.php" class="hidden sm:block bg-[#1B6CA8] hover:bg-[#1557A0] text-white text-sm font-bold px-5 py-2.5 rounded-lg transition-all duration-200 shadow-sm hover:shadow-md hover:shadow-[#1B6CA8]/25">
          Contact Us
        </a>
        <button id="mobile-btn" class="lg:hidden p-2 text-gray-600 hover:text-[#0A1628] rounded-lg hover:bg-gray-100 transition-colors">
          <svg id="icon-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg id="icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-gray-100 pb-4">
      <a href="index.php" class="block px-4 py-3 text-sm font-semibold transition-colors <?= $current === 'index' ? 'text-[#1B6CA8] bg-[#1B6CA8]/5 border-l-2 border-[#1B6CA8]' : 'text-gray-600 hover:text-[#0A1628] hover:bg-gray-50' ?>">Home</a>
      <a href="about.php" class="block px-4 py-3 text-sm font-semibold transition-colors <?= $current === 'about' ? 'text-[#1B6CA8] bg-[#1B6CA8]/5 border-l-2 border-[#1B6CA8]' : 'text-gray-600 hover:text-[#0A1628] hover:bg-gray-50' ?>">About</a>

      <button id="mobile-services-btn" class="flex items-center justify-between w-full px-4 py-3 text-sm font-semibold transition-colors <?= $isServices ? 'text-[#1B6CA8] bg-[#1B6CA8]/5 border-l-2 border-[#1B6CA8]' : 'text-gray-600 hover:text-[#0A1628] hover:bg-gray-50' ?>">
        Services
        <svg id="mobile-services-chevron" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>
      <div id="mobile-services-sub" class="hidden bg-gray-50 border-l-2 border-[#1B6CA8]/20 ml-4">
        <a href="services-port.php" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-600 hover:text-[#1B6CA8] hover:bg-[#1B6CA8]/5 transition-colors">Port Maintenance & Marine Support</a>
        <a href="services-subsea.php" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-600 hover:text-[#1B6CA8] hover:bg-[#1B6CA8]/5 transition-colors">Comprehensive Subsea Solutions</a>
      </div>

      <a href="fleet.php" class="block px-4 py-3 text-sm font-semibold transition-colors <?= $current === 'fleet' ? 'text-[#1B6CA8] bg-[#1B6CA8]/5 border-l-2 border-[#1B6CA8]' : 'text-gray-600 hover:text-[#0A1628] hover:bg-gray-50' ?>">Fleet & Assets</a>

      <div class="px-4 pt-3">
        <a href="contact.php" class="block w-full bg-[#1B6CA8] text-white text-sm font-bold py-3 rounded-lg text-center shadow-sm">Contact Us</a>
      </div>
    </div>
  </nav>
</header>

<script>
  // Mobile menu
  const mobileBtn = document.getElementById('mobile-btn');
  const mobileMenu = document.getElementById('mobile-menu');
  const iconOpen = document.getElementById('icon-open');
  const iconClose = document.getElementById('icon-close');
  mobileBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
    iconOpen.classList.toggle('hidden');
    iconClose.classList.toggle('hidden');
  });

  // Mobile services accordion
  const mobileServicesBtn = document.getElementById('mobile-services-btn');
  const mobileServicesSub = document.getElementById('mobile-services-sub');
  const mobileServicesChevron = document.getElementById('mobile-services-chevron');
  mobileServicesBtn.addEventListener('click', () => {
    mobileServicesSub.classList.toggle('hidden');
    mobileServicesChevron.classList.toggle('rotate-180');
  });

  // Desktop services dropdown
  const servicesBtn = document.getElementById('services-btn');
  const servicesPanel = document.getElementById('services-panel');
  const servicesChevron = document.getElementById('services-chevron');
  const servicesDropdown = document.getElementById('services-dropdown');

  servicesBtn.addEventListener('mouseenter', () => {
    servicesPanel.classList.remove('hidden');
    servicesChevron.classList.add('rotate-180');
  });
  servicesDropdown.addEventListener('mouseleave', () => {
    servicesPanel.classList.add('hidden');
    servicesChevron.classList.remove('rotate-180');
  });
  servicesBtn.addEventListener('click', () => {
    servicesPanel.classList.toggle('hidden');
    servicesChevron.classList.toggle('rotate-180');
  });

  // Scroll shadow
  window.addEventListener('scroll', () => {
    document.getElementById('site-header').classList.toggle('shadow-md', window.scrollY > 50);
  }, { passive: true });

  // Click outside to close
  document.addEventListener('mousedown', (e) => {
    if (!servicesDropdown.contains(e.target)) {
      servicesPanel.classList.add('hidden');
      servicesChevron.classList.remove('rotate-180');
    }
  });
</script>
