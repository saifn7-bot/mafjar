<?php
/**
 * Renders the PageHero matching the React PageHero component.
 * Call: renderPageHero(['label'=>'...','title'=>'...','subtitle'=>'...','breadcrumb'=>'...','bgImage'=>'...'])
 */
function renderPageHero(array $props): void {
  $label      = $props['label']      ?? '';
  $title      = $props['title']      ?? '';
  $subtitle   = $props['subtitle']   ?? '';
  $breadcrumb = $props['breadcrumb'] ?? '';
  $bgImage    = $props['bgImage']    ?? '';
  ?>
  <div class="relative bg-[#0A1628] pt-36 pb-24 overflow-hidden">

    <?php if ($bgImage): ?>
      <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image:url('<?= htmlspecialchars($bgImage) ?>')"></div>
      <div class="absolute inset-0 bg-[#0A1628]/80"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-[#0A1628]/95 via-[#0A1628]/75 to-[#0A1628]/50"></div>
    <?php else: ?>
      <div class="absolute inset-0 opacity-[0.035]" style="background-image:linear-gradient(#fff 1px,transparent 1px),linear-gradient(90deg,#fff 1px,transparent 1px);background-size:60px 60px"></div>
    <?php endif; ?>

    <!-- Glow accents -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#1B6CA8]/12 rounded-full blur-3xl -translate-y-1/3 translate-x-1/4 pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/3 w-64 h-64 bg-[#60A5FA]/8 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Bottom fade -->
    <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-[#0A1628] to-transparent"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <?php if ($breadcrumb): ?>
        <div class="flex items-center gap-2 text-xs mb-5">
          <span class="text-white/60 font-medium drop-shadow-sm">Home</span>
          <svg class="w-3 h-3 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
          </svg>
          <span class="text-[#60A5FA] font-semibold drop-shadow-sm"><?= htmlspecialchars($breadcrumb) ?></span>
        </div>
      <?php endif; ?>

      <!-- Label pill -->
      <div class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-[#60A5FA] bg-[#60A5FA]/15 border border-[#60A5FA]/30 px-4 py-1.5 rounded-full mb-5">
        <span class="w-1.5 h-1.5 bg-[#60A5FA] rounded-full animate-pulse"></span>
        <?= htmlspecialchars($label) ?>
      </div>

      <!-- Title -->
      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.08] mb-3 tracking-tight drop-shadow-lg">
        <?= htmlspecialchars($title) ?>
      </h1>

      <!-- Accent line -->
      <div class="flex items-center gap-2 mb-5">
        <div class="h-0.5 w-12 bg-[#1B6CA8] rounded-full"></div>
        <div class="h-0.5 w-4 bg-[#60A5FA]/50 rounded-full"></div>
      </div>

      <?php if ($subtitle): ?>
        <p class="text-white/80 text-base sm:text-lg max-w-2xl leading-relaxed drop-shadow-sm"><?= htmlspecialchars($subtitle) ?></p>
      <?php endif; ?>

    </div>
  </div>
  <?php
}
?>
