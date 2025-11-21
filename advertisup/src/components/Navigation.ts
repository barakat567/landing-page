import { createComponent } from '../utils/dom'

export function renderNavigation() {
  return createComponent<HTMLElement>(`
    <nav class="fixed top-0 left-0 right-0 z-50 bg-transparent backdrop-blur-md border-b border-white/10">
      <div class="container mx-auto px-6">
        <div class="flex items-center justify-between h-16">
          <!-- Logo -->
          <div class="flex-shrink-0">
            <a href="#hero" class="text-2xl font-bold text-[var(--text-primary)] hover:text-[var(--accent-primary)] transition-colors">
              AdvertisUp
            </a>
          </div>

          <!-- Navigation Links -->
          <div class="hidden md:block">
            <div class="ml-10 flex items-baseline space-x-8">
              <a href="#hero" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
                Home
              </a>
              <a href="#studio" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
                Studio
              </a>
              <a href="#services" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
                Services
              </a>
              <a href="#trusted" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
                Trusted
              </a>
              <a href="#contact" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
                Contact
              </a>
            </div>
          </div>


          <!-- Mobile menu button -->
          <div class="md:hidden">
            <button id="mobile-menu-button" class="text-[var(--text-primary)] hover:text-[var(--accent-primary)] p-2">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
              </svg>
            </button>
          </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4">
          <div class="flex flex-col space-y-2">
            <a href="#hero" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
              Home
            </a>
            <a href="#studio" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
              Studio
            </a>
            <a href="#services" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
              Services
            </a>
            <a href="#trusted" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
              Trusted
            </a>
            <a href="#contact" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
              Contact
            </a>

          </div>
        </div>
      </div>
    </nav>
  `)
}

// Smooth scrolling functionality
export function initSmoothScrolling() {
  document.addEventListener('click', (e) => {
    const target = e.target as HTMLElement
    if (target.classList.contains('nav-link')) {
      e.preventDefault()
      const href = target.getAttribute('href')
      if (href && href.startsWith('#')) {
        const element = document.querySelector(href)
        if (element) {
          const navHeight = 64 // Height of fixed nav
          const elementPosition = element.getBoundingClientRect().top
          const offsetPosition = elementPosition + window.pageYOffset - navHeight

          window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
          })
        }
      }
    }
  })

  // Mobile menu toggle
  const mobileMenuButton = document.getElementById('mobile-menu-button')
  const mobileMenu = document.getElementById('mobile-menu')

  if (mobileMenuButton && mobileMenu) {
    mobileMenuButton.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden')
    })
  }

  // Close mobile menu when clicking a link
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
      if (mobileMenu) {
        mobileMenu.classList.add('hidden')
      }
    })
  })

  // Update active nav link on scroll
  function updateActiveNavLink() {
    const sections = document.querySelectorAll('section[id]')
    const navLinks = document.querySelectorAll('.nav-link')

    let current = ''
    sections.forEach(section => {
      const sectionTop = (section as HTMLElement).offsetTop - 100
      if (window.pageYOffset >= sectionTop) {
        current = section.getAttribute('id') || ''
      }
    })

    navLinks.forEach(link => {
      link.classList.remove('text-[var(--accent-primary)]')
      link.classList.add('text-[var(--text-primary)]')
      if (link.getAttribute('href') === `#${current}`) {
        link.classList.remove('text-[var(--text-primary)]')
        link.classList.add('text-[var(--accent-primary)]')
      }
    })
  }

  window.addEventListener('scroll', updateActiveNavLink)
  updateActiveNavLink() // Initial call
}