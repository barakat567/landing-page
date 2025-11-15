@extends('layouts.app')

@section('content')
<div class="p-8 min-h-screen">
  <h1 class="text-2xl font-bold mb-6 text-gray-800">Services</h1>

  @if(session('success'))
    <div class="p-4 mb-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
  @endif

  @if($services->count())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($services as $service)
      <form action="{{ route('services.update', $service->id) }}" method="POST" class="bg-white p-6 rounded-xl shadow-md">
        @csrf
        @method('PUT')

        <div class="mb-4">
          <label class="block font-medium mb-1">Title</label>
          <input type="text" name="title" value="{{ $service->title }}" class="w-full border rounded-lg px-3 py-2" />
        </div>

        <div class="mb-4">
          <label class="block font-medium mb-1">Description</label>
          <textarea name="description" class="w-full border rounded-lg px-3 py-2">{{ $service->description }}</textarea>
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Update</button>
      </form>
      @endforeach
    </div>
  @else
    <p class="text-gray-500">لا توجد خدمات حالياً.</p>
  @endif
</div>
@endsection
