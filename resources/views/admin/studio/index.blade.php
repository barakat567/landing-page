@extends('layouts.app')

@section('content')
<div class="p-8 bg-gray-100 min-h-screen">
  <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Studio Section</h1>

  @if(session('success'))
  <div class="p-4 mb-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
  @endif

  <form action="{{ route('admin.studio.update', $studio->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-md">
    @csrf
    @method('PUT')

    <div class="mb-4">
      <label class="block font-medium mb-1">Title</label>
      <input type="text" name="title" value="{{ $studio->title ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Body</label>
      <textarea name="body" class="w-full border rounded-lg px-3 py-2">{{ $studio->body ?? '' }}</textarea>
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Wide Image</label>
      <input type="file" name="imageWide" class="w-full border rounded-lg px-3 py-2" />
      @if(!empty($studio->imageWide))
      <img src="{{ asset('storage/'.$studio->imageWide) }}" class="w-48 mt-4 rounded-xl" alt="Wide Image" />
      @endif
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Tall Image</label>
      <input type="file" name="imageTall" class="w-full border rounded-lg px-3 py-2" />
      @if(!empty($studio->imageTall))
      <img src="{{ asset('storage/'.$studio->imageTall) }}" class="w-48 mt-4 rounded-xl" alt="Tall Image" />
      @endif
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">CTA Link</label>
      <input type="text" name="cta_link" value="{{ $studio->cta_link ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">CTA Text</label>
      <input type="text" name="cta_text" value="{{ $studio->cta_text ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Update</button>
  </form>
</div>
@endsection
