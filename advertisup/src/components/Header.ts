import { createComponent } from '../utils/dom'

export function renderHeader(hero: any) {
  const { logo = 'AdvertisUp', navLinks = [], cta_text = "Let's Talk", cta_link = "#contact" } = hero ?? {}

  const navItemsHtml = navLinks
    .map(
      (link: any) => `
        <li>
          <a href="${link.href}" class="text-sm font-medium text-white/70 transition hover:text-white">${link.label}</a>
        </li>
      `
    )
    .join('')

  return createComponent<HTMLElement>(`
    <header class="absolute inset-x-0 top-0 z-50 py-10">
      <div class="container mx-auto flex items-center justify-between px-6">
        <a href="/" class="text-xl font-bold text-white">${logo}</a>
        <nav class="hidden md:block">
          <ul class="flex gap-8">
            ${navItemsHtml}
          </ul>
        </nav>
        <a href="${cta_link}" class="hidden rounded-full bg-[var(--accent-primary)] px-6 py-3 text-sm font-medium text-white transition hover:bg-[var(--accent-secondary)] md:inline-block">
          ${cta_text}
        </a>
        <button class="md:hidden">
          <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </header>
  `)
}
