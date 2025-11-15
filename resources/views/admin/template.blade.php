@extends('layouts.app')

@section('content')
<div class="min-h-screen p-8">
  <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-6">
    <h1 class="text-2xl font-bold text-blue-600 mb-4">{{ $title ?? 'تعديل المحتوى' }}</h1>

    <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
      @csrf
      @if($method === 'PUT')
        @method('PUT')
      @endif

      @foreach($fields as $field)
        <div class="mb-4">
          <label class="block mb-1 text-gray-700 font-medium">{{ $field['label'] }}</label>

          @if($field['type'] === 'textarea')
            <textarea name="{{ $field['name'] }}" class="w-full border-gray-300 rounded p-2">{{ $field['value'] ?? '' }}</textarea>
          @elseif($field['type'] === 'file')
            <input type="file" name="{{ $field['name'] }}" class="w-full border-gray-300 rounded p-2" />
            @if(!empty($field['value']))
              <img src="{{ asset('storage/' . $field['value']) }}" class="w-32 h-32 mt-2 rounded shadow">
            @endif
          @else
            <input type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ $field['value'] ?? '' }}" class="w-full border-gray-300 rounded p-2" />
          @endif
        </div>
      @endforeach

      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        حفظ التغييرات
      </button>
    </form>
  </div>
</div>
@endsection
