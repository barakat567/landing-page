@extends('layouts.app')

@section('content')
<div class="landing-page">

    {{-- 🎯 Hero Section --}}
    @if($hero)
    <section id="hero" class="text-center py-5 {{ $hero->background_image || $hero->video ? '' : 'bg-black' }}" @if($hero->background_image && !$hero->video) style="background-image: url('{{ str_starts_with($hero->background_image, 'http') ? $hero->background_image : asset('storage/' . $hero->background_image) }}'); background-size: cover; background-position: center;" @endif>
        @if($hero->video)
            <video autoplay muted loop playsinline class="hero-video">
                <source src="{{ str_starts_with($hero->video, 'http') ? $hero->video : asset('storage/' . $hero->video) }}" type="video/mp4">
                <source src="{{ str_starts_with($hero->video, 'http') ? $hero->video : asset('storage/' . $hero->video) }}" type="video/webm">
                <source src="{{ str_starts_with($hero->video, 'http') ? $hero->video : asset('storage/' . $hero->video) }}" type="video/ogg">
                Your browser does not support the video tag.
            </video>
        @endif
        <div class="container">
            @if($hero->badge)
                <span class="badge bg-primary mb-3">{{ $hero->badge }}</span>
            @endif
            <h1 class="display-4" @if($hero->title_color) style="color: {{ $hero->title_color }};" @endif>{{ $hero->title }}</h1>
            <p class="lead">{{ $hero->description }}</p>

            @if($hero->cta_text && $hero->cta_link)
                <a href="{{ $hero->cta_link }}" class="btn btn-primary mt-3">
                    {{ $hero->cta_text }}
                </a>
            @endif

            @if($hero->currency1 || $hero->currency2 || $hero->currency3)
                <div class="mt-4">
                    @if($hero->currency1)
                        <span class="badge bg-secondary me-2">{{ $hero->currency1 }}</span>
                    @endif
                    @if($hero->currency2)
                        <span class="badge bg-secondary me-2">{{ $hero->currency2 }}</span>
                    @endif
                    @if($hero->currency3)
                        <span class="badge bg-secondary">{{ $hero->currency3 }}</span>
                    @endif
                </div>
            @endif
        </div>
    </section>
    @endif

    {{-- 🏢 Studio Section --}}
    @if($studio)
    <section id="studio" class="py-5">
        <div class="container">
            <h2 class="mb-4">{{ $studio->title ?? 'Our Studio' }}</h2>
            <p>{{ $studio->description ?? '' }}</p>

            @if($studio->images)
                <div class="row mt-4">
                    @foreach(json_decode($studio->images, true) as $image)
                        <div class="col-md-3 mb-3">
                            <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded shadow-sm" alt="">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
    @endif

    {{-- 🛠 Services Section --}}
    @if($services->count() > 0)
    <section id="services" class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-5">{{ $services->first()->heading ?? 'Our Services' }}</h2>
            <div class="row">
                @foreach($services as $service)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">{{ $service->title }}</h5>
                                <p class="card-text">{{ $service->description }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 🤝 Trusted / Brands Section --}}
    @if($trusted)
    <section id="trusted" class="py-5 text-center">
        <div class="container">
            <h2>{{ $trusted->heading ?? 'Trusted By' }}</h2>
            <p class="mb-4">{{ $trusted->description ?? '' }}</p>

            @if($trusted->brands)
                @php $brands = explode(',', $trusted->brands); @endphp
                <div class="d-flex justify-content-center flex-wrap gap-4">
                    @foreach($brands as $brand)
                        <div class="border rounded p-3 px-4 shadow-sm">{{ trim($brand) }}</div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
    @endif

    {{-- 👥 Clients Section --}}
    @if($clients->count() > 0)
    <section id="clients" class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-5">Our Clients</h2>
            <div class="row">
                @foreach($clients as $client)
                    <div class="col-md-3 mb-3">
                        <div class="card shadow-sm">
                            <img src="{{ asset('storage/' . $client->logo) }}" class="card-img-top p-3" alt="{{ $client->name }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $client->name }}</h5>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 📞 Contact Section --}}
    @if($contact)
    <section id="contact" class="py-5">
        <div class="container">
            <h2 class="mb-4 text-center">Contact Us</h2>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <ul class="list-unstyled">
                        @if($contact->email)
                            <li><strong>Email:</strong> {{ $contact->email }}</li>
                        @endif
                        @if($contact->phone)
                            <li><strong>Phone:</strong> {{ $contact->phone }}</li>
                        @endif
                        @if($contact->address)
                            <li><strong>Address:</strong> {{ $contact->address }}</li>
                        @endif
                    </ul>

                    <hr>

                    {{-- Contact Form --}}
                    <form method="POST" action="{{ route('contact.submit') }}">
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="4" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    @endif

</div>
@endsection
