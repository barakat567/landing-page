(function(){const a=document.createElement("link").relList;if(a&&a.supports&&a.supports("modulepreload"))return;for(const t of document.querySelectorAll('link[rel="modulepreload"]'))n(t);new MutationObserver(t=>{for(const s of t)if(s.type==="childList")for(const r of s.addedNodes)r.tagName==="LINK"&&r.rel==="modulepreload"&&n(r)}).observe(document,{childList:!0,subtree:!0});function i(t){const s={};return t.integrity&&(s.integrity=t.integrity),t.referrerPolicy&&(s.referrerPolicy=t.referrerPolicy),t.crossOrigin==="use-credentials"?s.credentials="include":t.crossOrigin==="anonymous"?s.credentials="omit":s.credentials="same-origin",s}function n(t){if(t.ep)return;t.ep=!0;const s=i(t);fetch(t.href,s)}})();function l(e){const a=document.createElement("template");a.innerHTML=e.trim();const i=a.content.firstElementChild;if(!i)throw new Error("Failed to create element from markup");return i}function v(e){const{logo:a="AdvertisUp",navLinks:i=[],cta_text:n="Let's Talk",cta_link:t="#contact"}=e??{},s=i.map(r=>`
        <li>
          <a href="${r.href}" class="text-sm font-medium text-white/70 transition hover:text-white">${r.label}</a>
        </li>
      `).join("");return l(`
    <header class="absolute inset-x-0 top-0 z-50 py-10">
      <div class="container mx-auto flex items-center justify-between px-6">
        <a href="/" class="text-xl font-bold text-white">${a}</a>
        <nav class="hidden md:block">
          <ul class="flex gap-8">
            ${s}
          </ul>
        </nav>
        <a href="${t}" class="hidden rounded-full bg-[var(--accent-primary)] px-6 py-3 text-sm font-medium text-white transition hover:bg-[var(--accent-secondary)] md:inline-block">
          ${n}
        </a>
        <button class="md:hidden">
          <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </header>
  `)}function f(e){if(!e)return l('<section id="hero"></section>');const a=e.metrics&&e.metrics.length>0?e.metrics.map((i,n)=>`
          <div class="flex w-full flex-col items-center gap-2 text-center text-white/80 md:w-auto md:flex-1 ${n>0?"md:border-s md:border-white/10 md:ps-8":""}">
            <span class="text-lg font-semibold text-white">${i.value}</span>
            <span class="text-sm text-white/60">${i.label}</span>
          </div>
        `).join(""):"";return l(`
    <section
      id="hero"
      class="relative min-h-[100vh] overflow-hidden bg-[url('/hero.svg')] bg-cover bg-center bg-no-repeat text-white"
    >
      <div class="pointer-events-none absolute inset-0">
        <div class="hero-gradient absolute left-1/2 top-8 h-[720px] w-[720px] -translate-x-1/2 rounded-full blur-[180px]" style="background: radial-gradient(circle, rgba(255,165,0,0.5) 0%, rgba(255,140,0,0.3) 50%, rgba(0,0,0,0) 100%);"></div>
        <div class="hero-gradient-secondary absolute right-0 top-24 h-[520px] w-[520px] translate-x-1/4 rounded-full blur-[160px]" style="background: radial-gradient(circle, rgba(255,165,0,0.5) 0%, rgba(255,140,0,0.3) 50%, rgba(0,0,0,0) 100%);"></div>
      </div>

      <div class="relative mx-auto flex min-h-[100vh] max-w-4xl flex-col items-center justify-center px-6 pb-28 pt-36 text-center">
        ${e.badge?`<span class="rounded-3xl bg-white/10 px-5 py-3 text-xs font-semibold uppercase tracking-[0.3em] text-[var(--accent-text)]">${e.badge}</span>`:""}

        <h1 class="mt-6 text-[40px] font-semibold leading-tight sm:text-5xl lg:text-[65px] lg:leading-[1.05]">
          ${e.titleHtml||e.title||""}
        </h1>

        <p class="mt-6 max-w-lg text-base text-white/70 sm:text-lg">
          ${e.description||""}
        </p>

      </div>

      ${a?`<div class="absolute bottom-0 left-1/2 flex w-full -translate-x-1/2 flex-col items-center gap-6 px-6 pb-16 md:flex-row md:justify-between">${a}</div>`:""}

      <div class="absolute bottom-16 right-6 animate-bounce sm:right-14">
        <a
          href="#work"
          class="inline-flex h-14 w-14 items-center justify-center rounded-full border border-white/20 bg-white/5 text-white transition hover:border-white/40 hover:bg-white/10"
          aria-label="${e.scrollLabel||"Scroll down"}"
        >
          <span class="text-xl">&darr;</span>
        </a>
      </div>

      <div class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-black to-transparent"></div>
    </section>
  `)}function b(e){return l(e?`
    <section id="work" class="bg-black py-24 text-white">
      <div class="container mx-auto px-6">
        <div class="flex flex-col gap-12 lg:flex-row lg:items-center lg:justify-between">
          <div class="lg:w-1/2">
            <h2 class="text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl">
              ${e.title||"Turning ideas into Masterpieces"}
            </h2>
          </div>
          <div class="lg:w-1/2">
            <p class="max-w-lg text-base leading-relaxed text-white/70">
              ${e.body||"A advanced, full-service advertising agency that blends creativity with data. We craft campaigns that not only look good but also drive measurable results and conversions. Driven by creativity."}
            </p>
          </div>
        </div>

        <div class="mt-16 grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-7">
            <img
              src="${e.imageWide||"/studio-wide.jpg"}"
              class="w-full rounded-2xl object-cover"
              loading="lazy"
              decoding="async"
              alt="Studio work preview"
            />
          </div>
          <div class="col-span-12 md:col-span-5">
            <img
              src="${e.imageTall||"/studio-tall.jpg"}"
              class="w-full rounded-2xl object-cover"
              loading="lazy"
              decoding="async"
              alt="Studio work preview 2"
            />
          </div>
        </div>

        <div class="mt-12 text-center">
          <a href="${e.cta_link||"#"}" class="inline-block rounded-full bg-[var(--accent-primary)] px-8 py-4 text-base font-semibold text-white transition hover:bg-[var(--accent-secondary)]">
            ${e.cta_text||"A Full Service Advertising Agency"}
          </a>
        </div>
      </div>
    </section>
  `:'<section id="work"></section>')}function y(e){if(!Array.isArray(e)||e.length===0)return l('<section id="services"></section>');const i=["All","Events","Activations","Printings"].map((t,s)=>`
        <button
          class="service-category-btn rounded-full px-5 py-2 text-sm font-medium transition ${s===0?"bg-[var(--accent-primary)] text-white":"bg-white/10 text-white/70 hover:bg-white/20"}"
          data-category="${t.toLowerCase()}"
        >
          ${t}
        </button>
      `).join(""),n=e.map(t=>`
        <div class="service-card rounded-3xl bg-white/5 p-6 backdrop-blur-sm" data-category="${t.category?t.category.toLowerCase():"all"}">
          <img
            src="${t.image||"/placeholder.svg"}"
            alt="${t.title||"Service image"}"
            class="h-48 w-full rounded-2xl object-cover"
            loading="lazy"
            decoding="async"
          />
          <h3 class="mt-6 text-xl font-semibold text-white">${t.title||""}</h3>
          <p class="mt-2 text-base text-white/70">${t.description||""}</p>
        </div>
      `).join("");return l(`
    <section id="services" class="bg-black py-24 text-white">
      <div class="container mx-auto px-6">
        <div class="flex flex-col gap-12 md:flex-row md:items-start md:justify-between">
          <h2 class="text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl">
            Our Services
          </h2>
          <div class="flex flex-wrap gap-3">
            ${i}
          </div>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
          ${n}
        </div>
      </div>
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          const buttons = document.querySelectorAll('.service-category-btn');
          const serviceCards = document.querySelectorAll('.service-card');

          buttons.forEach(button => {
            button.addEventListener('click', () => {
              buttons.forEach(btn => btn.classList.remove('bg-[var(--accent-primary)]', 'text-white'));
              buttons.forEach(btn => btn.classList.add('bg-white/10', 'text-white/70', 'hover:bg-white/20'));

              button.classList.remove('bg-white/10', 'text-white/70', 'hover:bg-white/20');
              button.classList.add('bg-[var(--accent-primary)]', 'text-white');

              const category = button.dataset.category;

              serviceCards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                  card.style.display = 'block';
                } else {
                  card.style.display = 'none';
                }
              });
            });
          });
        });
      <\/script>
    </section>
  `)}function w(e){if(!e)return l('<section id="trusted"></section>');const{title:a="They trusted us and we delivered.",description:i="",logos:n=[]}=e??{},t=Array.isArray(n)?n.map(s=>`
            <div class="flex items-center justify-center p-4">
              <img src="${s.image||"/placeholder.svg"}" alt="${s.alt||"Client logo"}" class="h-12 w-auto object-contain" />
            </div>
          `).join(""):"";return l(`
    <section id="trusted" class="bg-[var(--surface-light)] py-24 text-neutral-900">
      <div class="container mx-auto px-6">
        <div class="flex flex-col gap-12 md:flex-row md:items-start md:justify-between">
          <h2 class="text-3xl font-semibold leading-tight text-neutral-900 sm:text-4xl">${a}</h2>
          <p class="max-w-lg text-base leading-relaxed text-neutral-600">${i}</p>
        </div>

        <div class="mt-16 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
          ${t}
        </div>
      </div>
    </section>
  `)}function $(e){if(!e)return l('<footer id="footer"></footer>');const{logo:a="AdvertisUp",description:i="A advanced, full-service advertising agency that blends creativity with data. We craft campaigns that not only look good but also drive measurable results and conversions. Driven by creativity.",contactInfo:n=[],socialLinks:t=[],navLinks:s=[]}=e??{},r=new Date().getFullYear(),d=Array.isArray(n)?n.map(c=>`
            <div class="flex items-center gap-3">
              <img src="${c.icon||"/placeholder.svg"}" alt="${c.label||"Icon"}" class="h-5 w-5" />
              <span class="text-sm text-white/70">${c.text||""}</span>
            </div>
          `).join(""):"",u=Array.isArray(t)?t.map(c=>`
            <a href="${c.href||"#"}" aria-label="${c.label||"Social link"}" class="text-white/70 transition hover:text-white">
              <img src="${c.icon||"/placeholder.svg"}" alt="${c.label||"Social icon"}" class="h-5 w-5" />
            </a>
          `).join(""):"",o=Array.isArray(s)?s.map(c=>`
            <li>
              <a href="${c.href||"#"}" class="text-sm text-white/70 transition hover:text-white">${c.label||""}</a>
            </li>
          `).join(""):"";return l(`
    <footer class="bg-black py-16 text-white">
      <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-4">
          <div>
            <a href="/" class="text-xl font-bold text-white">${a}</a>
            <p class="mt-4 text-sm leading-relaxed text-white/70">
              ${i}
            </p>
          </div>

          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">Contact Info</h3>
            <div class="space-y-3">
              ${d}
            </div>
            <p class="mt-4 text-sm leading-relaxed text-white/70">
              ${i}
            </p>
          </div>

          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">Quick Links</h3>
            <ul class="space-y-3">
              ${o}
            </ul>
            <p class="mt-4 text-sm leading-relaxed text-white/70">
              ${i}
            </p>
          </div>

          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-white">Follow Us</h3>
            <div class="flex gap-4">
              ${u}
            </div>
            <p class="mt-4 text-sm leading-relaxed text-white/70">
              ${i}
            </p>
          </div>

        </div>

        <div class="mt-12 border-t border-white/10 pt-8 text-center text-sm text-white/50">
          <p>© ${r} ${a}. All rights reserved.</p>
        </div>
      </div>
    </footer>
  `)}function k(e){if(!e)return l('<section id="contact"></section>');const{title:a="Let's Create Something Great Together",intro:i="Fill out the form below to start your next campaign, collaboration, or conversation. We look forward to hearing from you!",email:n="",phone:t="",address:s="",social:r=[],form:d={}}=e??{},{namePlaceholder:u="Your name",emailPlaceholder:o="Your email",phonePlaceholder:c="Your phone number",messagePlaceholder:g="Write your message here...",submitLabel:x="Send Message"}=d??{},h=`
    <div>
      <p class="text-xs capitalize font-bold text-neutral-500">Contact Info</p>
      <div class="mt-4 space-y-2 text-base font-medium text-neutral-900">
        ${n?`<a href="mailto:${n}" class="block transition hover:text-[var(--accent-secondary)]">${n}</a>`:""}
        ${t?`<a href="tel:${t}" class="block transition hover:text-[var(--accent-secondary)]">${t}</a>`:""}
        ${s?`<span class="block">${s}</span>`:""}
      </div>
    </div>
  `,m=Array.isArray(r)?r.map(p=>`
            <a
              href="${p?.href??"#"}"
              aria-label="${p?.label??"Social"}"
              class="group flex h-11 w-11 items-center justify-center rounded-full bg-neutral-900 text-white transition hover:bg-[var(--accent-secondary)]"
              target="_blank"
              rel="noreferrer noopener"
            >
              <img src="${p?.icon??"/placeholder.svg"}" alt="${p?.label??"Social"}" class="h-11 w-11 transition group-hover:scale-105" />
            </a>
          `).join(""):"";return l(`
    <section id="contact" class="bg-[var(--surface-light)] py-24 text-neutral-900">
      <div class="container mx-auto flex flex-col gap-12 px-6">

        <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
          <h2 class="text-3xl font-semibold leading-tight text-neutral-900 sm:text-4xl">${a}</h2>
          <p class="max-w-lg text-base leading-relaxed text-neutral-600">${i}</p>
        </div>

        <div class="grid gap-10 rounded-[32px] border border-white bg-white/10 p-8 shadow-[0_45px_120px_-70px_rgba(17,24,39,0.35)] backdrop-blur-sm md:grid-cols-2 md:gap-12 md:p-12">

          <div class="space-y-8 text-sm text-neutral-700">
            ${h}
            ${m?`
              <div>
                <p class="text-xs uppercase tracking-[0.32em] text-neutral-500">Follow Us</p>
                <div class="mt-4 flex gap-3">${m}</div>
              </div>
            `:""}
          </div>

          <form class="space-y-5" novalidate>
            <div class="space-y-4">
              <label class="contact-input-group">
                <input class="contact-input" type="text" name="name" placeholder="${u}" autocomplete="name" required />
              </label>
              <label class="contact-input-group">
                <input class="contact-input" type="email" name="email" placeholder="${o}" autocomplete="email" required />
              </label>
              <label class="contact-input-group contact-input-group--phone">
                <input class="contact-input" type="tel" name="phone" placeholder="${c}" data-intl-phone data-initial-country="eg" />
              </label>
            </div>

            <label class="contact-input-group">
              <textarea name="details" rows="4" class="contact-input h-36 resize-none py-4" placeholder="${g}"></textarea>
            </label>

            <div>
              <button type="submit" class="inline-flex h-12 items-center justify-center rounded-[14px] bg-[var(--accent-primary)] px-8 text-base font-semibold text-white transition hover:bg-[var(--accent-secondary)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--accent-secondary)]">
                ${x}
              </button>
            </div>
          </form>

        </div>
      </div>
    </section>
  `)}async function A(){try{const e=await fetch("http://localhost:8000/api/content");if(!e.ok)throw new Error("❌ Failed to fetch landing content");return await e.json()}catch(e){return console.error("❌ Error fetching landing content:",e),{}}}async function C(){const e=document.getElementById("app");if(!e)return;e.innerHTML=`
    <header id="header"></header>
    <section id="hero"></section>
    <section id="studio"></section>
    <section id="trusted"></section>
    <section id="services"></section>
    <section id="contact"></section>
    <section id="footer"></section>
  `;const a=await A();try{const i=document.getElementById("header");if(i){const o=v(a.hero??{});i.appendChild(o)}const n=document.getElementById("hero");if(n){const o=f(a.hero??{});n.appendChild(o)}const t=document.getElementById("studio");if(t){const o=b(a.studio??{});t.appendChild(o)}const s=document.getElementById("trusted");if(s){const o=w(a.trusted??{});s.appendChild(o)}const r=document.getElementById("services");if(r&&Array.isArray(a.services)&&a.services.length>0){const o=y(a.services);r.appendChild(o)}const d=document.getElementById("contact");if(d){const o=await k(a.contact??{});d.appendChild(o)}const u=document.getElementById("footer");if(u){const o=await $(a.footer??{});u.appendChild(o)}}catch(i){console.error("❌ خطأ أثناء تحميل الصفحة:",i),e.appendChild(l('<div class="text-center text-red-500 p-10">حدث خطأ أثناء تحميل الصفحة.</div>'))}}document.addEventListener("DOMContentLoaded",C);
