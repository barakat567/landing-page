export type SliderControls = {
  container: HTMLElement
  viewport: HTMLElement
  track: HTMLElement
  slides: HTMLElement[]
  tabs: HTMLElement[]
  nextBtn: HTMLButtonElement | null
  prevBtn: HTMLButtonElement | null
}

export function createSliderControls(container: HTMLElement): SliderControls | null {
  const viewport = container.querySelector<HTMLElement>('[data-slider-viewport]')
  const track = container.querySelector<HTMLElement>('[data-slider-track]')
  const slides = Array.from(container.querySelectorAll<HTMLElement>('[data-slider-slide]'))
  const tabs = Array.from(container.querySelectorAll<HTMLElement>('[data-slider-tab]'))
  const nextBtn = container.querySelector<HTMLButtonElement>('[data-slider-next]')
  const prevBtn = container.querySelector<HTMLButtonElement>('[data-slider-prev]')

  if (!viewport || !track || slides.length === 0) {
    return null
  }

  return { container, viewport, track, slides, tabs, nextBtn, prevBtn }
}

export function setActiveState(elements: HTMLElement[], activeIndex: number) {
  elements.forEach((element, index) => {
    element.dataset.active = index === activeIndex ? 'true' : 'false'
  })
}

export function clampIndex(index: number, count: number) {
  if (count === 0) return 0
  return Math.max(0, Math.min(index, count - 1))
}
