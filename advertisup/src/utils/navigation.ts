let teardownNavigation: (() => void) | null = null

export function initializeNavigation(header: HTMLElement) {
  teardownNavigation?.()

  const toggle = header.querySelector<HTMLButtonElement>('[data-nav-toggle]')
  const panel = header.querySelector<HTMLElement>('[data-nav-panel]')

  if (!toggle || !panel) {
    return
  }

  const closePanel = () => {
    panel.classList.add('hidden')
    toggle.setAttribute('aria-expanded', 'false')
  }

  const handleToggleClick = () => {
    const isHidden = panel.classList.toggle('hidden')
    toggle.setAttribute('aria-expanded', (!isHidden).toString())
  }

  const handleDocumentClick = (event: MouseEvent) => {
    if (!header.contains(event.target as Node)) {
      closePanel()
    }
  }

  toggle.addEventListener('click', handleToggleClick)

  const linkHandlers: Array<{ element: HTMLAnchorElement; handler: () => void }> = []

  panel.querySelectorAll<HTMLAnchorElement>('a[href^="#"]').forEach((link) => {
    const handler = () => closePanel()
    link.addEventListener('click', handler)
    linkHandlers.push({ element: link, handler })
  })

  document.addEventListener('click', handleDocumentClick)

  teardownNavigation = () => {
    toggle.removeEventListener('click', handleToggleClick)
    linkHandlers.forEach(({ element, handler }) => element.removeEventListener('click', handler))
    document.removeEventListener('click', handleDocumentClick)
  }
}
