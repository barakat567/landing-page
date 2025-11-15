@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Trusted Section</h1>

    @if(session('success'))
        <div class="p-4 mb-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
    @endif

    <form action="{{ route('trusted.update', $trusted->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-md">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-medium mb-1">Title</label>
            <input type="text" name="title" value="{{ $trusted->title ?? '' }}" class="w-full border rounded-lg px-3 py-2" />
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1">Description</label>
            <textarea name="description" class="w-full border rounded-lg px-3 py-2">{{ $trusted->description ?? '' }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1">Logos Order</label>
            <div id="logos-list" class="space-y-2">
                @php
                    $staticLogos = [
                        'basata.svg',
                        'cib.svg',
                        'creaditagri.svg',
                        'funday.svg',
                        'globalstudy.svg',
                        'golds.svg',
                        'indrive.svg',
                        'magribi.svg',
                        'mentos.svg',
                        'mosafer.svg',
                        'soudi.svg',
                        'tanmia.svg'
                    ];
                    $logosOrder = $trusted->logos_order ?? $staticLogos;
                @endphp
                @foreach($logosOrder as $logo)
                    <div class="flex items-center space-x-2">
                        <img src="{{ asset('logos/' . $logo) }}" alt="{{ $logo }}" class="w-8 h-8 object-contain">
                        <span>{{ $logo }}</span>
                        <input type="hidden" name="logos_order[]" value="{{ $logo }}">
                        <button type="button" class="move-up px-2 py-1 bg-blue-500 text-white rounded">Up</button>
                        <button type="button" class="move-down px-2 py-1 bg-blue-500 text-white rounded">Down</button>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Save</button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const logosList = document.getElementById('logos-list');

            logosList.addEventListener('click', function(e) {
                if (e.target.classList.contains('move-up')) {
                    const item = e.target.closest('.flex');
                    const prev = item.previousElementSibling;
                    if (prev) {
                        logosList.insertBefore(item, prev);
                    }
                } else if (e.target.classList.contains('move-down')) {
                    const item = e.target.closest('.flex');
                    const next = item.nextElementSibling;
                    if (next) {
                        logosList.insertBefore(next, item);
                    }
                }
            });
        });
    </script>
@endsection
