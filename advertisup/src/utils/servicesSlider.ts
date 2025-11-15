import { clampIndex, createSliderControls, setActiveState } from './slider'

function getSlideCategories(slide: HTMLElement) {
  return (slide.dataset.categories || '')
    .split(',')
    .map((category) => category.trim())
    .filter(Boolean)
}

export function initializeServicesSlider(root: HTMLElement) {
  const controls = createSliderControls(root)
  if (!controls) return

  let activeCategory = controls.tabs[0]?.dataset.category || ''
  let currentIndex = 0
  let visibleSlides: HTMLElement[] = []

  const updateVisibleSlides = () => {
    visibleSlides = controls.slides.filter((slide) => {
      if (!activeCategory || activeCategory === 'all') return true
      const categories = getSlideCategories(slide)
      return categories.includes(activeCategory)
    })

    controls.slides.forEach((slide) => {
      const isVisible = visibleSlides.includes(slide)
      slide.classList.toggle('hidden', !isVisible)
      if (!isVisible) {
        slide.dataset.active = 'false'
      }
    })

    currentIndex = clampIndex(currentIndex, visibleSlides.length)
    if (visibleSlides.length === 0) {
      controls.viewport.scrollTo({ left: 0, behavior: 'auto' })
    }
    updateActiveState('auto')
  }

  const updateActiveState = (behavior: ScrollBehavior = 'smooth') => {
    setActiveState(
      controls.tabs,
      controls.tabs.findIndex((tab) => tab.dataset.category === activeCategory),
    )
    setActiveState(visibleSlides, currentIndex)

    if (controls.prevBtn) {
      controls.prevBtn.disabled = currentIndex <= 0
    }
    if (controls.nextBtn) {
      controls.nextBtn.disabled = currentIndex >= visibleSlides.length - 1
    }

    const target = visibleSlides[currentIndex]
    if (target) {
      controls.viewport.scrollTo({ left: target.offsetLeft, behavior })
    }
  }

  controls.tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const category = tab.dataset.category || ''
      if (category === activeCategory) return
      activeCategory = category
      currentIndex = 0
      updateVisibleSlides()
    })
  })

  controls.nextBtn?.addEventListener('click', () => {
    currentIndex = clampIndex(currentIndex + 1, visibleSlides.length)
    updateActiveState()
  })

  controls.prevBtn?.addEventListener('click', () => {
    currentIndex = clampIndex(currentIndex - 1, visibleSlides.length)
    updateActiveState()
  })

  // Initialize
  updateVisibleSlides()
}

