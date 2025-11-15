@extends('layouts.app')

@section('content')
<div class="p-8 bg-gray-100 min-h-screen">
  <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Contact Section</h1>

  @if(session('success'))
  <div class="p-4 mb-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
  @endif

  <form action="{{ route('contact.update', $contact->id) }}" method="POST" class="bg-white p-6 rounded-xl shadow-md">
    @csrf
    @method('PUT')

    <div class="mb-4">
      <label class="block font-medium mb-1">Email</label>
      <input type="email" name="email" value="{{ $contact->email ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Phone</label>
      <input type="text" name="phone" value="{{ $contact->phone ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Address</label>
      <input type="text" name="address" value="{{ $contact->address ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <div class="mb-4">
      <label class="block font-medium mb-1">Map Link</label>
      <input type="text" name="map_link" value="{{ $contact->map_link ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
    </div>

    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Update</button>
  </form>
</div>
@endsection
