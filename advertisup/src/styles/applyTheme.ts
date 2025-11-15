import { theme } from './theme'

const cssVarMap: Record<string, string> = {
  '--surface-dark': theme.surfaces.dark,
  '--surface-service': theme.surfaces.service,
  '--surface-footer': theme.surfaces.footer,
  '--surface-light': theme.surfaces.light,
  '--surface-light-soft': theme.surfaces.lightSoft,
  '--surface-warm': theme.surfaces.sectionWarm,
  '--surface-panel': theme.surfaces.panelWarm,
  '--surface-panel-strong': theme.surfaces.panelStrong,
  '--surface-overlay-bottom': theme.surfaces.overlayBottom,
  '--accent-primary': theme.colors.accent.primary,
  '--accent-secondary': theme.colors.accent.secondary,
  '--accent-highlight': theme.colors.accent.highlight,
  '--accent-muted': theme.colors.accent.muted,
  '--accent-solid': theme.colors.accent.solid,
  '--accent-tint': theme.colors.accent.tint,
  '--accent-tint-hover': theme.colors.accent.tintHover,
  '--accent-focus-ring': theme.colors.accent.focusRing,
  '--accent-shadow-strong': theme.colors.accent.shadowStrong,
  '--accent-shadow-soft': theme.colors.accent.shadowSoft,
  '--accent-glow-primary': theme.colors.accent.glowPrimary,
  '--accent-glow-secondary': theme.colors.accent.glowSecondary,
  '--neutral-white': theme.colors.neutral.white,
  '--neutral-black': theme.colors.neutral.black,
  '--light-base': theme.colors.light.base,
  '--light-soft': theme.colors.light.soft,
  '--dark-900': theme.colors.dark[900],
  '--dark-800': theme.colors.dark[800],
  '--dark-700': theme.colors.dark[700],
  '--dark-600': theme.colors.dark[600],
  '--dark-500': theme.colors.dark[500],
}

export function applyThemeColors() {
  const root = document.documentElement
  Object.entries(cssVarMap).forEach(([name, value]) => {
    root.style.setProperty(name, value)
  })
}

