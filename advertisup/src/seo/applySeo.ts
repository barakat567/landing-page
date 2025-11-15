import { canonicalUrl, defaultAuthor, defaultIconHref } from './config'

type MetaDescriptor =
  | {
      name: string
      content: string
    }
  | {
      property: string
      content: string
    }

type LinkDescriptor = {
  rel: string
  href: string
}

function ensureMetaTag(descriptor: MetaDescriptor) {
  const selector = 'name' in descriptor ? `meta[name="${descriptor.name}"]` : `meta[property="${descriptor.property}"]`
  let element = document.head.querySelector<HTMLMetaElement>(selector)

  if (!element) {
    element = document.createElement('meta')
    if ('name' in descriptor) {
      element.setAttribute('name', descriptor.name)
    } else {
      element.setAttribute('property', descriptor.property)
    }
    document.head.append(element)
  }

  element.setAttribute('content', descriptor.content)
}

function ensureLinkTag(descriptor: LinkDescriptor) {
  const selector = `link[rel="${descriptor.rel}"]`
  let element = document.head.querySelector<HTMLLinkElement>(selector)

  if (!element) {
    element = document.createElement('link')
    element.setAttribute('rel', descriptor.rel)
    document.head.append(element)
  }

  element.setAttribute('href', descriptor.href)
}

export function applySeo() {
  const seo = {
    title: 'AdvertisUp - Advanced Advertising Agency',
    description: 'A advanced, full-service advertising agency that blends creativity with data.',
    keywords: 'advertising, marketing, digital, agency',
    siteName: 'AdvertisUp',
    twitterHandle: '@advertisup'
  }

  document.title = seo.title

  const metaDescriptors: MetaDescriptor[] = [
    { name: 'description', content: seo.description },
    { name: 'keywords', content: seo.keywords },
    { name: 'author', content: defaultAuthor },
    { property: 'og:title', content: seo.title },
    { property: 'og:description', content: seo.description },
    { property: 'og:type', content: 'website' },
    { property: 'og:url', content: canonicalUrl },
    { property: 'og:site_name', content: seo.siteName },
    { name: 'twitter:card', content: 'summary_large_image' },
    { name: 'twitter:title', content: seo.title },
    { name: 'twitter:description', content: seo.description },
    { name: 'twitter:site', content: seo.twitterHandle },
  ]

  const linkDescriptors: LinkDescriptor[] = [
    { rel: 'canonical', href: canonicalUrl },
    { rel: 'icon', href: defaultIconHref },
  ]

  metaDescriptors.forEach(ensureMetaTag)
  linkDescriptors.forEach(ensureLinkTag)
}

