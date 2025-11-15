@extends('layouts.app')

@section('content')
<div class="p-8 bg-gray-100 min-h-screen">
  <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Hero Section</h1>

  @if(session('success'))
  <div class="p-4 mb-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
  @endif

  <form action="{{ route('admin.hero.update', $hero->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-md">
    @csrf
    @method('PUT')

    <div class="mb-4">
      <label class="block font-medium mb-1">Title</label>
      <input type="text" name="title" value="{{ $hero->title ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Subtitle</label>
      <input type="text" name="subtitle" value="{{ $hero->subtitle ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Description</label>
      <textarea name="description" class="w-full border rounded-lg px-3 py-2">{{ $hero->description ?? '' }}</textarea>
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Badge</label>
      <input type="text" name="badge" value="{{ $hero->badge ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Scroll Label</label>
      <input type="text" name="scrollLabel" value="{{ $hero->scrollLabel ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Background Image</label>
      <input type="file" name="background_image" class="w-full border rounded-lg px-3 py-2" />
      @if(!empty($hero->background_image))
      <img src="{{ asset('storage/'.$hero->background_image) }}" class="w-48 mt-4 rounded-xl" alt="Background Image" />
      @endif
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Title Color</label>
      <input type="color" name="title_color" value="{{ $hero->title_color ?? '#FFFFFF' }}" class="w-full border rounded-lg px-3 py-2 h-12" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">CTA Text</label>
      <input type="text" name="cta_text" value="{{ $hero->cta_text ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">CTA Link</label>
      <input type="text" name="cta_link" value="{{ $hero->cta_link ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Currency 1</label>
      <input type="text" name="currency1" value="{{ $hero->currency1 ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Currency 2</label>
      <input type="text" name="currency2" value="{{ $hero->currency2 ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Currency 3</label>
      <input type="text" name="currency3" value="{{ $hero->currency3 ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Update</button>
  </form>
</div>
@endsection
