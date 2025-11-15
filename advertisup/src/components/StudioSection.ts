 import { createComponent } from '../utils/dom';

export function renderStudioSectionFromAPI(studio: any) {
  if (!studio) {
    return createComponent('<section id="work"></section>');
  }

  const defaultWide = '/Frame-w.svg';
  const defaultTall = '/Frame-h.svg';

  return createComponent<HTMLElement>(`
    <section id="work" class="bg-black py-24 text-white" style="background-image: url('/studiobg.png'); background-size: cover; background-position: center;">
      <div class="container mx-auto px-6">
        <div class="flex flex-col gap-12 lg:flex-row lg:items-center lg:justify-between">
          <div class="lg:w-1/2">
            <h2 class="text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl">
              ${studio.title || 'Turning ideas into Masterpieces'}
            </h2>
          </div>
          <div class="lg:w-1/2">
            <p class="max-w-lg text-base leading-relaxed text-white/70">
              ${studio.body || 'A advanced, full-service advertising agency that blends creativity with data. We craft campaigns that not only look good but also drive measurable results and conversions. Driven by creativity.'}
            </p>
          </div>
        </div>

        <div class="mt-16 grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-7">
            <img
              src="${studio.imageWide || defaultWide}"
              class="w-full rounded-2xl object-cover"
              loading="lazy"
              decoding="async"
              alt="Studio work preview"
            />
          </div>
          <div class="col-span-12 md:col-span-5">
            <img
              src="${studio.imageTall || defaultTall}"
              class="w-full rounded-2xl object-cover"
              loading="lazy"
              decoding="async"
              alt="Studio work preview 2"
            />
          </div>
        </div>

        <div class="mt-12 text-center">
          <a href="${studio.cta_link || '#'}" class="inline-block rounded-full bg-[var(--accent-primary)] px-8 py-4 text-base font-semibold text-white transition hover:bg-[var(--accent-secondary)]">
            ${studio.cta_text || 'A Full Service Advertising Agency'}
          </a>
        </div>
      </div>
    </section>
  `);
}
