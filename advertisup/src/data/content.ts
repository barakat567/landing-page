export type Locale = 'en' | 'ar'

export type NavLink = { href: string; label: string }
export type Metric = { value: string; label: string }
export type ServiceFilter = { id: string; label: string }
export type ServiceItem = {
  title: string
  description: string
  image: string
  badge: string
  categories: string[]
}

export interface LandingContent {
  hero: any
  studio: any
  services: ServiceItem[]
  trusted: any
  contact: any
  clients: any[]
  locale: Locale
  direction: 'ltr' | 'rtl'
  footer: any
}

// =======================
// جلب البيانات من Laravel API
// =======================
export async function fetchLandingContent(): Promise<LandingContent> {
  try {
    const res = await fetch('http://127.0.0.1:8000/api/landing')
    if (!res.ok) throw new Error('Failed to load content from API')
    const data = await res.json()

    return {
      ...data,
      locale: data.locale ?? 'en',
      direction: data.direction ?? 'ltr',
      services: Array.isArray(data.services) ? data.services : [],
      clients: Array.isArray(data.clients) ? data.clients : [],
      footer: data.footer ?? {},
    }
  } catch (err) {
    console.error('Error fetching landing content:', err)
    // إعادة بيانات افتراضية بدل ما الفرونت ينهار
    return {
      hero: {},
      studio: {},
      services: [],
      trusted: {},
      contact: {},
      clients: [],
      footer: {},
      locale: 'en',
      direction: 'ltr',
    }
  }
}

// =======================
// أنواع إضافية
// =======================
export type ContactEntry = { label: string; href?: string }
export type ContactDetail = { heading: string; icon: string; entries: ContactEntry[] }
export type SocialLink = { label: string; href: string; icon: string }
export type FooterRow = { icon: string; entries: ContactEntry[] }

export type LanguageToggle = {
  label: string
  ariaLabel: string
  targetLocale: Locale
}

export type SEOContent = {
  title: string
  description: string
  keywords: string
  siteName: string
  twitterHandle: string
}

// =======================
// حالة Locale محلي
// =======================
let currentLocale: Locale = 'en'

export function setLocale(locale: Locale) {
  currentLocale = locale
}

export function getLocale(): Locale {
  return currentLocale
}
