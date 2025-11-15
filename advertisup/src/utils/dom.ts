export function createComponent<T extends Element = HTMLElement>(markup: string): T {
  const template = document.createElement('template')
  template.innerHTML = markup.trim()
  const element = template.content.firstElementChild

  if (!element) {
    throw new Error('Failed to create element from markup')
  }

  return element as T
}
