
import { createComponent } from '../utils/dom'

export function renderContactSectionFromAPI(contact: any) {
  if (!contact) {
    return createComponent('<section id="contact"></section>')
  }

  const {
    title = "Let's Create Something Great Together",
    intro = 'Fill out the form below to start your next campaign, collaboration, or conversation. We look forward to hearing from you!',
    email = '',
    phone = '',
    address = '',
    social = [],
    form = {},
  } = contact ?? {}

  const {
    namePlaceholder = 'Your name',
    emailPlaceholder = 'Your email',
    phonePlaceholder = 'Your phone number',
    messagePlaceholder = 'Write your message here...',
    submitLabel = 'Send Message',
  } = form ?? {}

  const detailsHtml = `
    <div>
      <p class="text-xs capitalize font-bold text-neutral-500">Contact Info</p>
      <div class="mt-4 space-y-2 text-base font-medium text-neutral-900">
        ${email ? `<a href="mailto:${email}" class="block transition hover:text-[var(--accent-secondary)]">${email}</a>` : ''}
        ${phone ? `<a href="tel:${phone}" class="block transition hover:text-[var(--accent-secondary)]">${phone}</a>` : ''}
        ${address ? `<span class="block">${address}</span>` : ''}
      </div>
    </div>
  `

  const socialHtml = Array.isArray(social)
    ? social
        .map(
          (profile: any) => `
            <a
              href="${profile?.href ?? '#'}"
              aria-label="${profile?.label ?? 'Social'}"
              class="group flex h-11 w-11 items-center justify-center rounded-full bg-neutral-900 text-white transition hover:bg-[var(--accent-secondary)]"
              target="_blank"
              rel="noreferrer noopener"
            >
              <img src="${profile?.icon ?? '/placeholder.svg'}" alt="${profile?.label ?? 'Social'}" class="h-11 w-11 transition group-hover:scale-105" />
            </a>
          `
        )
        .join('')
    : ''

  return createComponent<HTMLElement>(`
    <section id="contact" class="bg-[var(--surface-light)] py-24 text-neutral-900">
      <div class="container mx-auto flex flex-col gap-12 px-6">

        <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
          <h2 class="text-3xl font-semibold leading-tight text-neutral-900 sm:text-4xl">${title}</h2>
          <p class="max-w-lg text-base leading-relaxed text-neutral-600">${intro}</p>
        </div>

        <div class="grid gap-10 rounded-[32px] border border-white bg-white/10 p-8 shadow-[0_45px_120px_-70px_rgba(17,24,39,0.35)] backdrop-blur-sm md:grid-cols-2 md:gap-12 md:p-12">

          <div class="space-y-8 text-sm text-neutral-700">
            ${detailsHtml}
            ${socialHtml ? `
              <div>
                <p class="text-xs uppercase tracking-[0.32em] text-neutral-500">Follow Us</p>
                <div class="mt-4 flex gap-3">${socialHtml}</div>
              </div>
            ` : ''}
          </div>

          <form class="space-y-5" novalidate id="contact-form">
            <div class="space-y-4">
              <label class="contact-input-group">
                <input class="contact-input" type="text" name="name" placeholder="${namePlaceholder}" autocomplete="name" required />
              </label>
              <label class="contact-input-group">
                <input class="contact-input" type="email" name="email" placeholder="${emailPlaceholder}" autocomplete="email" required />
              </label>
              <label class="contact-input-group contact-input-group--phone">
                <input class="contact-input" type="tel" name="phone" placeholder="${phonePlaceholder}" data-intl-phone data-initial-country="eg" />
              </label>
            </div>

            <label class="contact-input-group">
              <textarea name="message" rows="4" class="contact-input h-36 resize-none py-4" placeholder="${messagePlaceholder}"></textarea>
            </label>

            <div>
              <button type="submit" class="inline-flex h-12 items-center justify-center rounded-[14px] bg-[var(--accent-primary)] px-8 text-base font-semibold text-white transition hover:bg-[var(--accent-secondary)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--accent-secondary)]">
                ${submitLabel}
              </button>
            </div>
          </form>

        </div>
      </div>
    </section>
  `)
}
