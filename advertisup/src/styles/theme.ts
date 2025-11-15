export const theme = {
  surfaces: {
    dark: 'linear-gradient(160deg, #0b0503 0%, #1d0a07 45%, #090302 100%)',
    service:
      'radial-gradient(circle at 20% 20%, rgba(255, 102, 54, 0.38) 0%, transparent 55%), radial-gradient(circle at 80% 10%, rgba(255, 138, 61, 0.35) 0%, transparent 45%), #070302',
    footer:
      'radial-gradient(circle at 0% 100%, rgba(255, 102, 54, 0.22) 0%, transparent 55%), radial-gradient(circle at 90% 0%, rgba(255, 138, 61, 0.3) 0%, transparent 45%), #050202',
    light: '#F3F2EE',
    lightSoft: '#fdfaf6',
    sectionWarm: '#120805',
    panelWarm: 'rgba(16, 7, 5, 0.7)',
    panelStrong: 'rgba(8, 4, 2, 0.92)',
    overlayBottom: 'rgba(8, 4, 2, 0.9)',
  },
  colors: {
    dark: {
      900: '#080402',
      800: '#140805',
      700: '#1c0b07',
      600: '#2a1109',
      500: '#3b160a',
    },
    accent: {
      primary: '#EA5F29',
      secondary: '#ff8a3d',
      highlight: '#ff944d',
      muted: '#ffb860',
      solid: '#ff6f32',
      tint: '#ffede0',
      tintHover: '#ffd9c2',
      text:'#EEF2F6',
      focusRing: 'rgba(255, 148, 77, 0.4)',
      shadowStrong: 'rgba(255, 102, 54, 0.8)',
      shadowSoft: 'rgba(255, 138, 61, 0.6)',
      glowPrimary: 'rgba(255, 102, 54, 0.55)',
      glowSecondary: 'rgba(255, 138, 61, 0.45)',
    },
    light: {
      base: '#f6f2ed',
      soft: '#fdfaf6',
    },
    neutral: {
      white: '#ffffff',
      black: '#050202',
      slate: '#f5f5f5',
    },
  },
}

export type Theme = typeof theme
