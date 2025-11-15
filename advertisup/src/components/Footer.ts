import { createComponent } from '../utils/dom'

export function renderFooterFromAPI(footer: any) {
  if (!footer) {
    return createComponent('<footer id="footer"></footer>')
  }

  const {
    logo = 'AdvertisUp',
    description = 'A advanced, full-service advertising agency that blends creativity with data. We craft campaigns that not only look good but also drive measurable results and conversions. Driven by creativity.',
    contactInfo = [],
    socialLinks = [],
    navLinks = [],
  } = footer ?? {}

  const currentYear = new Date().getFullYear()

  const contactInfoHtml = Array.isArray(contactInfo)
    ? contactInfo
        .map(
          (item: any) => {
            let iconPath = '/footer/footer.svg'; 
            if (item.icon) {
              if (item.icon.includes('phone')) {
                iconPath = '/footer/footer-phone.svg';
              } else if (item.icon.includes('email')) {
                iconPath = '/footer/footer.svg';
              } else if (item.icon.includes('location')) {
                iconPath = '/footer/footer-location.svg';
              }
            }
            return `
              <div class="flex items-center gap-3">
                <img src="${iconPath}" alt="${item.label || 'Icon'}" class="h-5 w-5" />
                <span class="text-sm text-white/70">${item.text || ''}</span>
              </div>
            `;
          }
        )
        .join('')
    : ''

  const socialLinksHtml = Array.isArray(socialLinks)
    ? socialLinks
        .map(
          (link: any) => {
            let iconPath = '/footer/footer.svg'; 
            if (link.icon || link.label) {
              const iconOrLabel = (link.icon || link.label || '').toLowerCase();
              if (iconOrLabel.includes('facebook')) {
                iconPath = '/footer/footer-face.svg';
              } else if (iconOrLabel.includes('twitter') || iconOrLabel.includes('x')) {
                iconPath = '/footer/footer-x.svg';
              } else if (iconOrLabel.includes('linkedin')) {
                iconPath = '/footer/footer-in.svg';
              } else if (iconOrLabel.includes('whatsapp')) {
                iconPath = '/footer/footer-whats.svg';
              }
            }
            return `
              <a href="${link.href || '#'}" aria-label="${link.label || 'Social link'}" class="text-white/70 transition hover:text-white">
                <img src="${iconPath}" alt="${link.label || 'Social icon'}" class="h-5 w-5" />
              </a>
            `;
          }
        )
        .join('')
    : ''

  const navLinksHtml = Array.isArray(navLinks)
    ? navLinks
        .map(
          (link: any) => `
            <li>
              <a href="${link.href || '#'}" class="text-sm text-white/70 transition hover:text-white">${link.label || ''}</a>
            </li>
          `
        )
        .join('')
    : ''

  return createComponent<HTMLElement>(`
    <footer class="bg-black py-16 text-white" style="background-image: url('/studiobg.png'); background-size: cover; background-position: center;">
      <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-5">
          <!-- Logo and Description -->
          <div>
            <a href="/" class="text-xl font-bold text-white">${logo}</a>
            <p class="mt-4 text-sm leading-relaxed text-white/70">
              ${description}
            </p>
          </div>

          <!-- Contact Info -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">Contact Us</h3>
            <div class="space-y-3">
              ${contactInfoHtml}
            </div>
          </div>

          <!-- Navigation Links -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">Quick Links</h3>
            <ul class="space-y-3">
              ${navLinksHtml}
            </ul>
          </div>

          <!-- Social Links -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">Follow Us</h3>
            <div class="flex gap-4">
              ${socialLinksHtml}
            </div>
          </div>

          <!-- Newsletter/Extra -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">More</h3>
            <p class="text-sm leading-relaxed text-white/70">
              Subscribe to our newsletter to get the latest updates
            </p>
          </div>
        </div>

        <div class="mt-12 border-t border-white/10 pt-8 text-center text-sm text-white/50">
          <p>${footer.copyright || `© ${currentYear} ${logo}. All rights reserved.`}</p>
        </div>
      </div>
    </footer>
  `)
}
