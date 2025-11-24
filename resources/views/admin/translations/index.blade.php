@extends('admin.layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Translations Management</h1>
            <button type="submit" form="translations-form" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                Save Changes
            </button>
        </div>

        <form id="translations-form" method="POST" action="{{ route('admin.translations.update') }}">
            @csrf
            @method('PUT')

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @foreach($groups as $group)
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-700 mb-4 capitalize">{{ $group }} Translations</h2>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 border-b text-left">Key</th>
                                    @foreach($locales as $locale)
                                        <th class="px-4 py-2 border-b text-left">{{ strtoupper($locale) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $groupTranslations = $translations->get($group, collect());
                                    $keys = $groupTranslations->keys()->unique()->sort();
                                @endphp

                                @foreach($keys as $key)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 border-b font-medium">{{ $key }}</td>
                                        @foreach($locales as $locale)
                                            @php
                                                $translation = $groupTranslations->get($key)?->firstWhere('locale', $locale);
                                            @endphp
                                            <td class="px-4 py-2 border-b">
                                                <textarea
                                                    name="translations[{{ $group }}][{{ $key }}][{{ $locale }}]"
                                                    rows="2"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                    placeholder="Enter {{ strtoupper($locale) }} translation"
                                                >{{ $translation->value ?? '' }}</textarea>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </form>
    </div>
</div>
@endsection