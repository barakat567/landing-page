@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
        color: #333;
    }

    .services-page section {
        padding: 80px 0;
    }

    .service-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .service-img {
        height: 250px;
        object-fit: cover;
        border-radius: 8px 8px 0 0;
    }
</style>

<div class="services-page">
    <!-- Hero Section -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">خدماتنا</h1>
            <p class="lead mb-0">نقدم مجموعة شاملة من الخدمات الرقمية لتلبية احتياجات عملك</p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-5">
        <div class="container">
            @if($services->count() > 0)
                <div class="row g-4">
                    @foreach($services as $service)
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 service-card border-0 shadow-sm">
                            @if($service->getFirstMediaUrl('image'))
                                <img src="{{ $service->getFirstMediaUrl('image') }}" class="card-img-top service-img" alt="{{ $service->title }}">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center service-img">
                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-primary mb-3">{{ $service->title }}</h5>
                                <p class="card-text text-muted">{{ $service->description }}</p>
                            </div>
                            <div class="card-footer bg-transparent border-0">
                                <a href="#" class="btn btn-primary w-100">اطلب الخدمة</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-tools text-muted" style="font-size: 4rem;"></i>
                    <h3 class="mt-3 text-muted">لا توجد خدمات متاحة حالياً</h3>
                    <p class="text-muted">يرجى العودة لاحقاً للاطلاع على خدماتنا</p>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">هل تحتاج مساعدة؟</h2>
            <p class="text-muted mb-4">تواصل معنا للحصول على استشارة مجانية حول خدماتنا</p>
            <a href="#contact" class="btn btn-primary btn-lg px-5">تواصل معنا</a>
        </div>
    </section>
</div>
@endsection