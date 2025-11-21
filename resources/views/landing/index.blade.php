@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
        color: #333;
    }

    .landing-page section {
        padding: 80px 0;
    }

    #hero {
        @if($hero && $hero->background_image)
            background-image: url('{{ $hero->background_image }}?v={{ $hero->updated_at->timestamp }}');
            background-size: cover;
            background-position: center;
        @else
            background: linear-gradient(135deg, #007bff, #6610f2);
        @endif
        color: white;
        position: relative;
        overflow: hidden;
    }

    #hero h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: {{ $hero ? ($hero->title_color ?? 'white') : 'white' }};
    }

    #hero h1 span {
        opacity: 0;
        animation: fadeInUp 0.8s ease-out forwards;
    }

    @for ($i = 0; $i < 20; $i++)
        #hero h1 span:nth-child({{ $i + 1 }}) {
            animation-delay: {{ $i * 0.1 }}s;
        }
    @endfor

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    #hero p {
        font-size: 1.25rem;
    }

    #hero .btn {
        font-size: 1.1rem;
        padding: 10px 25px;
        border-radius: 50px;
    }


    #contact {
        background-color: #fff;
        border-top: 1px solid #ddd;
    }

    footer {
        background: #212529;
        color: #aaa;
        padding: 30px 0;
        text-align: center;
    }
</style>

<div class="landing-page">

    {{-- 🎯 HERO SECTION --}}
    @if($hero)
    <section id="hero" class="text-center d-flex align-items-center justify-content-center">
        <!-- Language Switcher -->
        <div class="position-absolute top-0 end-0 p-3">
            <div class="d-flex">
                <a href="{{ route('lang.switch', 'en') }}" class="btn btn-sm btn-outline-light me-2 {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                <a href="{{ route('lang.switch', 'ar') }}" class="btn btn-sm btn-outline-light {{ app()->getLocale() == 'ar' ? 'active' : '' }}">AR</a>
            </div>
        </div>
        <div class="container">
            @if($hero->badge)
                <span class="badge bg-light text-dark mb-3 px-3 py-2">{{ $hero->badge }}</span>
            @endif

            <h1>{!! $hero->titleHtml ?? $hero->title ?? 'Welcome to Our Studio' !!}</h1>
            <p class="lead mb-4">{{ $hero->description ?? 'We create awesome digital experiences for modern businesses.' }}</p>

            @if($hero->metrics && is_array($hero->metrics))
                <div class="row justify-content-center mb-4">
                    @foreach($hero->metrics as $key => $value)
                        <div class="col-auto text-center mx-3">
                            <h3 class="fw-bold text-light">{{ $value }}</h3>
                            <p class="mb-0 text-light-50">{{ $key }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($hero->cta_text && $hero->cta_link)
                <a href="{{ $hero->cta_link }}" class="btn btn-light btn-lg shadow">
                    {{ $hero->cta_text }}
                </a>
            @endif

            @if($hero->scrollLabel)
                <div class="text-center mt-5">
                    <p class="text-light mb-2">{{ $hero->scrollLabel }}</p>
                    <i class="bi bi-chevron-down text-light fs-4"></i>
                </div>
            @endif

            @if($hero->currency1 || $hero->currency2 || $hero->currency3)
                <div class="mt-4">
                    @if($hero->currency1)
                        <span class="badge bg-light text-dark me-2">{{ $hero->currency1 }}</span>
                    @endif
                    @if($hero->currency2)
                        <span class="badge bg-light text-dark me-2">{{ $hero->currency2 }}</span>
                    @endif
                    @if($hero->currency3)
                        <span class="badge bg-light text-dark">{{ $hero->currency3 }}</span>
                    @endif
                </div>
            @endif
        </div>
    </section>
    @endif


    {{-- 🎨 STUDIO SECTION --}}
    @if($studio)
    <section id="studio" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">{{ $studio->title ?? 'Our Studio' }}</h2>
            <p class="text-muted mb-5">{{ $studio->body ?? 'Discover our creative space and innovative approach.' }}</p>
            @if($studio->image)
                <img src="{{ asset('storage/' . $studio->image) }}" alt="Studio Image" class="img-fluid rounded shadow mb-4" style="max-height: 400px;">
            @endif
        </div>
    </section>
    @endif

    {{-- 🚀 SERVICES SECTION --}}
    @if($services->count() > 0)
    <section id="services" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">خدماتنا</h2>
                <p class="text-muted">نقدم مجموعة شاملة من الخدمات الرقمية لتلبية احتياجات عملك</p>
            </div>
            <div class="row g-4">
                @foreach($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 shadow-sm hover-shadow">
                        @if($service->getFirstMediaUrl('image'))
                            <img src="{{ $service->getFirstMediaUrl('image') }}" class="card-img-top" alt="{{ $service->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $service->title }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($service->description, 100) }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 🏢 TRUSTED SECTION --}}
    @if($trusted && !empty($trusted->logos))
    <section id="trusted" class="bg-white py-5">
        <div class="container text-center">
            <h3 class="fw-bold mb-4">Trusted by Leading Companies</h3>
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-4">
                @php
                    $logos = json_decode($trusted->logos, true);
                @endphp
                @if(is_array($logos))
                    @foreach($logos as $logo)
                        <img src="{{ asset('storage/' . $logo) }}" alt="Logo" style="height:60px; object-fit:contain;">
                    @endforeach
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- 👥 CLIENTS SECTION --}}
    @if($clients->count() > 0)
    <section id="clients" class="py-5">
        <div class="container text-center">
            <h3 class="fw-bold mb-4">Our Clients</h3>
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-4">
                @foreach($clients as $client)
                    <div class="client-item">
                        @if($client->logo)
                            <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" style="height:80px; object-fit:contain;">
                        @else
                            <h5>{{ $client->name }}</h5>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 📞 CONTACT SECTION --}}
    @if($contact)
    <section id="contact">
        <div class="container text-center">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <strong>تم بنجاح!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <strong>خطأ!</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <h2 class="fw-bold mb-4">{{ __('landing.get_in_touch') }}</h2>
            <p class="text-muted mb-5">{{ __('landing.contact_description') }}</p>

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm p-4 mb-4">
                        <ul class="list-unstyled text-start mb-0">
                            @if($contact->email)
                                <li class="mb-2"><i class="bi bi-envelope-fill text-primary me-2"></i><strong>Email:</strong> {{ $contact->email }}</li>
                            @endif
                            @if($contact->phone)
                                <li class="mb-2"><i class="bi bi-telephone-fill text-primary me-2"></i><strong>Phone:</strong> {{ $contact->phone }}</li>
                            @endif
                            @if($contact->address)
                                <li><i class="bi bi-geo-alt-fill text-primary me-2"></i><strong>Address:</strong> {{ $contact->address }}</li>
                            @endif
                        </ul>
                    </div>

                    {{-- Contact Form --}}
                    <div class="card shadow-sm p-4">
                        <h4 class="mb-4">{{ __('landing.send_message') }}</h4>
                        <div id="form-messages"></div>
                        <form id="contact-form" method="POST" action="{{ route('contact.submit') }}">
                            @csrf
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" placeholder="{{ __('landing.your_name') }}" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="{{ __('landing.your_email') }}" required>
                            </div>
                            <div class="mb-3">
                                <input type="tel" name="phone" class="form-control" placeholder="{{ __('landing.your_phone') }}">
                            </div>
                            <div class="mb-3">
                                <textarea name="message" class="form-control" rows="4" placeholder="{{ __('landing.your_message') }}" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" id="submit-btn">
                                <span id="btn-text">{{ __('landing.send_message_btn') }}</span>
                                <span id="btn-loading" style="display: none;">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    {{ __('landing.sending') }}
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- 🌑 FOOTER --}}
    @if($footer)
    <footer class="bg-dark text-light py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Logo and Description -->
                <div class="col-lg-4 col-md-6">
                    <div class="mb-4">
                        @if($footer->logo)
                            <h3 class="text-white mb-3">{{ $footer->logo }}</h3>
                        @endif
                        @if($footer->description)
                            <p class="text-light-50 mb-3">{{ $footer->description }}</p>
                        @endif
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-3">تواصل معنا</h5>
                    <ul class="list-unstyled">
                        @if($footer->contactInfo && is_array($footer->contactInfo))
                            @foreach($footer->contactInfo as $contact)
                                <li class="mb-2">
                                    <div class="d-flex align-items-center">
                                        @if(isset($contact['icon']))
                                            @if(str_contains($contact['icon'], 'phone'))
                                                <img src="{{ asset('footer/footer-phone.svg') }}" alt="Phone" class="me-2" style="width: 16px; height: 16px;">
                                            @elseif(str_contains($contact['icon'], 'email'))
                                                <img src="{{ asset('footer/footer.svg') }}" alt="Email" class="me-2" style="width: 16px; height: 16px;">
                                            @elseif(str_contains($contact['icon'], 'location'))
                                                <img src="{{ asset('footer/footer-location.svg') }}" alt="Location" class="me-2" style="width: 16px; height: 16px;">
                                            @else
                                                <img src="{{ asset('footer/footer.svg') }}" alt="{{ $contact['label'] ?? '' }}" class="me-2" style="width: 16px; height: 16px;">
                                            @endif
                                        @endif
                                        <span class="text-light-50 small">{{ $contact['text'] ?? '' }}</span>
                                    </div>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <!-- Navigation Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-3">روابط سريعة</h5>
                    <ul class="list-unstyled">
                        @if($footer->navLinks && is_array($footer->navLinks))
                            @foreach($footer->navLinks as $link)
                                <li class="mb-2">
                                    <a href="{{ $link['href'] ?? '#' }}" class="text-light-50 text-decoration-none small hover-white">
                                        {{ $link['label'] ?? '' }}
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <!-- Social Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-3">تابعنا</h5>
                    <div class="d-flex gap-3">
                        @if($footer->socialLinks && is_array($footer->socialLinks))
                            @foreach($footer->socialLinks as $social)
                                <a href="{{ $social['href'] ?? '#' }}" class="text-light-50" target="_blank" rel="noopener noreferrer">
                                    @if(str_contains($social['icon'] ?? '', 'facebook') || str_contains($social['label'] ?? '', 'Facebook'))
                                        <img src="{{ asset('footer/footer-face.svg') }}" alt="Facebook" style="width: 24px; height: 24px;">
                                    @elseif(str_contains($social['icon'] ?? '', 'twitter') || str_contains($social['label'] ?? '', 'Twitter') || str_contains($social['label'] ?? '', 'X'))
                                        <img src="{{ asset('footer/footer-x.svg') }}" alt="Twitter/X" style="width: 24px; height: 24px;">
                                    @elseif(str_contains($social['icon'] ?? '', 'linkedin') || str_contains($social['label'] ?? '', 'LinkedIn'))
                                        <img src="{{ asset('footer/footer-in.svg') }}" alt="LinkedIn" style="width: 24px; height: 24px;">
                                    @elseif(str_contains($social['icon'] ?? '', 'whatsapp') || str_contains($social['label'] ?? '', 'WhatsApp'))
                                        <img src="{{ asset('footer/footer-whats.svg') }}" alt="WhatsApp" style="width: 24px; height: 24px;">
                                    @else
                                        <img src="{{ asset('footer/footer.svg') }}" alt="{{ $social['label'] ?? '' }}" style="width: 24px; height: 24px;">
                                    @endif
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Newsletter/Extra -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-3">المزيد</h5>
                    <p class="text-light-50 small">اشترك في نشرتنا الإخبارية للحصول على آخر التحديثات</p>
                </div>
            </div>

            <!-- Copyright -->
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center">
                <p class="text-light-50 mb-0 small">{{ $footer->copyright ?? '© ' . date('Y') . ' All rights reserved.' }}</p>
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

<script>
document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);
    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');
    const btnLoading = document.getElementById('btn-loading');
    const messagesDiv = document.getElementById('form-messages');

    // Show loading
    submitBtn.disabled = true;
    btnText.style.display = 'none';
    btnLoading.style.display = 'inline';

    // Clear previous messages
    messagesDiv.innerHTML = '';

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Hide loading
        submitBtn.disabled = false;
        btnText.style.display = 'inline';
        btnLoading.style.display = 'none';

        if (data.success) {
            // Success message
            messagesDiv.innerHTML = '<div class="alert alert-success">{{ __('landing.message_sent') }}</div>';
            form.reset();
        } else {
            // Error message
            let errorMsg = data.message || 'حدث خطأ';
            if (data.errors) {
                errorMsg += '<br>' + Object.values(data.errors).flat().join('<br>');
            }
            messagesDiv.innerHTML = '<div class="alert alert-danger">' + errorMsg + '</div>';
        }
    })
    .catch(error => {
        // Hide loading
        submitBtn.disabled = false;
        btnText.style.display = 'inline';
        btnLoading.style.display = 'none';

        messagesDiv.innerHTML = '<div class="alert alert-danger">{{ __('landing.send_failed') }}</div>';
    });
});
</script>
@endsection
