@extends('layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('assets/index-xsbLNCvg.css') }}">
<script src="{{ asset('assets/index-BfrHQcNp.js') }}"></script>
<style>
:root {
  /* Dynamic Colors */
  --accent-primary: {{ $settings['primary_color'] ?? '#FF6B35' }};
  --accent-secondary: {{ $settings['secondary_color'] ?? '#FF8B42' }};
  --accent-tertiary: {{ $settings['accent_color'] ?? '#FFD23F' }};
  --accent-text: {{ $settings['accent_color'] ?? '#FFD23F' }};
  --text-primary: {{ $settings['text_primary'] ?? '#FFFFFF' }};
  --text-secondary: {{ $settings['text_secondary'] ?? '#F8F9FA' }};
  --background-primary: {{ $settings['background_primary'] ?? '#000000' }};
  --background-secondary: {{ $settings['background_secondary'] ?? '#1A1A1A' }};
  --surface-light: #FFFFFF;
}

#hero {
  position: relative;
  width: 100%;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.hero-title {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
}
</style>

<div class="landing-page">
    {{-- FIXED NAVIGATION --}}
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
                {{ \App\Models\Translation::getTranslation('home', app()->getLocale()) }}
              </a>
              <a href="#studio" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
                {{ \App\Models\Translation::getTranslation('studio', app()->getLocale()) }}
              </a>
              <a href="#services" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
                {{ \App\Models\Translation::getTranslation('services', app()->getLocale()) }}
              </a>
              <a href="#trusted" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
                {{ \App\Models\Translation::getTranslation('trusted', app()->getLocale()) }}
              </a>
              <a href="#contact" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
                {{ \App\Models\Translation::getTranslation('contact', app()->getLocale()) }}
              </a>
            </div>
          </div>

          <!-- Language Switcher -->
          <div class="flex items-center gap-2 ml-4">
            <a href="{{ route('lang.switch', 'ar') }}" class="px-3 py-1 rounded {{ app()->getLocale() === 'ar' ? 'bg-orange-500 text-white' : 'text-[var(--text-primary)]/70 hover:text-[var(--text-primary)]' }} transition-colors">
              عربي
            </a>
            <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded {{ app()->getLocale() === 'en' ? 'bg-orange-500 text-white' : 'text-[var(--text-primary)]/70 hover:text-[var(--text-primary)]' }} transition-colors">
              English
            </a>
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
              {{ \App\Models\Translation::getTranslation('home', app()->getLocale()) }}
            </a>
            <a href="#studio" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
              {{ \App\Models\Translation::getTranslation('studio', app()->getLocale()) }}
            </a>
            <a href="#services" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
              {{ \App\Models\Translation::getTranslation('services', app()->getLocale()) }}
            </a>
            <a href="#trusted" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
              {{ \App\Models\Translation::getTranslation('trusted', app()->getLocale()) }}
            </a>
            <a href="#contact" class="nav-link text-[var(--text-primary)] hover:text-[var(--accent-primary)] px-3 py-2 text-sm font-medium transition-colors duration-200">
              {{ \App\Models\Translation::getTranslation('contact', app()->getLocale()) }}
            </a>
          </div>
        </div>
      </div>
    </nav>

    {{-- 🎯 HERO SECTION --}}
    @if($hero)
    <section
      id="hero"
      class="relative min-h-[100vh] w-full overflow-hidden bg-black text-white"
      @if($hero->getFirstMediaUrl('background') && !$hero->video && !$hero->video_url) style="background-image: url('{{ $hero->getFirstMediaUrl('background') }}'); background-size: contain; background-position: center;" @endif
    >
      @if($hero->video || $hero->video_url)
        <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0">
          <source src="{{ $hero->video ?? $hero->video_url }}" type="video/mp4">
          <source src="{{ $hero->video ?? $hero->video_url }}" type="video/webm">
          <source src="{{ $hero->video ?? $hero->video_url }}" type="video/ogg">
          متصفحك لا يدعم تشغيل الفيديو.
        </video>
      @endif

      <div class="pointer-events-none absolute inset-0 z-5">
        <div class="hero-gradient absolute left-1/2 top-8 h-[720px] w-[720px] -translate-x-1/2 rounded-full"
          style="background: radial-gradient(circle, rgba(255,165,0,0.3) 0%, rgba(255,140,0,0.2) 50%, rgba(0,0,0,0) 100%);">
        </div>

        <div class="hero-gradient-secondary absolute right-0 top-24 h-[520px] w-[520px] translate-x-1/4 rounded-full"
          style="background: radial-gradient(circle, rgba(255,165,0,0.3) 0%, rgba(255,140,0,0.2) 50%, rgba(0,0,0,0) 100%);">
        </div>
      </div>

      <div class="relative z-10 mx-auto flex min-h-[100vh] max-w-4xl flex-col items-center justify-center px-6 pb-28 pt-36 text-center">
        @if($hero->badge)
          <span class="rounded-3xl bg-white/10 px-5 py-3 text-xs font-semibold uppercase tracking-[0.3em] text-white">{{ $hero->getTranslation('badge', app()->getLocale()) ?? $hero->badge }}</span>
        @endif

        <h1 class="hero-title mt-6 text-[40px] font-bold leading-tight sm:text-5xl lg:text-[65px] lg:leading-[1.05]" {{ $hero->title_color ? 'style="color: ' . $hero->title_color . '"' : '' }}>
          {!! str_replace(' that ', '<br>that ', $hero->titleHtml ?? $hero->title ?? '') !!}
        </h1>

        <p class="mt-6 max-w-lg text-base text-white/70 sm:text-lg">
          {{ $hero->getTranslation('description', app()->getLocale()) ?? $hero->description ?? '' }}
        </p>

      </div>

  @if($hero->currency1 || $hero->currency2 || $hero->currency3)
<div class="mt-16 px-16">
    <div class="flex justify-between w-full gap-10">
        @if($hero->currency1)
        <div class="text-center flex-1">
            <div class="text-xl text-white/80 font-medium">{{ $hero->currency1 }}</div>
        </div>
        @endif

        @if($hero->currency2)
        <div class="text-center flex-1">
            <div class="text-xl text-white/80 font-medium">{{ $hero->currency2 }}</div>
        </div>
        @endif

        @if($hero->currency3)
        <div class="text-center flex-1">
            <div class="text-xl text-white/80 font-medium">{{ $hero->currency3 }}</div>
        </div>
        @endif
    </div>
</div>
@endif



    @endif

    {{-- 🎨 STUDIO SECTION --}}
    @if($studio)
    <section id="studio" class="bg-black py-24 text-white" style="background-image: url('/studiobg.png'); background-size: cover; background-position: center;">
      <div class="container mx-auto px-6">
        <div class="flex flex-col gap-12 lg:flex-row lg:items-center lg:justify-between">
          <div class="lg:w-1/2">
            <h2 class="text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl">
              {{ $studio->getTranslation('title', app()->getLocale()) ?? $studio->title ?? 'Turning ideas into Masterpieces' }}
            </h2>
          </div>
          <div class="lg:w-1/2">
            <p class="max-w-lg text-base leading-relaxed text-white/70">
              {{ $studio->getTranslation('body', app()->getLocale()) ?? $studio->body ?? 'A advanced, full-service advertising agency that blends creativity with data. We craft campaigns that not only look good but also drive measurable results and conversions. Driven by creativity.' }}
            </p>
          </div>
        </div>

        <div class="mt-16 grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-7">
            <img
              src="{{ $studio->imageWide ?? '/Frame-w.svg' }}"
              class="w-full rounded-2xl object-cover"
              loading="lazy"
              decoding="async"
              alt="Studio work preview"
            />
          </div>
          <div class="col-span-12 md:col-span-5">
            <img
              src="{{ $studio->imageTall ?? '/Frame-h.svg' }}"
              class="w-full rounded-2xl object-cover"
              loading="lazy"
              decoding="async"
              alt="Studio work preview 2"
            />
          </div>
        </div>

        <div class="mt-12 text-center">
          <a href="{{ $studio->cta_link ?? '#' }}" class="inline-block rounded-full bg-[var(--accent-primary)] px-8 py-4 text-base font-semibold text-white transition hover:bg-[var(--accent-secondary)]">
            {{ $studio->getTranslation('cta_text', app()->getLocale()) ?? $studio->cta_text ?? 'A Full Service Advertising Agency' }}
          </a>
        </div>
      </div>
    </section>
    @endif

    {{-- 🚀 TRUSTED SECTION --}}
    @if($trusted && !empty($trusted->logos))
    <section id="trusted" class="bg-white py-24 text-neutral-900">
      <div class="container mx-auto px-6">
        <div class="flex flex-col gap-12 md:flex-row md:items-start md:justify-between">
          <h2 class="text-3xl font-semibold leading-tight text-neutral-900 sm:text-4xl">{{ $trusted->getTranslation('title', app()->getLocale()) ?? $trusted->title ?? 'They trusted us and we delivered.' }}</h2>
          <p class="max-w-lg text-base leading-relaxed text-neutral-600">{{ $trusted->getTranslation('description', app()->getLocale()) ?? $trusted->description ?? '' }}</p>
        </div>

        <div class="mt-16 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 md:grid-cols-4">
          @if(is_array($trusted->logos))
            @foreach($trusted->logos as $logo)
              <div class="flex items-center justify-center p-4">
                <img src="{{ $logo['image'] ?? '/placeholder.svg' }}" alt="{{ $logo['alt'] ?? 'Client logo' }}" class="h-12 w-auto object-contain" />
              </div>
            @endforeach
          @endif
        </div>
      </div>
    </section>
    @endif

    {{-- 🛠️ SERVICES SECTION --}}
    @if($services->count() > 0)
    <section id="services" class="bg-black py-40 text-white" style="background-image: url('/studiobg.png'); background-size: cover; background-position: center;">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-semibold leading-tight sm:text-5xl lg:text-6xl">
            {{ \App\Models\Translation::getTranslation('our_services', app()->getLocale()) }}
          </h2>
        </div>

        <!-- Categories -->
        <div class="flex justify-center gap-4 mb-16 flex-wrap">
          <button class="service-category-btn rounded-full px-5 py-2 text-sm font-medium transition bg-[var(--accent-primary)] text-white">
            {{ \App\Models\Translation::getTranslation('all', app()->getLocale()) }}
          </button>
          <button class="service-category-btn rounded-full px-5 py-2 text-sm font-medium transition bg-white/10 text-white/70 hover:bg-white/20">
            {{ \App\Models\Translation::getTranslation('events', app()->getLocale()) }}
          </button>
          <button class="service-category-btn rounded-full px-5 py-2 text-sm font-medium transition bg-white/10 text-white/70 hover:bg-white/20">
            {{ \App\Models\Translation::getTranslation('activations', app()->getLocale()) }}
          </button>
          <button class="service-category-btn rounded-full px-5 py-2 text-sm font-medium transition bg-white/10 text-white/70 hover:bg-white/20">
            {{ \App\Models\Translation::getTranslation('printings', app()->getLocale()) }}
          </button>
        </div>

        <div class="mt-16">
          <div class="services-slider relative">
            <div class="services-container grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="services-container">
              @foreach($services as $service)
                <div class="service-card" data-service-index="{{ $loop->index }}">
                  <div class="rounded-3xl bg-white/5 p-8 backdrop-blur-sm text-center hover:bg-white/10 transition-all duration-300 hover:scale-105 h-full">
                    <div class="mb-8">
                      <img
                        src="{{ $service->image_url ?? $service->image ?? '/placeholder.svg' }}"
                        alt="{{ $service->title ?? 'Service image' }}"
                        class="h-72 w-72 mx-auto rounded-3xl object-cover shadow-2xl"
                        loading="lazy"
                        decoding="async"
                      />
                    </div>
                    <h3 class="text-3xl font-bold text-white mb-6">{{ $service->getTranslation('title', app()->getLocale()) ?? $service->title ?? '' }}</h3>
                    <p class="text-lg text-white/80 leading-relaxed">{{ $service->getTranslation('description', app()->getLocale()) ?? $service->description ?? '' }}</p>
                  </div>
                </div>
              @endforeach
            </div>

            <!-- Navigation Buttons -->
            <div class="flex justify-center items-center gap-4 mt-12">
              <button id="prev-services" class="bg-white/10 hover:bg-white/20 text-white p-3 rounded-full transition-all duration-300 disabled:opacity-50" disabled>
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
              </button>

              <div class="flex gap-2" id="services-dots">
                <button class="w-3 h-3 rounded-full transition-all duration-300 bg-[var(--accent-primary)]" data-slide="0"></button>
                <button class="w-3 h-3 rounded-full transition-all duration-300 bg-white/30" data-slide="1"></button>
              </div>

              <button id="next-services" class="bg-white/10 hover:bg-white/20 text-white p-3 rounded-full transition-all duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>
    @endif

    {{-- 📞 CONTACT SECTION --}}
    @if($contact)
    <section id="contact" class="bg-[var(--surface-light)] py-24 text-neutral-900">
      <div class="container mx-auto flex flex-col gap-12 px-6">

        <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
          <h2 class="text-3xl font-semibold leading-tight text-neutral-900 sm:text-4xl">{{ \App\Models\Translation::getTranslation('get_in_touch', app()->getLocale()) }}</h2>
          <p class="max-w-lg text-base leading-relaxed text-neutral-600">{{ \App\Models\Translation::getTranslation('contact_description', app()->getLocale()) }}</p>
        </div>

        <div class="grid gap-10 rounded-[32px] border border-white bg-white/10 p-8 shadow-[0_45px_120px_-70px_rgba(17,24,39,0.35)] backdrop-blur-sm md:grid-cols-2 md:gap-12 md:p-12">

          <div class="space-y-8 text-sm text-neutral-700">
            <div>
              <p class="text-xs capitalize font-bold text-neutral-500">Contact Info</p>
              <div class="mt-4 space-y-2 text-base font-medium text-neutral-900">
                @if($contact->email)
                  <a href="mailto:{{ $contact->email }}" class="block transition hover:text-[var(--accent-secondary)]">{{ $contact->email }}</a>
                @endif
                @if($contact->phone)
                  <a href="tel:{{ $contact->phone }}" class="block transition hover:text-[var(--accent-secondary)]">{{ $contact->phone }}</a>
                @endif
                @if($contact->address)
                  <span class="block">{{ $contact->address }}</span>
                @endif
              </div>
            </div>
          </div>

          <div>
            <form class="space-y-5" novalidate id="contact-form" method="POST" action="{{ route('contact.submit') }}">
              @csrf
              <div class="space-y-4">
                <label class="contact-input-group">
                  <input class="contact-input" type="text" name="name" placeholder="{{ \App\Models\Translation::getTranslation('your_name', app()->getLocale()) }}" autocomplete="name" required />
                </label>
                <label class="contact-input-group">
                  <input class="contact-input" type="email" name="email" placeholder="{{ \App\Models\Translation::getTranslation('your_email', app()->getLocale()) }}" autocomplete="email" required />
                </label>
                <label class="contact-input-group contact-input-group--phone">
                  <input class="contact-input" type="tel" name="phone" placeholder="{{ \App\Models\Translation::getTranslation('your_phone', app()->getLocale()) }}" data-intl-phone data-initial-country="eg" />
                </label>
              </div>

              <label class="contact-input-group">
                <textarea name="message" rows="4" class="contact-input h-36 resize-none py-4" placeholder="{{ \App\Models\Translation::getTranslation('your_message', app()->getLocale()) }}"></textarea>
              </label>

              <div>
                <button type="submit" class="inline-flex h-12 items-center justify-center rounded-[14px] bg-[var(--accent-primary)] px-8 text-base font-semibold text-white transition hover:bg-[var(--accent-secondary)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--accent-secondary)]">
                  {{ \App\Models\Translation::getTranslation('send_message_btn', app()->getLocale()) }}
                </button>
              </div>
            </form>
          </div>

        </div>
      </div>
    </section>
    @endif

    {{-- 🌑 FOOTER --}}
    @if($footer)
    <footer class="bg-black py-16 text-white" style="background-image: url('/studiobg.png'); background-size: cover; background-position: center;">
      <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-5">
          <!-- Logo and Description -->
          <div>
            <a href="{{ auth()->check() ? '/admin' : '/' }}" class="text-xl font-bold text-white">{{ $footer->logo ?? 'AdvertisUp' }}</a>
            <p class="mt-4 text-sm leading-relaxed text-white/70">
              {{ $footer->getTranslation('description', app()->getLocale()) ?? $footer->description ?? 'A advanced, full-service advertising agency that blends creativity with data. We craft campaigns that not only look good but also drive measurable results and conversions. Driven by creativity.' }}
            </p>
          </div>

          <!-- Contact Info -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">{{ \App\Models\Translation::getTranslation('contact_us', app()->getLocale()) }}</h3>
            <div class="space-y-3">
              @if($footer->contactInfo && is_array($footer->contactInfo))
                @foreach($footer->contactInfo as $item)
                  <div class="flex items-center gap-3">
                    @if(isset($item['icon']))
                      @if(str_contains($item['icon'], 'phone'))
                        <img src="/footer/footer-phone.svg" alt="Phone" class="h-5 w-5" />
                      @elseif(str_contains($item['icon'], 'email'))
                        <img src="/footer/footer.svg" alt="Email" class="h-5 w-5" />
                      @elseif(str_contains($item['icon'], 'location'))
                        <img src="/footer/footer-location.svg" alt="Location" class="h-5 w-5" />
                      @elseif(str_contains($item['icon'], 'whatsapp'))
                        <img src="/footer/footer-whats.svg" alt="WhatsApp" class="h-5 w-5" />
                      @else
                        <img src="/footer/footer.svg" alt="{{ $item['label'] ?? '' }}" class="h-5 w-5" />
                      @endif
                    @endif
                    <span class="text-sm text-white/70">{{ $item['text'] ?? '' }}</span>
                  </div>
                @endforeach
              @endif
            </div>
          </div>

          <!-- Navigation Links -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">{{ \App\Models\Translation::getTranslation('quick_links', app()->getLocale()) }}</h3>
            <ul class="space-y-3">
              @if($footer->navLinks && is_array($footer->navLinks))
                @foreach($footer->navLinks as $link)
                  <li>
                    <a href="{{ $link['href'] ?? '#' }}" class="text-sm text-white/70 transition hover:text-white">{{ \App\Models\Translation::getTranslation($link['label'], app()->getLocale()) }}</a>
                  </li>
                @endforeach
              @endif
              @auth
                <li>
                  <a href="/admin" class="text-sm text-white/70 transition hover:text-white">Dashboard</a>
                </li>
              @endauth
            </ul>
          </div>

          <!-- Social Links -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">{{ \App\Models\Translation::getTranslation('follow_us', app()->getLocale()) }}</h3>
            <div class="flex gap-4">
              @if($footer->socialLinks && is_array($footer->socialLinks))
                @foreach($footer->socialLinks as $link)
                  <a href="{{ $link['href'] ?? '#' }}" aria-label="{{ $link['label'] ?? 'Social link' }}" class="text-white/70 transition hover:text-white">
                    @if(isset($link['icon']) || isset($link['label']))
                      @php $iconOrLabel = strtolower($link['icon'] ?? $link['label'] ?? ''); @endphp
                      @if(str_contains($iconOrLabel, 'facebook'))
                        <img src="/footer/footer-face.svg" alt="Facebook" class="h-5 w-5" />
                      @elseif(str_contains($iconOrLabel, 'twitter') || str_contains($iconOrLabel, 'x'))
                        <img src="/footer/footer-x.svg" alt="Twitter/X" class="h-5 w-5" />
                      @elseif(str_contains($iconOrLabel, 'linkedin'))
                        <img src="/footer/footer-in.svg" alt="LinkedIn" class="h-5 w-5" />
                      @elseif(str_contains($iconOrLabel, 'whatsapp'))
                        <img src="/footer/footer-whats.svg" alt="WhatsApp" class="h-5 w-5" />
                      @else
                        <img src="/footer/footer.svg" alt="{{ $link['label'] ?? '' }}" class="h-5 w-5" />
                      @endif
                    @endif
                  </a>
                @endforeach
              @endif
            </div>
          </div>

          <!-- Newsletter/Extra -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">{{ \App\Models\Translation::getTranslation('more', app()->getLocale()) }}</h3>
            <p class="text-sm leading-relaxed text-white/70">
              {{ \App\Models\Translation::getTranslation('newsletter_text', app()->getLocale()) }}
            </p>
          </div>
        </div>

        <div class="mt-12 border-t border-white/10 pt-8 text-center text-sm text-white/50">
          <p>{{ $footer->getTranslation('copyright', app()->getLocale()) ?? $footer->copyright ?? '© ' . date('Y') . ' ' . ($footer->logo ?? 'AdvertisUp') . '. All rights reserved.' }}</p>
        </div>
      </div>
    </footer>
    @else
    <footer>
      <div class="container">
        <p>&copy; {{ date('Y') }} Your Company. All rights reserved.</p>
      </div>
    </footer>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // Navigation functionality
    // Smooth scrolling functionality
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

    // Services slider
    const container = document.getElementById('services-container');
    const prevBtn = document.getElementById('prev-services');
    const nextBtn = document.getElementById('next-services');
    const dots = document.querySelectorAll('#services-dots button');

    if (container && prevBtn && nextBtn) {
      let currentSlide = 0;
      const totalSlides = 2; // 2 slides: [0,1] and [2]
      const serviceCards = container.querySelectorAll('.service-card');

      function updateSlider() {
        // Show all services at once (all 3 side by side)
        serviceCards.forEach((card) => {
          card.style.display = 'block';
        });

        // Hide navigation buttons and dots since we're showing all services
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
        const dotsContainer = document.getElementById('services-dots');
        if (dotsContainer) dotsContainer.style.display = 'none';
      }

      // Initialize - show all services
      updateSlider();

      nextBtn.addEventListener('click', () => {
        if (currentSlide < totalSlides - 1) {
          currentSlide++;
          updateSlider();
        }
      });

      prevBtn.addEventListener('click', () => {
        if (currentSlide > 0) {
          currentSlide--;
          updateSlider();
        }
      });

      dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
          currentSlide = index;
          updateSlider();
        });
      });
    }

    // Category filtering
    const categoryButtons = document.querySelectorAll('.service-category-btn');
    const serviceCards = document.querySelectorAll('.service-card');

    categoryButtons.forEach(button => {
      button.addEventListener('click', () => {
        const category = button.getAttribute('data-category');

        // Update active button
        categoryButtons.forEach(btn => {
          btn.classList.remove('bg-[var(--accent-primary)]', 'text-white');
          btn.classList.add('bg-white/10', 'text-white/70');
        });
        button.classList.remove('bg-white/10', 'text-white/70');
        button.classList.add('bg-[var(--accent-primary)]', 'text-white');

        // Filter services
        serviceCards.forEach(card => {
          if (category === 'all') {
            card.style.display = 'block';
          } else {
            // For now, show all since we don't have category data
            card.style.display = 'block';
          }
        });
      });
    });

    // Initialize phone input
    const phoneInput = document.querySelector('input[data-intl-phone]');
    if (phoneInput) {
      window.intlTelInput(phoneInput, {
        initialCountry: 'eg',
        utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js'
      });
    }

});

// Show success or error alerts
@if(session('success'))
    alert('{{ session('success') }}');
@endif

@if($errors->any())
    alert('{{ $errors->first() }}');
@endif
</script>
@endsection
