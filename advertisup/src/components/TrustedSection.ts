import { createComponent } from '../utils/dom'

export function renderTrustedSection(trusted: any) {
  if (!trusted) {
    return createComponent('<section id="trusted"></section>')
  }

  const { title = 'They trusted us and we delivered.', description = '', logos = [] } = trusted ?? {}

  const logosHtml = Array.isArray(logos)
    ? logos
        .map(
          (logo: any) => `
            <div class="flex items-center justify-center p-4">
              <img src="${logo.image || '/placeholder.svg'}" alt="${logo.alt || 'Client logo'}" class="h-12 w-auto object-contain" />
            </div>
          `
        )
        .join('')
    : ''

  return createComponent<HTMLElement>(`
    <section id="trusted" class="bg-[var(--surface-light)] py-24 text-neutral-900">
      <div class="container mx-auto px-6">
        <div class="flex flex-col gap-12 md:flex-row md:items-start md:justify-between">
          <h2 class="text-3xl font-semibold leading-tight text-neutral-900 sm:text-4xl">${title}</h2>
          <p class="max-w-lg text-base leading-relaxed text-neutral-600">${description}</p>
        </div>

        <div class="mt-16 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 md:grid-cols-4">
          ${logosHtml}
        </div>
      </div>
    </section>
  `)
}
