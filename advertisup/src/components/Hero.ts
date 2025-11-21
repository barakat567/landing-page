import { createComponent } from '../utils/dom'

export function renderHero(hero: any) {
  if (!hero) {
    return createComponent('<section id="hero"></section>')
  }

  const metrics =
    hero.metrics && Array.isArray(hero.metrics) && hero.metrics.length > 0
      ? hero.metrics
          .map(
            (metric: any, index: number) => `
          <div class="flex w-full flex-col items-center gap-2 text-center text-white/80 md:w-auto md:flex-1 ${
            index > 0 ? 'md:border-s md:border-white/10 md:ps-8' : ''
          }">
            <span class="text-lg font-semibold text-white">${metric.value}</span>
            <span class="text-sm text-white/60">${metric.label}</span>
          </div>
        `
          )
          .join('')
      : ''

  // 🔥 الرابط النهائي للصور (storage أو public)
  const baseURL = 'http://127.0.0.1:8000'
  const bgImage = hero.background_image
    ? hero.background_image.startsWith('storage/')
      ? `${baseURL}/${hero.background_image}?v=${hero.updated_at}`
      : hero.background_image.startsWith('http')
        ? hero.background_image
        : `${baseURL}/storage/${hero.background_image}?v=${hero.updated_at}`
    : null

  // 🎥 الرابط النهائي للفيديو
  const videoSrc = hero.video
    ? hero.video.startsWith('http')
      ? hero.video
      : `${baseURL}/storage/${hero.video}`
    : null

  return createComponent<HTMLElement>(`
    <section
      id="hero"
      class="relative min-h-[100vh] overflow-hidden ${bgImage ? 'bg-cover bg-center bg-no-repeat' : 'bg-black'} text-white"
      ${bgImage ? `style="background-image: url('${bgImage}')"` : ''}
    >
      ${videoSrc ? `
        <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0">
          <source src="${videoSrc}" type="video/mp4">
          <source src="${videoSrc}" type="video/webm">
          <source src="${videoSrc}" type="video/ogg">
          متصفحك لا يدعم تشغيل الفيديو.
        </video>
      ` : ''}

      <!-- Navigation Elements -->
      <div class="absolute top-6 left-6 right-6 z-20 flex items-center justify-between">
        <!-- Logo on the left -->
        <div class="flex-shrink-0">
          <a href="#hero" class="text-2xl font-bold text-white hover:text-orange-400 transition-colors">
            AdvertisUp
          </a>
        </div>

        <!-- Navigation Links on the right -->
        <div class="hidden md:flex items-center space-x-6">
          <a href="#hero" class="nav-link text-white hover:text-orange-400 px-3 py-2 text-sm font-medium transition-colors duration-200">
            Home
          </a>
          <a href="#studio" class="nav-link text-white hover:text-orange-400 px-3 py-2 text-sm font-medium transition-colors duration-200">
            Studio
          </a>
          <a href="#services" class="nav-link text-white hover:text-orange-400 px-3 py-2 text-sm font-medium transition-colors duration-200">
            Services
          </a>
          <a href="#trusted" class="nav-link text-white hover:text-orange-400 px-3 py-2 text-sm font-medium transition-colors duration-200">
            Trusted
          </a>
          <a href="#contact" class="nav-link bg-orange-500 text-white hover:bg-orange-600 px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200">
            Contact
          </a>
        </div>

        <!-- Mobile menu button on the right -->
        <div class="md:hidden">
          <button id="mobile-menu-button" class="text-white hover:text-orange-400 p-2">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile menu -->
      <div id="mobile-menu" class="absolute top-16 left-6 z-20 hidden md:hidden bg-black/80 backdrop-blur-md rounded-lg p-4">
        <div class="flex flex-col space-y-2">
          <a href="#hero" class="nav-link text-white hover:text-orange-400 px-3 py-2 text-sm font-medium transition-colors duration-200">
            Home
          </a>
          <a href="#studio" class="nav-link text-white hover:text-orange-400 px-3 py-2 text-sm font-medium transition-colors duration-200">
            Studio
          </a>
          <a href="#services" class="nav-link text-white hover:text-orange-400 px-3 py-2 text-sm font-medium transition-colors duration-200">
            Services
          </a>
          <a href="#trusted" class="nav-link text-white hover:text-orange-400 px-3 py-2 text-sm font-medium transition-colors duration-200">
            Trusted
          </a>
          <a href="#contact" class="nav-link text-white hover:text-orange-400 px-3 py-2 text-sm font-medium transition-colors duration-200">
            Contact
          </a>
        </div>
      </div>

      <div class="pointer-events-none absolute inset-0 z-5">
        <div class="hero-gradient absolute left-1/2 top-8 h-[720px] w-[720px] -translate-x-1/2 rounded-full"
          style="background: radial-gradient(circle, rgba(255,165,0,0.3) 0%, rgba(255,140,0,0.2) 50%, rgba(0,0,0,0) 100%);">
        </div>

        <div class="hero-gradient-secondary absolute right-0 top-24 h-[520px] w-[520px] translate-x-1/4 rounded-full"
          style="background: radial-gradient(circle, rgba(255,165,0,0.3) 0%, rgba(255,140,0,0.2) 50%, rgba(0,0,0,0) 100%);">
        </div>
      </div>

      <div class="relative z-10 mx-auto flex min-h-[100vh] max-w-4xl flex-col items-center justify-center px-6 pb-28 pt-36 text-center">
        ${
          hero.badge
            ? `<span class="rounded-3xl bg-white/10 px-5 py-3 text-xs font-semibold uppercase tracking-[0.3em] text-white">${hero.badge}</span>`
            : ''
        }

        <h1 class="mt-6 text-[40px] font-semibold leading-tight sm:text-5xl lg:text-[65px] lg:leading-[1.05]" ${hero.title_color ? `style="color: ${hero.title_color};"` : ''}>
          ${(hero.titleHtml || hero.title || '').replace(' that ', '<br>that ')}
        </h1>

        <p class="mt-6 max-w-lg text-base text-white/70 sm:text-lg">
          ${hero.description || ''}
        </p>
      </div>

      ${
        metrics
          ? `<div class="absolute z-10 bottom-0 left-1/2 flex w-full -translate-x-1/2 flex-col items-center gap-6 px-6 pb-16 md:flex-row md:justify-between">${metrics}</div>`
          : ''
      }

      <div class="absolute z-10 bottom-16 right-6 animate-bounce sm:right-14">
        <a
          href="#studio"
          class="inline-flex h-14 w-14 items-center justify-center rounded-full border border-white/20 bg-white/5 text-white transition hover:border-white/40 hover:bg-white/10"
          aria-label="${hero.scrollLabel || 'Scroll down'}"
        >
          <span class="text-xl">&darr;</span>
        </a>
      </div>

      <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenuButton && mobileMenu) {
          mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
          });
        }

        // Smooth scrolling for nav links
        document.addEventListener('click', (e) => {
          const target = e.target as HTMLElement;
          if (target.classList.contains('nav-link')) {
            e.preventDefault();
            const href = target.getAttribute('href');
            if (href && href.startsWith('#')) {
              const element = document.querySelector(href);
              if (element) {
                const navHeight = 0; // No fixed nav
                const elementPosition = element.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - navHeight;
                window.scrollTo({
                  top: offsetPosition,
                  behavior: 'smooth'
                });
              }
            }
          }
        });
      </script>

      ${(hero.currency1 || hero.currency2 || hero.currency3) ? `
        <div class="absolute z-10 bottom-20 left-0 right-0">
          <div class="flex justify-between items-center px-16">
            ${hero.currency1 ? `<div class="flex flex-col items-center"><span class="text-lg font-semibold text-white">${hero.currency1.split(' ')[0]}</span><span class="text-xs font-medium text-gray-400">${hero.currency1.split(' ').slice(1).join(' ')}</span></div>` : ''}
            ${hero.currency2 ? `<div class="flex flex-col items-center"><span class="text-lg font-semibold text-white">${hero.currency2.split(' ')[0]}</span><span class="text-xs font-medium text-gray-400">${hero.currency2.split(' ').slice(1).join(' ')}</span></div>` : ''}
            ${hero.currency3 ? `<div class="flex flex-col items-center"><span class="text-lg font-semibold text-white">${hero.currency3.split(' ')[0]}</span><span class="text-xs font-medium text-gray-400">${hero.currency3.split(' ').slice(1).join(' ')}</span></div>` : ''}
          </div>
        </div>
      ` : ''}

      <div class="absolute z-5 bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-black to-transparent"></div>
    </section>
  `)
}
