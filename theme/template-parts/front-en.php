    <!-- ============================== HERO ============================== -->
    <section id="top" class="home-hero relative overflow-hidden pb-16 pt-[calc(var(--header-h)+2.5rem)] sm:pb-20 lg:pb-28 lg:pt-[calc(var(--header-h)+4rem)]" aria-labelledby="hero-title">
      <div class="grid-bg pointer-events-none absolute inset-0" aria-hidden="true"></div>
      <svg class="pointer-events-none absolute -right-40 top-10 hidden h-[640px] w-[640px] text-brand-600/[0.05] lg:block" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true"><use href="#i-fleur"/></svg>

      <div class="container-site relative grid items-center gap-14 min-[900px]:grid-cols-[1.05fr_1fr] min-[900px]:gap-8 lg:gap-10">
        <div class="max-w-2xl">
          <p class="eyebrow animate__animated animate__fadeInUp">Repair workshop · Paris 6e</p>
          <h1 id="hero-title" class="animate__animated animate__fadeInUp mt-5 font-display font-extrabold leading-[1.02] text-navy-900" style="font-size:clamp(2.5rem,1.6rem + 4vw,4.75rem);animation-delay:.08s">
            Repaired right,<br />
            <span class="relative inline-block text-brand-600">down to the chip.
              <svg class="absolute -bottom-2 left-0 h-3 w-full text-crimson-500" viewBox="0 0 300 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9C60 3 140 2 298 6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            </span>
          </h1>
          <p class="lead animate__animated animate__fadeInUp mt-7 max-w-xl" style="animation-delay:.16s">
            Zafa Tech is the neighbourhood tech workshop on Rue Littré. We diagnose smartphones, laptops, tablets and consoles honestly — then fix them carefully, from a cracked screen to a faulty chip on the logic board.
          </p>
          <div class="animate__animated animate__fadeInUp mt-9 flex flex-col gap-3 xs:flex-row" style="animation-delay:.24s">
            <a href="#booking" class="btn btn-primary">Book a Repair<svg class="icon btn-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
            <a href="#services" class="btn btn-ghost">Explore Services</a>
          </div>
          <ul class="animate__animated animate__fadeIn mt-10 grid gap-3 text-sm font-medium text-navy-900/85 sm:grid-cols-3" style="animation-delay:.4s">
            <li class="flex items-center gap-2"><span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-brand-600 shadow-soft"><svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-eye"/></svg></span>Quote before any work</li>
            <li class="flex items-center gap-2"><span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-brand-600 shadow-soft"><svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-chip"/></svg></span>Board-level repairs</li>
            <li class="flex items-center gap-2"><span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-brand-600 shadow-soft"><svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-pin"/></svg></span>Walk-in shop, Paris 6e</li>
          </ul>
        </div>

        <!-- Hero visual: exploded smartphone with a live diagnostic readout -->
        <div class="hero-stage" aria-hidden="true">
          <div class="hero-glow"></div>

          <!-- logic board layer -->
          <div class="layer layer-board">
            <svg viewBox="0 0 200 300" class="h-full w-full" fill="none">
              <rect x="4" y="4" width="192" height="292" rx="26" stroke="#1D4ED8" stroke-opacity=".35"/>
              <g stroke="#22D3EE" stroke-width="1.6" stroke-linecap="round" stroke-opacity=".75">
                <path class="trace" d="M30 40h50v40h60"/>
                <path class="trace trace-slow" d="M30 120h40l20 20h80"/>
                <path class="trace" d="M100 180v40h60v40"/>
                <path class="trace trace-slow" d="M40 260v-60h40"/>
                <path class="trace" d="M170 60v60"/>
              </g>
              <rect x="80" y="100" width="46" height="46" rx="6" fill="#13306A" stroke="#22D3EE" stroke-opacity=".6"/>
              <rect x="92" y="112" width="22" height="22" rx="3" fill="#1D4ED8"/>
              <rect x="30" y="160" width="38" height="24" rx="4" fill="#13306A" stroke="#557CF2" stroke-opacity=".6"/>
              <rect x="130" y="200" width="40" height="28" rx="4" fill="#13306A" stroke="#557CF2" stroke-opacity=".6"/>
              <rect x="86" y="262" width="30" height="12" rx="6" fill="#D6204E"/>
              <g fill="#8AA8FA" fill-opacity=".8"><circle cx="30" cy="40" r="3"/><circle cx="140" cy="80" r="3"/><circle cx="170" cy="140" r="3"/><circle cx="160" cy="260" r="3"/><circle cx="40" cy="260" r="3"/></g>
            </svg>
          </div>

          <!-- chassis layer -->
          <div class="layer layer-frame"></div>

          <!-- screen layer with diagnostic UI -->
          <div class="layer layer-screen">
            <div class="scan-line"></div>
            <div class="relative flex h-full flex-col font-mono text-[9px] sm:text-[10.5px]">
              <div class="flex items-center justify-between text-white/60">
                <span>ZT·DIAG</span>
                <span class="flex items-center gap-1"><span class="blink h-1.5 w-1.5 rounded-full bg-crimson-400"></span>LIVE</span>
              </div>
              <p class="mt-3 font-display text-[13px] font-bold leading-tight text-white sm:text-[16px]">Device health check</p>
              <ul class="mt-3 space-y-2.5 sm:mt-4">
                <li>
                  <div class="flex justify-between"><span class="text-white/70">Display</span><span class="text-signal">OK</span></div>
                  <div class="mt-1 h-1 rounded-full bg-white/10"><div class="h-full w-full rounded-full bg-signal/80"></div></div>
                </li>
                <li>
                  <div class="flex justify-between"><span class="text-white/70">Battery</span><span class="text-white">Wear</span></div>
                  <div class="mt-1 h-1 rounded-full bg-white/10"><div class="h-full w-[62%] rounded-full bg-brand-400"></div></div>
                </li>
                <li>
                  <div class="flex justify-between"><span class="text-white/70">Charge port</span><span class="text-crimson-400">Fault</span></div>
                  <div class="mt-1 h-1 rounded-full bg-white/10"><div class="h-full w-[28%] rounded-full bg-crimson-400"></div></div>
                </li>
                <li>
                  <div class="flex justify-between"><span class="text-white/70">Logic board</span><span class="text-white/80">Scanning</span></div>
                  <div class="mt-1 h-1 overflow-hidden rounded-full bg-white/10"><div class="h-full w-[45%] rounded-full bg-gradient-to-r from-brand-500 to-signal"></div></div>
                </li>
              </ul>
              <div class="mt-auto rounded-xl border border-white/10 bg-white/5 p-2.5">
                <div class="flex items-center justify-between text-white/60"><span>Next step</span><span>3/4</span></div>
                <p class="mt-1 text-white">Quote → your approval</p>
              </div>
            </div>
          </div>

          <!-- floating readout cards -->
          <div class="float-card float-1 bottom-[4%] left-0 w-[58%] max-w-[250px] sm:bottom-[6%]">
            <div class="flex items-center gap-2.5">
              <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-signal"><svg class="icon h-4 w-4"><use href="#i-diagnose"/></svg></span>
              <div class="min-w-0">
                <p class="text-[11px] font-semibold text-muted">Diagnosis in progress</p>
                <p id="hero-ticker" class="truncate font-mono text-[11.5px] font-semibold text-navy-900 transition-opacity duration-300">Testing charge circuit…</p>
              </div>
            </div>
          </div>

          <div class="float-card float-2 right-0 top-[6%] flex items-center gap-2 sm:right-[2%]">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-crimson-500 text-white"><svg class="icon h-4 w-4"><use href="#i-check"/></svg></span>
            <span class="text-[12px] font-semibold text-navy-900">Clear quote.<br class="sm:hidden" /> <span class="text-muted">No surprises.</span></span>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================== SERVICES ============================== -->
    <section id="services" class="section bg-white" aria-labelledby="services-title">
      <div class="container-site">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
          <div class="max-w-2xl" data-reveal="fadeInUp">
            <p class="eyebrow">What we fix</p>
            <h2 id="services-title" class="h-section mt-4">From everyday fixes to repairs other shops turn away.</h2>
          </div>
          <p class="lead max-w-md" data-reveal="fadeInUp" data-delay="100">Pick a category to start a request, or bring your device to the shop and we'll take a look together.</p>
        </div>

        <ul class="mobile-card-rail mt-10 sm:mt-14 sm:grid sm:grid-cols-2 sm:gap-4 lg:grid-cols-4 lg:gap-5">
          <li class="sm:col-span-2" data-reveal="fadeInUp">
            <article class="service-card bg-gradient-to-br from-white to-brand-50/70">
              <span class="service-icon"><svg class="icon"><use href="#i-phone"/></svg></span>
              <h3 class="text-xl font-bold">Smartphone Repair</h3>
              <p class="mt-2 max-w-md text-muted">Screens, back glass, batteries, charging ports, cameras, speakers and microphones — plus liquid damage and phones that won't turn on.</p>
              <a href="#booking" class="service-link" data-prefill-device="smartphone">Request a repair<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
          <li class="sm:col-span-2" data-reveal="fadeInUp" data-delay="80">
            <article class="service-card bg-gradient-to-br from-white to-brand-50/70">
              <span class="service-icon"><svg class="icon"><use href="#i-laptop"/></svg></span>
              <h3 class="text-xl font-bold">Laptop &amp; MacBook Repair</h3>
              <p class="mt-2 max-w-md text-muted">Displays, keyboards, batteries, DC jacks and hinges, overheating, plus SSD and RAM upgrades to give an older machine new life.</p>
              <a href="#booking" class="service-link" data-prefill-device="laptop">Request a repair<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
          <li data-reveal="fadeInUp">
            <article class="service-card">
              <span class="service-icon"><svg class="icon"><use href="#i-tablet"/></svg></span>
              <h3 class="text-lg font-bold">Tablet Repair</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Cracked glass and digitizers, tired batteries and worn charging connectors.</p>
              <a href="#booking" class="service-link" data-prefill-device="tablet">Request a repair<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
          <li data-reveal="fadeInUp" data-delay="60">
            <article class="service-card">
              <span class="service-icon"><svg class="icon"><use href="#i-desktop"/></svg></span>
              <h3 class="text-lg font-bold">Computer Repair</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Desktop PCs that won't boot, run slow or need a component swap or upgrade.</p>
              <a href="#booking" class="service-link" data-prefill-device="desktop">Request a repair<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
          <li data-reveal="fadeInUp" data-delay="120">
            <article class="service-card">
              <span class="service-icon"><svg class="icon"><use href="#i-gamepad"/></svg></span>
              <h3 class="text-lg font-bold">Game Console Repair</h3>
              <p class="mt-2 text-[0.95rem] text-muted">HDMI and USB ports, disc drives, overheating and controller problems.</p>
              <a href="#booking" class="service-link" data-prefill-device="console">Request a repair<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
          <li data-reveal="fadeInUp" data-delay="180">
            <article class="service-card">
              <span class="service-icon"><svg class="icon"><use href="#i-watch"/></svg></span>
              <h3 class="text-lg font-bold">Smartwatch Repair</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Screen glass, batteries and charging faults on popular smartwatches.</p>
              <a href="#booking" class="service-link" data-prefill-device="smartwatch">Request a repair<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
          <li data-reveal="fadeInUp">
            <article class="service-card">
              <span class="service-icon"><svg class="icon"><use href="#i-database"/></svg></span>
              <h3 class="text-lg font-bold">Data Recovery</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Trying to get photos and files back from damaged phones, drives and computers.</p>
              <a href="#booking" class="service-link" data-prefill-device="data">Request a repair<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
          <li data-reveal="fadeInUp" data-delay="60">
            <article class="service-card">
              <span class="service-icon"><svg class="icon"><use href="#i-solder"/></svg></span>
              <h3 class="text-lg font-bold">Micro-Soldering</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Component-level work on logic boards: connectors, power circuits and traces.</p>
              <a href="#lab" class="service-link">See board-level repair<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
          <li data-reveal="fadeInUp" data-delay="120">
            <article class="service-card">
              <span class="service-icon"><svg class="icon"><use href="#i-diagnose"/></svg></span>
              <h3 class="text-lg font-bold">Software &amp; Diagnostics</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Slowdowns, crashes, OS reinstalls, virus clean-up and setting up new devices.</p>
              <a href="#booking" class="service-link" data-prefill-device="other">Request help<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
          <li data-reveal="fadeInUp" data-delay="180">
            <article class="service-card">
              <span class="service-icon"><svg class="icon"><use href="#i-refresh"/></svg></span>
              <h3 class="text-lg font-bold">Refurbished Devices</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Checked, second-life phones, laptops and tablets — ask what's in stock.</p>
              <a href="#refurbished" class="service-link">Browse refurbished<svg class="icon"><use href="#i-arrow-right"/></svg></a>
            </article>
          </li>
        </ul>
      </div>
    </section>

    <!-- ============================== DEVICE SELECTOR ============================== -->
    <section id="diagnose" class="section overflow-hidden" aria-labelledby="diagnose-title">
      <div class="container-site">
        <div class="mx-auto max-w-2xl text-center" data-reveal="fadeInUp">
          <p class="eyebrow">Quick start</p>
          <h2 id="diagnose-title" class="h-section mt-4">What needs fixing?</h2>
          <p class="lead mt-4">Choose your device, tick the symptoms you've noticed, and we'll carry them straight into your repair request.</p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-[280px_1fr] lg:gap-8" data-reveal="fadeInUp" data-delay="100">
          <div role="tablist" aria-label="Device type" aria-orientation="vertical" id="device-tabs"
               class="-mx-4 flex snap-x snap-mandatory gap-2.5 overflow-x-auto px-4 pb-2 [scrollbar-width:none] sm:-mx-6 sm:px-6 lg:mx-0 lg:flex-col lg:overflow-visible lg:px-0 lg:pb-0">
            <!-- Tabs rendered by js/app.js from the REPAIRS data -->
          </div>

          <div id="device-panel" role="tabpanel" tabindex="0" class="card relative overflow-hidden p-5 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <h3 id="device-panel-title" class="text-2xl font-bold">Smartphone</h3>
              <span class="rounded-full bg-paper px-3 py-1 font-mono text-xs font-medium text-muted">Select all that apply</span>
            </div>
            <p id="device-panel-intro" class="mt-2 text-muted"></p>
            <div id="fault-list" class="mt-6 grid gap-2.5 sm:grid-cols-2"></div>
            <div class="mt-7 flex flex-col gap-4 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
              <p id="fault-summary" class="text-sm font-medium text-muted" aria-live="polite">No symptoms selected yet.</p>
              <div class="flex flex-col gap-2 xs:flex-row">
                <button type="button" id="fault-clear" class="btn btn-ghost min-h-[44px] px-5 text-sm">Clear</button>
                <button type="button" id="fault-continue" class="btn btn-primary min-h-[44px] px-5 text-sm" aria-disabled="true">Continue to booking<svg class="icon btn-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================== BOARD-LEVEL LAB ============================== -->
    <section id="lab" class="on-dark section relative overflow-hidden bg-navy-950 text-white" aria-labelledby="lab-title">
      <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/zafatech-workshop.webp" width="1536" height="864" loading="lazy" decoding="async" alt="" aria-hidden="true" class="lab-photo" />
      <div class="lab-photo-shade" aria-hidden="true"></div>
      <div class="grid-bg-dark pointer-events-none absolute inset-0" aria-hidden="true"></div>
      <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
        <g stroke="#22D3EE" stroke-opacity=".22" stroke-width="1.5" stroke-linecap="round">
          <path class="trace trace-slow" d="M0 120h260l60 60h240"/>
          <path class="trace" d="M1440 200h-300l-50 50H880"/>
          <path class="trace trace-slow" d="M0 640h180l80-80h200"/>
          <path class="trace" d="M1440 700h-220l-60-60h-180"/>
        </g>
        <g fill="#22D3EE" fill-opacity=".35"><circle cx="560" cy="180" r="4"/><circle cx="880" cy="250" r="4"/><circle cx="460" cy="560" r="4"/><circle cx="980" cy="640" r="4"/></g>
      </svg>

      <div class="container-site relative grid items-center gap-14 min-[900px]:grid-cols-2 min-[900px]:gap-12 lg:gap-20">
        <div>
          <p class="eyebrow" data-reveal="fadeInUp">Board-level lab</p>
          <h2 id="lab-title" class="h-section mt-4 !text-white" data-reveal="fadeInUp">When the fix goes deeper than a part swap.</h2>
          <p class="mt-5 max-w-xl text-lg leading-relaxed text-white/70" data-reveal="fadeInUp" data-delay="80">
            Some faults live on the logic board itself — a damaged connector, a failed power chip, corrosion after a spill. That's where micro-soldering comes in: finding the faulty component and repairing it, instead of replacing the whole device.
          </p>

          <ul class="mt-10 grid gap-3 sm:grid-cols-2">
            <li class="flex gap-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4" data-reveal="fadeInUp">
              <svg class="icon mt-0.5 text-signal" aria-hidden="true"><use href="#i-chip"/></svg>
              <div><h3 class="text-base font-semibold !text-white">Motherboard repair</h3><p class="mt-1 text-sm text-white/60">Fault-finding on no-power, boot-loop and no-image boards.</p></div>
            </li>
            <li class="flex gap-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4" data-reveal="fadeInUp" data-delay="60">
              <svg class="icon mt-0.5 text-signal" aria-hidden="true"><use href="#i-solder"/></svg>
              <div><h3 class="text-base font-semibold !text-white">Micro-soldering</h3><p class="mt-1 text-sm text-white/60">Precise component work under magnification.</p></div>
            </li>
            <li class="flex gap-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4" data-reveal="fadeInUp" data-delay="120">
              <svg class="icon mt-0.5 text-signal" aria-hidden="true"><use href="#i-plug"/></svg>
              <div><h3 class="text-base font-semibold !text-white">Connector repair</h3><p class="mt-1 text-sm text-white/60">Charging ports, FPC connectors, HDMI and USB sockets.</p></div>
            </li>
            <li class="flex gap-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4" data-reveal="fadeInUp" data-delay="180">
              <svg class="icon mt-0.5 text-signal" aria-hidden="true"><use href="#i-zap"/></svg>
              <div><h3 class="text-base font-semibold !text-white">Charging IC faults</h3><p class="mt-1 text-sm text-white/60">Devices that won't charge even with a new port or battery.</p></div>
            </li>
            <li class="flex gap-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4" data-reveal="fadeInUp">
              <svg class="icon mt-0.5 text-signal" aria-hidden="true"><use href="#i-droplet"/></svg>
              <div><h3 class="text-base font-semibold !text-white">Liquid damage</h3><p class="mt-1 text-sm text-white/60">Cleaning, corrosion treatment and component repair.</p></div>
            </li>
            <li class="flex gap-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4" data-reveal="fadeInUp" data-delay="60">
              <svg class="icon mt-0.5 text-signal" aria-hidden="true"><use href="#i-database"/></svg>
              <div><h3 class="text-base font-semibold !text-white">Hardware data recovery</h3><p class="mt-1 text-sm text-white/60">Reviving a board long enough to rescue your data.</p></div>
            </li>
          </ul>

          <p class="mt-8 flex items-start gap-2.5 text-sm text-white/60" data-reveal="fadeIn">
            <svg class="icon h-5 w-5 text-crimson-400" aria-hidden="true"><use href="#i-alert"/></svg>
            Not every board can be saved. We'll tell you honestly after diagnosis — before you commit to anything.
          </p>
        </div>

        <!-- Inspection lens visual -->
        <div class="relative mx-auto w-full max-w-[460px]" data-reveal="zoomIn" aria-hidden="true">
          <div class="lens">
            <svg viewBox="0 0 400 400" class="absolute inset-0 h-full w-full" fill="none">
              <g stroke="#557CF2" stroke-opacity=".55" stroke-width="3">
                <path d="M40 120h110l30 30h180"/><path d="M40 280h90l40-40h60"/><path d="M230 240h130"/><path d="M200 40v80"/><path d="M260 360v-60"/>
              </g>
              <g stroke="#22D3EE" stroke-width="3" stroke-linecap="round"><path class="trace" d="M180 150h180"/><path class="trace trace-slow" d="M200 40v80"/></g>
              <rect x="150" y="160" width="100" height="70" rx="6" fill="#0F2757" stroke="#8AA8FA" stroke-opacity=".6" stroke-width="2"/>
              <g fill="#B9CCFE" fill-opacity=".6">
                <rect x="160" y="150" width="8" height="10" rx="1"/><rect x="178" y="150" width="8" height="10" rx="1"/><rect x="196" y="150" width="8" height="10" rx="1"/><rect x="214" y="150" width="8" height="10" rx="1"/><rect x="232" y="150" width="8" height="10" rx="1"/>
                <rect x="160" y="230" width="8" height="10" rx="1"/><rect x="178" y="230" width="8" height="10" rx="1"/><rect x="196" y="230" width="8" height="10" rx="1"/><rect x="214" y="230" width="8" height="10" rx="1"/><rect x="232" y="230" width="8" height="10" rx="1"/>
              </g>
              <rect x="90" y="300" width="26" height="14" rx="2" fill="#D6204E"/><rect x="300" y="90" width="26" height="14" rx="2" fill="#1D4ED8"/><rect x="310" y="280" width="16" height="30" rx="2" fill="#1D4ED8"/>
              <g stroke="#22D3EE" stroke-opacity=".7" stroke-width="1.2"><path d="M200 0v400M0 200h400"/><circle cx="200" cy="200" r="70" stroke-dasharray="4 6"/></g>
            </svg>
          </div>
          <div class="absolute -left-2 top-8 rounded-xl border border-signal/30 bg-navy-900/90 px-3 py-2 font-mono text-[11px] text-signal shadow-glow backdrop-blur sm:-left-6">U2 · power IC<br /><span class="text-white/60">inspecting</span></div>
          <div class="absolute -right-2 bottom-10 rounded-xl border border-crimson-400/40 bg-navy-900/90 px-3 py-2 font-mono text-[11px] text-crimson-400 backdrop-blur sm:-right-6">J1 · charge port<br /><span class="text-white/60">reflow needed</span></div>
        </div>
      </div>
    </section>

    <!-- ============================== WHY ZAFA TECH ============================== -->
    <section id="why" class="section" aria-labelledby="why-title">
      <div class="container-site">
        <div class="grid gap-12 lg:grid-cols-[1fr_1.4fr] lg:gap-16">
          <div class="lg:sticky lg:top-28 lg:self-start">
            <p class="eyebrow" data-reveal="fadeInUp">Why Zafa Tech</p>
            <h2 id="why-title" class="h-section mt-4" data-reveal="fadeInUp">A real shop, real people, and straight answers.</h2>
            <p class="lead mt-5" data-reveal="fadeInUp" data-delay="80">We're a local workshop in the 6th arrondissement — not a call centre. You can walk in, see who's fixing your device and ask questions along the way.</p>
            <figure class="card mt-8 overflow-hidden p-2" data-reveal="fadeInUp" data-delay="120">
              <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/zafatech-storefront.webp" width="470" height="510" loading="lazy" decoding="async"
                   alt="The Zafa Tech shop front on Rue Littré: navy façade with a white sign listing repairs, accessories, photocopying and printing, and a window full of phone accessories."
                   class="aspect-[4/3] w-full rounded-[1.25rem] object-cover object-top" />
              <figcaption class="flex items-center justify-between gap-3 px-3 py-3 text-sm">
                <span class="font-semibold text-navy-900"><?php echo esc_html(zt_mod('zt_address')); ?></span>
                <a class="inline-flex items-center gap-1 font-semibold text-brand-700 hover:underline" href="<?php echo esc_url(zt_map_url()); ?>" target="_blank" rel="noopener">Directions<svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-external"/></svg></a>
              </figcaption>
            </figure>
          </div>

          <ul class="grid gap-4 sm:grid-cols-2">
            <li class="card p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lift" data-reveal="fadeInUp">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-diagnose"/></svg></span>
              <h3 class="text-lg font-bold">Diagnosis first</h3>
              <p class="mt-2 text-[0.95rem] text-muted">We find the actual cause before recommending anything — so you pay for the right repair, not a guess.</p>
            </li>
            <li class="card p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lift" data-reveal="fadeInUp" data-delay="60">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-eye"/></svg></span>
              <h3 class="text-lg font-bold">Transparent quotes</h3>
              <p class="mt-2 text-[0.95rem] text-muted">You get a clear price and explanation up front. Nothing is repaired without your go-ahead.</p>
            </li>
            <li class="card p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lift" data-reveal="fadeInUp">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-box"/></svg></span>
              <h3 class="text-lg font-bold">Quality parts</h3>
              <p class="mt-2 text-[0.95rem] text-muted">We explain the part options available for your model so you can choose with full information.</p>
            </li>
            <li class="card p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lift" data-reveal="fadeInUp" data-delay="60">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-tool"/></svg></span>
              <h3 class="text-lg font-bold">Professional tools</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Proper bench equipment for everything from screen swaps to board-level soldering.</p>
            </li>
            <li class="card p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lift" data-reveal="fadeInUp">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-message"/></svg></span>
              <h3 class="text-lg font-bold">Clear communication</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Updates by phone or email — whichever you prefer — in plain language, not jargon.</p>
            </li>
            <li class="card p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lift" data-reveal="fadeInUp" data-delay="60">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-shield"/></svg></span>
              <h3 class="text-lg font-bold">Warranty &amp; support</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Repairs are backed by our warranty: <span class="rounded bg-crimson-50 px-1 font-mono text-[0.85em] text-crimson-600">[Warranty period &amp; terms]</span>.</p>
            </li>
            <li class="card p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lift" data-reveal="fadeInUp">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-calendar"/></svg></span>
              <h3 class="text-lg font-bold">Easy booking</h3>
              <p class="mt-2 text-[0.95rem] text-muted">Send a request online, call us, or just walk in during opening hours.</p>
            </li>
            <li class="card p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lift" data-reveal="fadeInUp" data-delay="60">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-heart"/></svg></span>
              <h3 class="text-lg font-bold">Customer-first</h3>
              <p class="mt-2 text-[0.95rem] text-muted">If a repair isn't worth it, we'll say so — and help you find the most sensible option.</p>
            </li>
          </ul>
        </div>
      </div>
    </section>

    <!-- ============================== HOW IT WORKS ============================== -->
    <section id="process" class="section bg-white" aria-labelledby="process-title">
      <div class="container-site">
        <div class="mx-auto max-w-2xl text-center" data-reveal="fadeInUp">
          <p class="eyebrow">How it works</p>
          <h2 id="process-title" class="h-section mt-4">Four steps from broken to back in your hand.</h2>
        </div>

        <div class="relative mt-16">
          <div class="timeline-track left-7 top-0 h-full w-0.5 lg:left-[12.5%] lg:right-[12.5%] lg:top-7 lg:h-0.5 lg:w-auto" aria-hidden="true"></div>
          <div id="timeline-fill" class="timeline-fill left-7 top-0 h-full w-0.5 lg:left-[12.5%] lg:right-[12.5%] lg:top-7 lg:h-0.5 lg:w-auto" aria-hidden="true"></div>

          <ol class="relative grid gap-10 lg:grid-cols-4 lg:gap-6">
            <li class="flex gap-5 lg:flex-col lg:items-center lg:text-center" data-reveal="fadeInUp">
              <span class="step-dot">01</span>
              <div>
                <h3 class="text-xl font-bold">Tell us what's wrong</h3>
                <p class="mt-2 text-muted">Send a request, call, or walk into the shop with your device.</p>
              </div>
            </li>
            <li class="flex gap-5 lg:flex-col lg:items-center lg:text-center" data-reveal="fadeInUp" data-delay="120">
              <span class="step-dot">02</span>
              <div>
                <h3 class="text-xl font-bold">Diagnosis &amp; quote</h3>
                <p class="mt-2 text-muted">We test the device, explain the fault and give you a clear quote to approve.</p>
              </div>
            </li>
            <li class="flex gap-5 lg:flex-col lg:items-center lg:text-center" data-reveal="fadeInUp" data-delay="240">
              <span class="step-dot">03</span>
              <div>
                <h3 class="text-xl font-bold">Repair &amp; testing</h3>
                <p class="mt-2 text-muted">Once you say yes, we repair it and test every function before handing it back.</p>
              </div>
            </li>
            <li class="flex gap-5 lg:flex-col lg:items-center lg:text-center" data-reveal="fadeInUp" data-delay="360">
              <span class="step-dot !border-crimson-500 !bg-crimson-500 !text-white">04</span>
              <div>
                <h3 class="text-xl font-bold">Pickup</h3>
                <p class="mt-2 text-muted">We let you know it's ready. Collect it from the shop — ask us about return options.</p>
              </div>
            </li>
          </ol>
        </div>
      </div>
    </section>

    <!-- ============================== IN-STORE SERVICES ============================== -->
    <section id="instore" class="on-dark relative overflow-hidden bg-navy-900 py-20 text-white sm:py-24" aria-labelledby="instore-title">
      <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-brand-600/30 blur-3xl" aria-hidden="true"></div>
      <div class="container-site relative grid gap-12 lg:grid-cols-[1fr_2fr] lg:items-center">
        <div data-reveal="fadeInUp">
          <p class="eyebrow">At the shop</p>
          <h2 id="instore-title" class="h-section mt-4 !text-white">All solutions <span class="font-brand text-crimson-400">on demand.</span></h2>
          <p class="mt-5 text-lg leading-relaxed text-white/70">Beyond repairs, Zafa Tech is your everyday tech stop in the 6e. Drop in for these services — no booking needed.</p>
        </div>
        <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
          <li class="instore-tile" data-reveal="fadeInUp"><svg class="icon" aria-hidden="true"><use href="#i-printer"/></svg><span class="font-semibold">Printing</span></li>
          <li class="instore-tile" data-reveal="fadeInUp" data-delay="50"><svg class="icon" aria-hidden="true"><use href="#i-copy"/></svg><span class="font-semibold">Photocopies</span></li>
          <li class="instore-tile" data-reveal="fadeInUp" data-delay="100"><svg class="icon" aria-hidden="true"><use href="#i-scan"/></svg><span class="font-semibold">Scanning</span></li>
          <li class="instore-tile" data-reveal="fadeInUp" data-delay="150"><svg class="icon" aria-hidden="true"><use href="#i-at"/></svg><span class="font-semibold">Email &amp; online help</span></li>
          <li class="instore-tile" data-reveal="fadeInUp"><svg class="icon" aria-hidden="true"><use href="#i-sim"/></svg><span class="font-semibold">SIM cards</span></li>
          <li class="instore-tile" data-reveal="fadeInUp" data-delay="50"><svg class="icon" aria-hidden="true"><use href="#i-headphones"/></svg><span class="font-semibold">Accessories</span></li>
          <li class="instore-tile" data-reveal="fadeInUp" data-delay="100"><svg class="icon" aria-hidden="true"><use href="#i-transfer"/></svg><span class="font-semibold">Ria money transfer</span></li>
          <li class="instore-tile !border-crimson-400/40 !bg-crimson-500/10" data-reveal="fadeInUp" data-delay="150"><svg class="icon !text-crimson-400" aria-hidden="true"><use href="#i-tool"/></svg><span class="font-semibold">Repairs while you shop</span></li>
        </ul>
      </div>
    </section>

    <!-- ============================== REFURBISHED ============================== -->
    <section id="refurbished" class="section" aria-labelledby="refurb-title">
      <div class="container-site">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
          <div class="max-w-2xl" data-reveal="fadeInUp">
            <p class="eyebrow">Refurbished</p>
            <h2 id="refurb-title" class="h-section mt-4">Second-life devices, checked on our bench.</h2>
            <p class="lead mt-4">Stock changes often. The listings below are examples of what we offer — contact us for today's availability, condition and price.</p>
          </div>
          <div class="flex flex-wrap gap-2" role="group" aria-label="Filter refurbished devices" id="refurb-filters" data-reveal="fadeInUp" data-delay="80">
            <button type="button" class="filter-pill" data-filter="all" aria-pressed="true">All</button>
            <button type="button" class="filter-pill" data-filter="phone" aria-pressed="false">Phones</button>
            <button type="button" class="filter-pill" data-filter="laptop" aria-pressed="false">Laptops</button>
            <button type="button" class="filter-pill" data-filter="tablet" aria-pressed="false">Tablets</button>
            <button type="button" class="filter-pill" data-filter="other" aria-pressed="false">Other</button>
          </div>
        </div>

        <ul id="refurb-grid" class="mobile-card-rail mt-10 sm:mt-12 sm:grid sm:grid-cols-2 sm:gap-4 lg:grid-cols-3" aria-live="polite">
          <!-- Rendered by js/app.js from REFURB_ITEMS (demo data) -->
        </ul>
        <noscript><p class="mt-8 text-muted">Please call us on <?php echo esc_html(zt_mod('zt_phone')); ?> for our current refurbished stock.</p></noscript>
      </div>
    </section>

    <!-- ============================== BOOKING ============================== -->
    <section id="booking" class="on-dark section relative overflow-hidden text-white" aria-labelledby="booking-title">
      <div class="gradient-pan absolute inset-0 bg-[linear-gradient(120deg,#06142E,#0F2757,#16348F,#0A1F44)]" aria-hidden="true"></div>
      <div class="grid-bg-dark pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>

      <div class="container-site relative grid gap-12 lg:grid-cols-[1fr_1.35fr] lg:gap-16">
        <div data-reveal="fadeInUp">
          <p class="eyebrow">Repair request</p>
          <h2 id="booking-title" class="h-section mt-4 !text-white">Tell us what's wrong. We'll take it from there.</h2>
          <p class="mt-5 text-lg leading-relaxed text-white/70">Fill in the form and we'll get back to you to confirm the details and next steps.</p>
          <ul class="mt-8 space-y-4">
            <li class="flex gap-3"><span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-signal/15 text-signal"><svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-check"/></svg></span><span class="text-white/85">No repair starts without your approval of the quote.</span></li>
            <li class="flex gap-3"><span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-signal/15 text-signal"><svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-check"/></svg></span><span class="text-white/85">We reply using the contact method you choose.</span></li>
            <li class="flex gap-3"><span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-signal/15 text-signal"><svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-check"/></svg></span><span class="text-white/85">Not sure what the problem is? Just describe the symptoms.</span></li>
          </ul>
          <div class="mt-10 rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur">
            <p class="text-sm text-white/60">Prefer to talk?</p>
            <a href="<?php echo esc_attr(zt_tel_href()); ?>" class="mt-1 inline-flex items-center gap-2 font-display text-2xl font-bold text-white hover:text-signal"><svg class="icon" aria-hidden="true"><use href="#i-call"/></svg><?php echo esc_html(zt_mod('zt_phone')); ?></a>
          </div>
        </div>

        <div class="rounded-4xl bg-white p-5 text-ink shadow-2xl sm:p-8" data-reveal="fadeInUp" data-delay="100">
          <form id="booking-form" novalidate aria-describedby="form-note">
            <div class="grid gap-5 sm:grid-cols-2">
              <div>
                <label class="field-label" for="f-name">Full name <span class="text-crimson-500" aria-hidden="true">*</span></label>
                <input class="field" id="f-name" name="name" type="text" autocomplete="name" required aria-describedby="e-name" />
                <p class="field-error" id="e-name"></p>
              </div>
              <div>
                <label class="field-label" for="f-phone">Phone <span class="text-crimson-500" aria-hidden="true">*</span></label>
                <input class="field" id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="06 12 34 56 78" required aria-describedby="e-phone" />
                <p class="field-error" id="e-phone"></p>
              </div>
              <div class="sm:col-span-2">
                <label class="field-label" for="f-email">Email <span class="text-crimson-500" aria-hidden="true">*</span></label>
                <input class="field" id="f-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required aria-describedby="e-email" />
                <p class="field-error" id="e-email"></p>
              </div>
              <div>
                <label class="field-label" for="f-device">Device type <span class="text-crimson-500" aria-hidden="true">*</span></label>
                <select class="field" id="f-device" name="device" required aria-describedby="e-device">
                  <option value="">Select a device…</option>
                  <option value="smartphone">Smartphone</option>
                  <option value="laptop">Laptop / MacBook</option>
                  <option value="tablet">Tablet</option>
                  <option value="desktop">Desktop computer</option>
                  <option value="console">Game console</option>
                  <option value="smartwatch">Smartwatch</option>
                  <option value="data">Data recovery</option>
                  <option value="refurbished">Refurbished device enquiry</option>
                  <option value="other">Other / not sure</option>
                </select>
                <p class="field-error" id="e-device"></p>
              </div>
              <div>
                <label class="field-label" for="f-model">Device model <span class="text-crimson-500" aria-hidden="true">*</span></label>
                <input class="field" id="f-model" name="model" type="text" placeholder="e.g. brand and model" required aria-describedby="e-model" />
                <p class="field-error" id="e-model"></p>
              </div>
              <div class="sm:col-span-2">
                <label class="field-label" for="f-problem">What's the problem? <span class="text-crimson-500" aria-hidden="true">*</span></label>
                <textarea class="field min-h-[130px] resize-y" id="f-problem" name="problem" rows="4" maxlength="1000" placeholder="What happened, and what does the device do (or not do) now?" required aria-describedby="e-problem problem-count"></textarea>
                <div class="flex items-start justify-between gap-3">
                  <p class="field-error" id="e-problem"></p>
                  <p class="ml-auto mt-1.5 font-mono text-xs text-muted" id="problem-count">0 / 1000</p>
                </div>
              </div>
              <fieldset class="sm:col-span-2" aria-describedby="e-contact">
                <legend class="field-label">Preferred contact method <span class="text-crimson-500" aria-hidden="true">*</span></legend>
                <div class="grid grid-cols-1 gap-2.5 xs:grid-cols-3">
                  <label class="radio-pill"><input type="radio" name="contact" value="phone" checked /><span><svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-call"/></svg>Phone</span></label>
                  <label class="radio-pill"><input type="radio" name="contact" value="sms" /><span><svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-message"/></svg>SMS</span></label>
                  <label class="radio-pill"><input type="radio" name="contact" value="email" /><span><svg class="icon h-4 w-4" aria-hidden="true"><use href="#i-mail"/></svg>Email</span></label>
                </div>
                <p class="field-error" id="e-contact"></p>
              </fieldset>
              <div class="sm:col-span-2">
                <label class="flex cursor-pointer items-start gap-3 text-sm text-muted">
                  <input id="f-consent" name="consent" type="checkbox" class="mt-0.5 h-5 w-5 shrink-0 rounded border-line accent-brand-600" required aria-describedby="e-consent" />
                  <span>I agree that Zafa Tech may contact me about this request. See our <button type="button" class="font-semibold text-brand-700 underline underline-offset-2" data-legal="privacy">privacy policy</button>.</span>
                </label>
                <p class="field-error" id="e-consent"></p>
              </div>
            </div>

            <!-- Honeypot for bots — keep hidden -->
            <div class="hidden" aria-hidden="true"><label>Leave empty<input type="text" name="company" tabindex="-1" autocomplete="off" /></label></div>

            <button type="submit" class="btn btn-primary mt-7 w-full text-base" id="booking-submit">
              <span class="btn-label">Send repair request</span><svg class="icon btn-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg>
            </button>
            <p id="form-note" class="mt-3 text-center text-xs text-muted">Fields marked * are required.</p>
          </form>

          <div id="booking-success" class="hidden py-10 text-center" tabindex="-1">
            <span class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-8 ring-emerald-50/50"><svg class="icon h-8 w-8" aria-hidden="true"><use href="#i-check"/></svg></span>
            <h3 class="mt-6 text-2xl font-bold">Thanks — request received.</h3>
            <p class="mx-auto mt-3 max-w-sm text-muted" id="booking-success-text">We'll be in touch shortly to confirm the next steps.</p>
            <button type="button" id="booking-reset" class="btn btn-ghost mt-8">Send another request</button>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================== FAQ ============================== -->
    <section id="faq" class="section bg-white" aria-labelledby="faq-title">
      <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
        <div data-reveal="fadeInUp">
          <p class="eyebrow">FAQ</p>
          <h2 id="faq-title" class="h-section mt-4">Good questions, straight answers.</h2>
          <p class="lead mt-5">Can't find what you're looking for? Call us or drop by the shop.</p>
          <div class="mt-8 flex flex-col gap-3 xs:flex-row lg:flex-col xl:flex-row">
            <a href="<?php echo esc_attr(zt_tel_href()); ?>" class="btn btn-primary"><svg class="icon" aria-hidden="true"><use href="#i-call"/></svg>Call the shop</a>
            <a href="#contact" class="btn btn-ghost">Contact details</a>
          </div>
        </div>

        <div id="faq-list" class="space-y-3" data-reveal="fadeInUp" data-delay="100">
          <div class="faq-item">
            <h3><button class="faq-trigger" type="button" aria-expanded="false" aria-controls="faq-a1" id="faq-q1">Do I need an appointment?<span class="faq-plus" aria-hidden="true"></span></button></h3>
            <div class="faq-panel" id="faq-a1" role="region" aria-labelledby="faq-q1"><div><p class="px-5 pb-6 text-muted sm:px-6">You're welcome to walk in during opening hours. Sending a request online first helps us prepare — for example, checking that a part for your model is available.</p></div></div>
          </div>
          <div class="faq-item">
            <h3><button class="faq-trigger" type="button" aria-expanded="false" aria-controls="faq-a2" id="faq-q2">How much will my repair cost?<span class="faq-plus" aria-hidden="true"></span></button></h3>
            <div class="faq-panel" id="faq-a2" role="region" aria-labelledby="faq-q2"><div><p class="px-5 pb-6 text-muted sm:px-6">It depends on the device, the fault and the part. After diagnosis we give you a clear quote, and no work begins until you approve it. For screens you can often choose the part quality — for iPhone a standard LCD, an Incell LCD or an OLED / original-quality panel; for Samsung an aftermarket LCD or the original OLED service pack — and we quote each option.</p></div></div>
          </div>
          <div class="faq-item">
            <h3><button class="faq-trigger" type="button" aria-expanded="false" aria-controls="faq-a3" id="faq-q3">How long does a repair take?<span class="faq-plus" aria-hidden="true"></span></button></h3>
            <div class="faq-panel" id="faq-a3" role="region" aria-labelledby="faq-q3"><div><p class="px-5 pb-6 text-muted sm:px-6">Common repairs are usually quicker; board-level work and repairs that need a part ordered take longer. We'll give you a time estimate with your quote.</p></div></div>
          </div>
          <div class="faq-item">
            <h3><button class="faq-trigger" type="button" aria-expanded="false" aria-controls="faq-a4" id="faq-q4">Is my data safe during the repair?<span class="faq-plus" aria-hidden="true"></span></button></h3>
            <div class="faq-panel" id="faq-a4" role="region" aria-labelledby="faq-q4"><div><p class="px-5 pb-6 text-muted sm:px-6">We only access what's needed to test the repair. Where possible, back up your device before handing it over — we can advise you on how.</p></div></div>
          </div>
          <div class="faq-item">
            <h3><button class="faq-trigger" type="button" aria-expanded="false" aria-controls="faq-a5" id="faq-q5">Do repairs come with a warranty?<span class="faq-plus" aria-hidden="true"></span></button></h3>
            <div class="faq-panel" id="faq-a5" role="region" aria-labelledby="faq-q5"><div><p class="px-5 pb-6 text-muted sm:px-6">Warranty terms: <span class="rounded bg-crimson-50 px-1 font-mono text-[0.9em] text-crimson-600">[Warranty period &amp; conditions]</span>. Ask us for the details that apply to your repair.</p></div></div>
          </div>
          <div class="faq-item">
            <h3><button class="faq-trigger" type="button" aria-expanded="false" aria-controls="faq-a6" id="faq-q6">Another shop said my device can't be fixed. Can you help?<span class="faq-plus" aria-hidden="true"></span></button></h3>
            <div class="faq-panel" id="faq-a6" role="region" aria-labelledby="faq-q6"><div><p class="px-5 pb-6 text-muted sm:px-6">Often, yes — faults like a dead charging circuit or liquid damage can sometimes be repaired at board level. We can't promise every device is recoverable, but we'll diagnose it and tell you honestly.</p></div></div>
          </div>
          <div class="faq-item">
            <h3><button class="faq-trigger" type="button" aria-expanded="false" aria-controls="faq-a7" id="faq-q7">Which brands do you repair?<span class="faq-plus" aria-hidden="true"></span></button></h3>
            <div class="faq-panel" id="faq-a7" role="region" aria-labelledby="faq-q7"><div><p class="px-5 pb-6 text-muted sm:px-6">We work on most major smartphone, tablet, laptop and console brands. For phones, we source screens, back glass and charging ports for every iPhone from the iPhone 5 to the iPhone 17 series, and screens and charging ports for Samsung Galaxy models from the Galaxy S8 to the Galaxy Z Fold7. Tell us your exact model in the request form and we'll confirm.</p></div></div>
          </div>
          <div class="faq-item">
            <h3><button class="faq-trigger" type="button" aria-expanded="false" aria-controls="faq-a8" id="faq-q8">What else can I do at the shop?<span class="faq-plus" aria-hidden="true"></span></button></h3>
            <div class="faq-panel" id="faq-a8" role="region" aria-labelledby="faq-q8"><div><p class="px-5 pb-6 text-muted sm:px-6">Printing, photocopies, scanning, help with email, SIM cards, phone and computer accessories, and Ria money transfers.</p></div></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============================== CONTACT ============================== -->
    <section id="contact" class="section" aria-labelledby="contact-title">
      <div class="container-site">
        <div class="max-w-2xl" data-reveal="fadeInUp">
          <p class="eyebrow">Visit or contact</p>
          <h2 id="contact-title" class="h-section mt-4">Come see us on Rue Littré.</h2>
        </div>

        <div class="mt-12 grid gap-5 lg:grid-cols-[1.2fr_1fr]">
          <ul class="grid gap-4 sm:grid-cols-2">
            <li class="card flex flex-col p-6" data-reveal="fadeInUp">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-call"/></svg></span>
              <h3 class="text-sm font-semibold uppercase tracking-wider text-muted">Phone</h3>
              <a href="<?php echo esc_attr(zt_tel_href()); ?>" class="mt-1 font-display text-xl font-bold text-navy-900 hover:text-brand-700"><?php echo esc_html(zt_mod('zt_phone')); ?></a>
            </li>
            <li class="card flex flex-col p-6" data-reveal="fadeInUp" data-delay="60">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-mail"/></svg></span>
              <h3 class="text-sm font-semibold uppercase tracking-wider text-muted">Email</h3>
              <a href="<?php echo esc_attr('mailto:' . antispambot(zt_mod('zt_email'))); ?>" class="mt-1 break-all font-display text-lg font-bold text-navy-900 hover:text-brand-700"><?php echo esc_html(antispambot(zt_mod('zt_email'))); ?></a>
            </li>
            <li class="card flex flex-col p-6" data-reveal="fadeInUp">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-pin"/></svg></span>
              <h3 class="text-sm font-semibold uppercase tracking-wider text-muted">Address</h3>
              <p class="mt-1 font-display text-lg font-bold text-navy-900"><?php echo implode('<br />', array_map('esc_html', array_map('trim', explode(',', zt_mod('zt_address'), 2)))); ?></p>
            </li>
            <li class="card flex flex-col p-6" data-reveal="fadeInUp" data-delay="60">
              <span class="service-icon !mb-4"><svg class="icon"><use href="#i-clock"/></svg></span>
              <h3 class="text-sm font-semibold uppercase tracking-wider text-muted">Opening hours</h3>
              <p class="mt-1 font-mono text-sm text-crimson-600">[Business hours]</p>
            </li>
          </ul>

          <div class="relative overflow-hidden rounded-4xl bg-navy-900 p-7 text-white sm:p-9" data-reveal="fadeInUp" data-delay="100">
            <svg class="pointer-events-none absolute -bottom-10 -right-10 h-64 w-64 text-white/[0.06]" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true"><use href="#i-fleur"/></svg>
            <h3 class="font-display text-2xl font-bold !text-white sm:text-3xl">Ready when you are.</h3>
            <p class="mt-3 max-w-sm text-white/70">Book online so we're ready for your device, or get directions and drop by.</p>
            <div class="relative mt-8 flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
              <a href="#booking" class="btn btn-light">Book a Repair<svg class="icon btn-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
              <a href="<?php echo esc_url(zt_map_url()); ?>" target="_blank" rel="noopener" class="btn btn-outline-light"><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg>Get directions</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
