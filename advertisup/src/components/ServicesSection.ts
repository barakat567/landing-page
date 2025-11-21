import { createComponent } from '../utils/dom'

export function renderServicesSectionFromAPI(services: any[]) {
  if (!Array.isArray(services) || services.length === 0) {
    return createComponent('<section id="services"></section>')
  }

  const categories = ['All', 'Events', 'Activations', 'Printings'] // Example categories, adjust as needed

  const categoryButtonsHtml = categories
    .map(
      (category, index) => `
        <button
          class="service-category-btn rounded-full px-5 py-2 text-sm font-medium transition ${
            index === 0
              ? 'bg-[var(--accent-primary)] text-white'
              : 'bg-white/10 text-white/70 hover:bg-white/20'
          }"
          data-category="${category.toLowerCase()}"
        >
          ${category}
        </button>
      `
    )
    .join('')


  const servicesHtml = `
    <div class="services-slider relative">
      <div class="services-container grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="services-container">
        ${services.map((service: any, index: number) => `
          <div class="service-card" data-service-index="${index}">
            <div class="rounded-3xl bg-white/5 p-8 backdrop-blur-sm text-center hover:bg-white/10 transition-all duration-300 hover:scale-105 h-full">
              <div class="mb-8">
                <img
                  src="${service.image_url || '/placeholder.svg'}"
                  alt="${service.title || 'Service image'}"
                  class="h-72 w-72 mx-auto rounded-3xl object-cover shadow-2xl"
                  loading="lazy"
                  decoding="async"
                />
              </div>
              <h3 class="text-3xl font-bold text-white mb-6">${service.title || ''}</h3>
              <p class="text-lg text-white/80 leading-relaxed">${service.description || ''}</p>
            </div>
          </div>
        `).join('')}
      </div>

      <!-- Navigation Buttons -->
      <div class="flex justify-center items-center gap-4 mt-12">
        <button id="prev-services" class="bg-white/10 hover:bg-white/20 text-white p-3 rounded-full transition-all duration-300 disabled:opacity-50" disabled>
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
        </button>

        <div class="flex gap-2" id="services-dots">
          <button class="w-3 h-3 rounded-full transition-all duration-300 bg-[var(--accent-primary)]" data-slide="0"></button>
          <button class="w-3 h-3 rounded-full transition-all duration-300 bg-white/30" data-slide="1"></button>
        </div>

        <button id="next-services" class="bg-white/10 hover:bg-white/20 text-white p-3 rounded-full transition-all duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
        </button>
      </div>
    </div>
  `;

  return createComponent<HTMLElement>(`
    <section id="services" class="bg-black py-40 text-white" style="background-image: url('/studiobg.png'); background-size: cover; background-position: center;">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-semibold leading-tight sm:text-5xl lg:text-6xl">
            Our Services
          </h2>
        </div>

        <!-- Categories -->
        <div class="flex justify-center gap-4 mb-16 flex-wrap">
          ${categoryButtonsHtml}
        </div>

        <div class="mt-16">
          ${servicesHtml}
        </div>
      </div>

      <script>
        document.addEventListener('DOMContentLoaded', function() {
          const container = document.getElementById('services-container');
          const prevBtn = document.getElementById('prev-services');
          const nextBtn = document.getElementById('next-services');
          const dots = document.querySelectorAll('#services-dots button');

          if (!container || !prevBtn || !nextBtn) return;

          let currentSlide = 0;
          const totalSlides = 2; // 2 slides: [0,1] and [2]
          const serviceCards = container.querySelectorAll('.service-card');

          function updateSlider() {
            // Show/hide services based on current slide
            serviceCards.forEach((card, index) => {
              if (currentSlide === 0) {
                // Show first 2 services
                card.style.display = index < 2 ? 'block' : 'none';
              } else {
                // Show only the 3rd service
                card.style.display = index === 2 ? 'block' : 'none';
              }
            });

            // Update buttons
            prevBtn.disabled = currentSlide === 0;
            nextBtn.disabled = currentSlide === totalSlides - 1;

            // Update dots
            dots.forEach((dot, index) => {
              dot.classList.toggle('bg-[var(--accent-primary)]', index === currentSlide);
              dot.classList.toggle('bg-white/30', index !== currentSlide);
            });
          }

          // Initialize
          updateSlider();

          nextBtn.addEventListener('click', () => {
            if (currentSlide < totalSlides - 1) {
              currentSlide++;
              updateSlider();
            }
          });

          prevBtn.addEventListener('click', () => {
            if (currentSlide > 0) {
              currentSlide--;
              updateSlider();
            }
          });

          dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
              currentSlide = index;
              updateSlider();
            });
          });

          // Category filtering
          const categoryButtons = document.querySelectorAll('.service-category-btn');
          const serviceCards = document.querySelectorAll('.service-card');

          categoryButtons.forEach(button => {
            button.addEventListener('click', () => {
              const category = button.getAttribute('data-category');

              // Update active button
              categoryButtons.forEach(btn => {
                btn.classList.remove('bg-[var(--accent-primary)]', 'text-white');
                btn.classList.add('bg-white/10', 'text-white/70');
              });
              button.classList.remove('bg-white/10', 'text-white/70');
              button.classList.add('bg-[var(--accent-primary)]', 'text-white');

              // Filter services
              serviceCards.forEach(card => {
                if (category === 'all') {
                  card.style.display = 'block';
                } else {
                  // For now, show all since we don't have category data
                  card.style.display = 'block';
                }
              });
            });
          });
        });
      </script>
    </section>
  `)
}
