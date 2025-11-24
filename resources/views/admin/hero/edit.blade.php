@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Edit Hero Section</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form action="{{ route('admin.hero.update', $hero->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $hero->title }}" required>
        </div>

        <div class="mb-3">
            <label>Title Color</label>
            <input type="color" name="title_color" class="form-control" value="{{ $hero->title_color ?? '#000000' }}">
        </div>

        <div class="mb-3">
            <label>Title HTML</label>
            <input type="text" name="titleHtml" class="form-control" value="{{ $hero->titleHtml }}">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $hero->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Badge</label>
            <input type="text" name="badge" class="form-control" value="{{ $hero->badge }}">
        </div>

        <div class="mb-3">
            <label>Metrics (JSON)</label>
            <textarea name="metrics" class="form-control">{{ $hero->metrics }}</textarea>
        </div>

        <div class="mb-3">
            <label>Scroll Label</label>
            <input type="text" name="scrollLabel" class="form-control" value="{{ $hero->scrollLabel }}">
        </div>

        <div class="mb-3">
            <label>CTA Text</label>
            <input type="text" name="cta_text" class="form-control" value="{{ $hero->cta_text }}">
        </div>

        <div class="mb-3">
            <label>CTA Link</label>
            <input type="text" name="cta_link" class="form-control" value="{{ $hero->cta_link }}">
        </div>

        <div class="mb-3">
            <label>Currency 1</label>
            <input type="text" name="currency1" class="form-control" value="{{ $hero->currency1 }}">
        </div>

        <div class="mb-3">
            <label>Currency 2</label>
            <input type="text" name="currency2" class="form-control" value="{{ $hero->currency2 }}">
        </div>

        <div class="mb-3">
            <label>Currency 3</label>
            <input type="text" name="currency3" class="form-control" value="{{ $hero->currency3 }}">
        </div>

        <div class="mb-3">
            <label>Image</label>
            @if($hero->image_url)
                <div>
                    <img src="{{ asset($hero->image_url) }}?v={{ $hero->updated_at->timestamp }}" alt="Hero Image" class="img-thumbnail mb-2" width="200">
                </div>
            @endif
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label>Background Image</label>
            @if($hero->background_image)
                <div>
                    <img src="{{ asset($hero->background_image) }}?v={{ $hero->updated_at->timestamp }}" alt="Hero Background" class="img-thumbnail mb-2" width="200">
                </div>
            @endif
            <input type="file" name="background_image" class="form-control">
        </div>

        <button class="btn btn-success">Save Changes</button>
    </form>
</div>
@endsection
