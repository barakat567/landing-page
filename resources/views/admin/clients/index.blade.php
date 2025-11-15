@extends('layouts.app')

@section('content')
<div class="p-8 min-h-screen">
  <h1 class="text-2xl font-bold mb-6 text-gray-800">Manage Clients</h1>

  @if(session('success'))
  <div class="p-4 mb-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
  @endif

  <form action="{{ route('client.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-md mb-8">
    @csrf
    <input type="text" name="name" placeholder="Client Name" class="w-full border rounded-lg px-3 py-2 mb-3" />
    <input type="file" name="logo" class="w-full border rounded-lg px-3 py-2 mb-3" />
    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">Add Client</button>
  </form>

  <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    @foreach($clients as $client)
    <div class="bg-white p-4 rounded-xl shadow-md text-center">
      @if($client->logo)
      <img src="{{ asset('storage/'.$client->logo) }}" class="mx-auto w-24 h-24 object-contain mb-3" />
      @endif
      <h3 class="font-semibold text-lg mb-2">{{ $client->name }}</h3>
      <form action="{{ route('client.destroy', $client->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button class="bg-red-600 text-white px-4 py-1 rounded-lg hover:bg-red-700">Delete</button>
      </form>
    </div>
    @endforeach
  </div>
</div>
@endsection
