import './index.css'
import 'intl-tel-input/build/css/intlTelInput.css'

import { renderHero } from './components/Hero'
import { renderStudioSectionFromAPI } from './components/StudioSection'
import { renderServicesSectionFromAPI } from './components/ServicesSection'
import { renderTrustedSection } from './components/TrustedSection'
import { renderFooterFromAPI } from './components/Footer'
import { renderContactSectionFromAPI } from './components/ContactSection'
import { renderNavigation, initSmoothScrolling } from './components/Navigation'
import { handleContactFormSubmission } from './components/ContactSubmission'
import { createComponent } from './utils/dom'


async function fetchLandingContent() {
  try {
    const res = await fetch('http://localhost:8000/api/content')
    if (!res.ok) throw new Error(' Failed to fetch landing content')
    return await res.json()
  } catch (err) {
    console.error(' Error fetching landing content:', err)
    return {}
  }
}

function updateColors(settings: any) {
  if (settings) {
    const root = document.documentElement;
    root.style.setProperty('--accent-primary', settings.primary_color || '#FF6B35');
    root.style.setProperty('--accent-secondary', settings.secondary_color || '#FF8B42');
    root.style.setProperty('--accent-tertiary', settings.accent_color || '#FFD23F');
    root.style.setProperty('--accent-text', settings.accent_color || '#FFD23F');
    root.style.setProperty('--text-primary', settings.text_primary || '#FFFFFF');
    root.style.setProperty('--text-secondary', settings.text_secondary || '#F8F9FA');
    root.style.setProperty('--background-primary', settings.background_primary || '#000000');
    root.style.setProperty('--background-secondary', settings.background_secondary || '#1A1A1A');
  }
}

async function updateAllSections(content: any) {
  // Update hero
  const heroContainer = document.getElementById('hero')
  if (heroContainer) {
    const heroSection = renderHero(content.hero ?? {})
    heroContainer.innerHTML = ''
    heroContainer.appendChild(heroSection)
  }

  // Update studio
  const studioContainer = document.getElementById('studio')
  if (studioContainer) {
    const studioSection = renderStudioSectionFromAPI(content.studio ?? {})
    studioContainer.innerHTML = ''
    studioContainer.appendChild(studioSection)
  }

  // Update trusted
  const trustedContainer = document.getElementById('trusted')
  if (trustedContainer) {
    const trustedSection = renderTrustedSection(content.trusted ?? {})
    trustedContainer.innerHTML = ''
    trustedContainer.appendChild(trustedSection)
  }

  // Update services
  const servicesContainer = document.getElementById('services')
  if (servicesContainer && Array.isArray(content.services) && content.services.length > 0) {
    const servicesSection = renderServicesSectionFromAPI(content.services)
    servicesContainer.innerHTML = ''
    servicesContainer.appendChild(servicesSection)
  }

  // Update contact
  const contactContainer = document.getElementById('contact')
  if (contactContainer) {
    const contactSection = await renderContactSectionFromAPI(content.contact ?? {})
    contactContainer.innerHTML = ''
    contactContainer.appendChild(contactSection)

    const contactForm = document.getElementById('contact-form') as HTMLFormElement
    if (contactForm) {
      handleContactFormSubmission(contactForm)
    }
  }

  // Update footer
  const footerContainer = document.getElementById('footer')
  if (footerContainer) {
    const footerSection = await renderFooterFromAPI(content.footer ?? {})
    footerContainer.innerHTML = ''
    footerContainer.appendChild(footerSection)
  }
}

async function init() {
  const app = document.getElementById('app')
  if (!app) return

  app.innerHTML = `
    <div>
      <header id="header"></header>
      <section id="hero"></section>
      <section id="studio"></section>
      <section id="trusted"></section>
      <section id="services"></section>
      <section id="contact"></section>
      <section id="footer"></section>

    </div>
  `

  const content = await fetchLandingContent()

  updateColors(content.settings)

  try {
    // 2️⃣ HERO
    const heroContainer = document.getElementById('hero')
    if (heroContainer) {
      const heroSection = renderHero(content.hero ?? {})
      heroContainer.appendChild(heroSection)
    }

    setInterval(async () => {
      const newContent = await fetchLandingContent()
      updateColors(newContent.settings)
      const newHeroContainer = document.getElementById('hero')
      if (newHeroContainer) {
        const newHeroSection = renderHero(newContent.hero ?? {})
        newHeroContainer.innerHTML = ''
        newHeroContainer.appendChild(newHeroSection)
      }
    }, 10000)

    // 3️⃣ STUDIO
    const studioContainer = document.getElementById('studio')
    if (studioContainer) {
      const studioSection = renderStudioSectionFromAPI(content.studio ?? {})
      studioContainer.appendChild(studioSection)
    }

    // 4️⃣ TRUSTED
    const trustedContainer = document.getElementById('trusted')
    if (trustedContainer) {
      const trustedSection = renderTrustedSection(content.trusted ?? {})
      trustedContainer.appendChild(trustedSection)
    }

    // 5️⃣ SERVICES
    const servicesContainer = document.getElementById('services')
    if (servicesContainer && Array.isArray(content.services) && content.services.length > 0) {
      const servicesSection = renderServicesSectionFromAPI(content.services)
      servicesContainer.appendChild(servicesSection)
    }

    // 6️⃣ CONTACT
    const contactContainer = document.getElementById('contact')
    if (contactContainer) {
      const contactSection = await renderContactSectionFromAPI(content.contact ?? {})
      contactContainer.appendChild(contactSection)

      const contactForm = document.getElementById('contact-form') as HTMLFormElement
      if (contactForm) {
        handleContactFormSubmission(contactForm)
      }
    }

    // 7️⃣ FOOTER
    const footerContainer = document.getElementById('footer')
    if (footerContainer) {
      const footerSection = await renderFooterFromAPI(content.footer ?? {})
      footerContainer.appendChild(footerSection)
    }

    initSmoothScrolling()

  } catch (err) {
    console.error('❌ خطأ أثناء تحميل الصفحة:', err)
    app.appendChild(
      createComponent('<div class="text-center text-red-500 p-10">حدث خطأ أثناء تحميل الصفحة.</div>')
    )
  }
}


// عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', init)
