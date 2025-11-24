@extends('layouts.app')

@section('content')
@if(session('success'))
<div class="bg-green-900 border border-green-600 text-green-300 px-4 py-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-900 border border-red-600 text-red-300 px-4 py-3 rounded mb-4">
    {{ session('error') }}
</div>
@endif

@if($errors->any())
<div class="bg-red-900 border border-red-600 text-red-300 px-4 py-3 rounded mb-4">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="min-h-screen bg-gray-900 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-indigo-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">لوحة التحكم</h1>
                        <p class="text-gray-300">مرحباً بك في لوحة تحكم الموقع</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="bg-indigo-900 p-3 rounded-full">
                            <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="mb-8">
            <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <div class="border-b border-gray-700">
                    <nav class="flex">
                        <button class="tab-button active px-6 py-4 text-white font-medium border-b-2 border-indigo-500 bg-gray-700" data-tab="overview">
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            نظرة عامة
                        </button>
                        <button class="tab-button px-6 py-4 text-gray-300 font-medium hover:text-white hover:bg-gray-700" data-tab="content">
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            إدارة المحتوى
                        </button>
                        <button class="tab-button px-6 py-4 text-gray-300 font-medium hover:text-white hover:bg-gray-700" data-tab="settings">
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            إعدادات الموقع
                        </button>
                        <button class="tab-button px-6 py-4 text-gray-300 font-medium hover:text-white hover:bg-gray-700" data-tab="users">
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                            إدارة المستخدمين
                        </button>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Tab Content Container -->
        <div class="tab-content">
            <!-- Overview Tab -->
            <div id="overview-tab" class="tab-pane active">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:bg-gray-750 transition duration-200">
                        <div class="flex items-center">
                            <div class="bg-green-900 p-3 rounded-full">
                                <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-300">{{ __('admin.services') }}</p>
                                <p class="text-2xl font-bold text-white">{{ $services->count() }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:bg-gray-750 transition duration-200">
                        <div class="flex items-center">
                            <div class="bg-purple-900 p-3 rounded-full">
                                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-300">{{ __('admin.studio') }}</p>
                                <p class="text-2xl font-bold text-white">{{ $studio ? 1 : 0 }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-yellow-500 hover:bg-gray-750 transition duration-200">
                        <div class="flex items-center">
                            <div class="bg-yellow-900 p-3 rounded-full">
                                <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-300">{{ __('admin.contact') }}</p>
                                <p class="text-2xl font-bold text-white">{{ $contact ? 1 : 0 }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-orange-500 hover:bg-gray-750 transition duration-200">
                        <div class="flex items-center">
                            <div class="bg-orange-900 p-3 rounded-full">
                                <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-300">{{ __('admin.contact_messages') }}</p>
                                <p class="text-2xl font-bold text-white">{{ App\Models\ContactSubmission::count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6 mb-8">
                    <h3 class="text-xl font-bold text-white mb-4">{{ __('admin.quick_actions') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('admin.services.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg transition duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            {{ __('admin.manage_services') }}
                        </a>
                        <a href="{{ route('admin.contact-submissions.index') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-3 rounded-lg transition duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            {{ __('admin.view_messages') }}
                        </a>
                        <a href="{{ route('admin.clients.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg transition duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            {{ __('admin.manage_clients') }}
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6 mb-8">
                    <h3 class="text-xl font-bold text-white mb-4">{{ __('admin.recent_activity') }}</h3>
                    <div class="space-y-4">
                        @php
                            $recentSubmissions = App\Models\ContactSubmission::latest()->take(3)->get();
                        @endphp
                        @if($recentSubmissions->count() > 0)
                            @foreach($recentSubmissions as $submission)
                            <div class="flex items-center p-3 bg-gray-700 rounded-lg">
                                <div class="bg-orange-500 p-2 rounded-full ml-3">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-white font-medium">{{ $submission->name }}</p>
                                    <p class="text-gray-300 text-sm">{{ Str::limit($submission->message, 50) }}</p>
                                </div>
                                <span class="text-xs text-gray-400">{{ $submission->created_at->diffForHumans() }}</span>
                            </div>
                            @endforeach
                        @else
                            <p class="text-gray-400 text-center py-4">{{ __('admin.no_recent_activity') }}</p>
                        @endif
                    </div>
                </div>

                <!-- Clients Section -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6 mb-8">
                    <h3 class="text-xl font-bold text-white mb-4">{{ __('admin.clients') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($clients as $client)
                        <div class="bg-gray-700 rounded-lg p-4 border border-gray-600">
                            <h4 class="font-semibold text-white mb-3">{{ $client->name }}</h4>
                            <form action="{{ route('admin.clients.update', $client->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="space-y-3">
                                    <input type="text" name="name" class="w-full px-3 py-2 text-sm border border-gray-600 rounded bg-gray-600 text-white focus:ring-1 focus:ring-red-500 focus:border-transparent" value="{{ $client->name }}" placeholder="{{ __('admin.client_name') }}">
                                    <input type="url" name="website" class="w-full px-3 py-2 text-sm border border-gray-600 rounded bg-gray-600 text-white focus:ring-1 focus:ring-red-500 focus:border-transparent" value="{{ $client->website }}" placeholder="{{ __('admin.website_link') }}">
                                    <input type="file" name="logo" class="w-full px-3 py-2 text-sm border border-gray-600 rounded bg-gray-600 text-white focus:ring-1 focus:ring-red-500 focus:border-transparent">
                                    @if($client->logo)
                                    <img src="{{ asset('storage/' . $client->logo) }}" alt="Logo" class="w-16 h-16 object-contain mx-auto border border-gray-200 rounded mt-2">
                                    @endif
                                    <button type="submit" class="w-full bg-gradient-to-r from-red-500 to-pink-600 text-white py-2 px-3 rounded text-sm hover:from-red-600 hover:to-pink-700 transition duration-200">{{ __('admin.save') }}</button>
                                </div>
                            </form>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Contact Submissions -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center justify-between">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            {{ __('admin.contact_submissions') }}
                        </div>
                        <a href="{{ route('admin.contact-submissions.index') }}" class="bg-orange-600 text-white px-3 py-1 rounded text-sm hover:bg-orange-700 transition duration-200">
                            {{ __('admin.view_all') }}
                        </a>
                    </h3>
                    @php
                        $recentSubmissions = App\Models\ContactSubmission::latest()->take(5)->get();
                    @endphp
                    @if($recentSubmissions->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentSubmissions as $submission)
                            <div class="border border-gray-600 rounded-lg p-4 hover:bg-gray-700 transition duration-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h4 class="font-semibold text-white">{{ $submission->name }}</h4>
                                        <p class="text-sm text-gray-300">{{ $submission->email }}</p>
                                        @if($submission->phone)
                                            <p class="text-sm text-gray-300">{{ $submission->phone }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs px-2 py-1 rounded-full font-medium
                                            @if($submission->status === 'new') bg-red-100 text-red-800
                                            @elseif($submission->status === 'read') bg-yellow-100 text-yellow-800
                                            @else bg-green-100 text-green-800 @endif">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                        <span class="text-xs text-gray-400">{{ $submission->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-300 line-clamp-2">{{ Str::limit($submission->message, 100) }}</p>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-400 text-center py-8">{{ __('admin.no_messages') }}</p>
                    @endif
                </div>
            </div>

            <!-- Content Management Tab -->
            <div id="content-tab" class="tab-pane hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Hero Section -->
                    <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-4">
                            <h3 class="text-white text-lg font-semibold flex items-center">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                {{ __('admin.hero_section') }}
                            </h3>
                        </div>
                        <div class="p-6">
                            @if($hero)
                            @php
                                $words = explode(' ', strip_tags($hero->titleHtml ?? $hero->title));
                                $colors = [];
                                if ($hero->titleHtml) {
                                    preg_match_all('/color:\s*([^;"]+)/', $hero->titleHtml, $matches);
                                    $colors = $matches[1] ?? [];
                                }
                            @endphp
                            <form action="{{ route('admin.hero.update', $hero->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.title_with_colors') }}</label>
                                        <div id="title-words-container" class="space-y-2">
                                            @php
                                                $words = explode(' ', strip_tags($hero->titleHtml ?? ''));
                                                $colors = [];
                                                if ($hero->titleHtml) {
                                                    preg_match_all('/color:\s*([^;"]+)/', $hero->titleHtml, $matches);
                                                    $colors = $matches[1] ?? [];
                                                }
                                            @endphp
                                            @foreach($words as $index => $word)
                                            <div class="flex items-center space-x-2 word-item">
                                                <input type="text" name="title_words[]" value="{{ old('title_words.' . $index, $word) }}" class="flex-1 px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="{{ __('admin.word') }}">
                                                <input type="color" name="title_colors[]" value="{{ old('title_colors.' . $index, $colors[$index] ?? '#FFFFFF') }}" class="w-12 h-10 border border-gray-600 rounded cursor-pointer">
                                                <button type="button" class="remove-word bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600" {{ count($words) <= 1 ? 'disabled' : '' }}>×</button>
                                            </div>
                                            @endforeach
                                        </div>
                                        <button type="button" id="add-word" class="mt-2 bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">{{ __('admin.add_word') }}</button>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.description') }} ({{ __('admin.arabic') }})</label>
                                        <textarea name="description[ar]" rows="3" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ $hero->getTranslation('description', 'ar') }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.description') }} ({{ __('admin.english') }})</label>
                                        <textarea name="description[en]" rows="3" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ $hero->getTranslation('description', 'en') }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.badge') }} ({{ __('admin.arabic') }})</label>
                                        <input type="text" name="badge[ar]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->getTranslation('badge', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.badge') }} ({{ __('admin.english') }})</label>
                                        <input type="text" name="badge[en]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->getTranslation('badge', 'en') }}">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.scroll_label') }} ({{ __('admin.arabic') }})</label>
                                        <input type="text" name="scrollLabel[ar]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->getTranslation('scrollLabel', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.scroll_label') }} ({{ __('admin.english') }})</label>
                                        <input type="text" name="scrollLabel[en]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->getTranslation('scrollLabel', 'en') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.background_image') }}</label>
                                        <input type="file" name="background_image" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                        @if($hero->background_image)
                                            <div class="mt-3">
                                                <p class="text-sm text-gray-400 mb-2">{{ __('admin.current_image') }}:</p>
                                                <img src="{{ $hero->background_image }}?v={{ $hero->updated_at->timestamp }}" alt="Background Image" class="w-full max-w-md h-48 object-cover rounded-lg border border-gray-600">
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.video_background') }}</label>
                                        <input type="file" name="video_file" accept="video/*" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent mb-2">
                                        <input type="text" name="video_url" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="{{ __('admin.or_enter_video_link') }}">
                                        @if($hero->video)
                                            @if(str_starts_with($hero->video, 'http'))
                                                <p class="text-sm text-gray-400 mt-1">{{ __('admin.current_link') }}: {{ $hero->video }}</p>
                                            @else
                                                <p class="text-sm text-gray-400 mt-1">{{ __('admin.current_file') }}: {{ basename($hero->video) }}</p>
                                            @endif
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.button_text') }} ({{ __('admin.arabic') }})</label>
                                        <input type="text" name="cta_text[ar]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->getTranslation('cta_text', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.button_text') }} ({{ __('admin.english') }})</label>
                                        <input type="text" name="cta_text[en]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->getTranslation('cta_text', 'en') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.button_link') }}</label>
                                        <input type="text" name="cta_link" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->cta_link }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.currency_1') }}</label>
                                        <input type="text" name="currency1" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->currency1 }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.currency_2') }}</label>
                                        <input type="text" name="currency2" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->currency2 }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-1">{{ __('admin.currency_3') }}</label>
                                        <input type="text" name="currency3" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" value="{{ $hero->currency3 }}">
                                    </div>
                                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-2 px-4 rounded-lg hover:from-indigo-600 hover:to-purple-700 transition duration-200">{{ __('admin.save_changes') }}</button>
                                </div>
                            </form>
                            @else
                            <p class="text-gray-400 text-center py-8">{{ __('admin.hero_data_not_created') }}</p>
                            @endif

                        </div>
                    </div>

                    <!-- Studio Section -->
                    <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-green-500 to-teal-600 p-4">
                            <h3 class="text-white text-lg font-semibold flex items-center">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                {{ __('admin.studio_section') }}
                            </h3>
                        </div>
                        <div class="p-6">
                            @if($studio)
                            <form action="{{ route('admin.studio.update', $studio->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.title') }} ({{ __('admin.arabic') }})</label>
                                        <input type="text" name="title[ar]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-green-500 focus:border-transparent" value="{{ $studio->getTranslation('title', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.title') }} ({{ __('admin.english') }})</label>
                                        <input type="text" name="title[en]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-green-500 focus:border-transparent" value="{{ $studio->getTranslation('title', 'en') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.content') }} ({{ __('admin.arabic') }})</label>
                                        <textarea name="body[ar]" rows="3" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-green-500 focus:border-transparent">{{ $studio->getTranslation('body', 'ar') }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.content') }} ({{ __('admin.english') }})</label>
                                        <textarea name="body[en]" rows="3" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-green-500 focus:border-transparent">{{ $studio->getTranslation('body', 'en') }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.wide_image') }}</label>
                                        <input type="file" name="imageWide" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.tall_image') }}</label>
                                        <input type="file" name="imageTall" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.button_link') }}</label>
                                        <input type="text" name="cta_link" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-green-500 focus:border-transparent" value="{{ $studio->cta_link }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.button_text') }}</label>
                                        <input type="text" name="cta_text[ar]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-green-500 focus:border-transparent mb-2" value="{{ $studio->getTranslation('cta_text', 'ar') }}" placeholder="{{ __('admin.button_text') }} ({{ __('admin.arabic') }})">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.button_text') }} ({{ __('admin.english') }})</label>
                                        <input type="text" name="cta_text[en]" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-green-500 focus:border-transparent" value="{{ $studio->getTranslation('cta_text', 'en') }}" placeholder="{{ __('admin.button_text') }} ({{ __('admin.english') }})">
                                    </div>
                                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-teal-600 text-white py-2 px-4 rounded-lg hover:from-green-600 hover:to-teal-700 transition duration-200">{{ __('admin.save_changes') }}</button>
                                </div>
                            </form>
                            @else
                            <p class="text-gray-400 text-center py-8">{{ __('admin.studio_data_not_created') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Services Section -->
                    <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden lg:col-span-2">
                        <div class="bg-gradient-to-r from-blue-500 to-cyan-600 p-4">
                            <h3 class="text-white text-lg font-semibold flex items-center">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                {{ __('admin.services_section') }}
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($services as $service)
                                <div class="bg-gray-700 rounded-lg p-4 border border-gray-600">
                                    <h4 class="font-semibold text-white mb-3">{{ $service->title }}</h4>
                                    <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="space-y-3">
                                            <input type="hidden" name="slug" value="{{ $service->slug }}">
                                            <div class="mb-2">
                                                <label class="block text-xs font-medium text-gray-300 mb-1">{{ __('admin.title') }}</label>
                                                <input type="text" name="title" class="w-full px-3 py-2 text-sm border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="{{ $service->title }}" placeholder="Service Title">
                                            </div>
                                            <div class="mb-2">
                                                <label class="block text-xs font-medium text-gray-300 mb-1">{{ __('admin.description') }}</label>
                                                <textarea name="description" rows="2" class="w-full px-3 py-2 text-sm border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Service Description">{{ $service->description }}</textarea>
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-300 mb-2">{{ __('admin.choose_service_image') }}:</label>
                                                <input type="file" name="image" class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-700 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                @if($service->getFirstMediaUrl('image'))
                                                    <img src="{{ $service->getFirstMediaUrl('image') }}" alt="Service Image" class="w-16 h-16 object-contain mx-auto border border-gray-200 rounded mt-2">
                                                @endif
                                            </div>

                                            <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-cyan-600 text-white py-2 px-3 rounded text-sm hover:from-blue-600 hover:to-cyan-700 transition duration-200">{{ __('admin.save') }}</button>
                                        </div>
                                    </form>
                                </div>
                                @endforeach
                            </div>

                        </div>
                    </div>




            {{-- Trusted Section --}}
            <div class="bg-gray-800  rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-4">
                    <h3 class="text-white text-lg font-semibold flex items-center">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        الشركات الموثوقة
                    </h3>
                </div>
                <div class="p-6">
                    @if($trusted)
                    <form action="{{ route('admin.trusted.update', $trusted->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">عنوان القسم (عربي)</label>
                                <input type="text" name="title[ar]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-gray-700 text-white" value="{{ $trusted->getTranslation('title', 'ar') }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">عنوان القسم (إنجليزي)</label>
                                <input type="text" name="title[en]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-gray-700 text-white" value="{{ $trusted->getTranslation('title', 'en') }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">وصف القسم (عربي)</label>
                                <textarea name="description[ar]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-gray-700 text-white">{{ $trusted->getTranslation('description', 'ar') }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">وصف القسم (إنجليزي)</label>
                                <textarea name="description[en]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-gray-700 text-white">{{ $trusted->getTranslation('description', 'en') }}</textarea>
                            </div>
                            <div class="bg-gray-800 p-4 rounded-lg">
                                <div class="grid grid-cols-6 gap-2 bg-gray-700 text-white">
                                    <img src="/logos/basata.svg" alt="Basata" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/cib.svg" alt="CIB" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/creaditagri.svg" alt="Credit Agri" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/funday.svg" alt="Funday" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/globalstudy.svg" alt="Global Study" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/golds.svg" alt="Golds" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/indrive.svg" alt="InDrive" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/magribi.svg" alt="Magribi" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/mentos.svg" alt="Mentos" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/mosafer.svg" alt="Mosafer" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/soudi.svg" alt="Saudi" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                    <img src="/logos/tanmia.svg" alt="Tanmia" class="w-12 h-12 object-contain border border-gray-200 rounded">
                                </div>
                            </div>
                            <button type="submit" class="w-full bg-gradient-to-r from-purple-500 to-pink-600 text-white py-2 px-4 rounded-lg hover:from-purple-600 hover:to-pink-700 transition duration-200">حفظ التعديلات</button>
                        </div>
                    </form>
                    @else
                    <p class="text-gray-500 text-center py-8">لم يتم إنشاء بيانات الشركات الموثوقة بعد</p>
                    @endif
                </div>
            </div>

            {{-- Contact Section --}}
            <div class="bg-gray-800  rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-500 to-orange-600 p-4">
                    <h3 class="text-white text-lg font-semibold flex items-center">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        قسم التواصل
                    </h3>
                </div>
                <div class=" p-6">
                    @if($contact)
                    <form action="{{ route('admin.contact.update', $contact->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">البريد الإلكتروني</label>
                                <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent bg-gray-700 text-white" value="{{ $contact->email }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">رقم الهاتف</label>
                                <input type="text" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent bg-gray-700 text-white" value="{{ $contact->phone }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">العنوان</label>
                                <input type="text" name="address" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent bg-gray-700 text-white" value="{{ $contact->address }}">
                            </div>

                            <!-- Contact Translations -->
                            <div class="mt-6 bg-gray-700 p-4 rounded-lg">
                                <h4 class="text-white font-semibold mb-4">ترجمات قسم التواصل</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">تواصل معنا (عربي)</label>
                                        <input type="text" name="contact_get_in_touch_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('get_in_touch', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">تواصل معنا (إنجليزي)</label>
                                        <input type="text" name="contact_get_in_touch_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('get_in_touch', 'en') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">وصف التواصل (عربي)</label>
                                        <textarea name="contact_description_ar" rows="2" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent">{{ \App\Models\Translation::getTranslation('contact_description', 'ar') }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">وصف التواصل (إنجليزي)</label>
                                        <textarea name="contact_description_en" rows="2" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent">{{ \App\Models\Translation::getTranslation('contact_description', 'en') }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">اسمك (عربي)</label>
                                        <input type="text" name="contact_your_name_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('your_name', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">اسمك (إنجليزي)</label>
                                        <input type="text" name="contact_your_name_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('your_name', 'en') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">بريدك الإلكتروني (عربي)</label>
                                        <input type="text" name="contact_your_email_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('your_email', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">بريدك الإلكتروني (إنجليزي)</label>
                                        <input type="text" name="contact_your_email_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('your_email', 'en') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">هاتفك (عربي)</label>
                                        <input type="text" name="contact_your_phone_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('your_phone', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">هاتفك (إنجليزي)</label>
                                        <input type="text" name="contact_your_phone_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('your_phone', 'en') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">رسالتك (عربي)</label>
                                        <input type="text" name="contact_your_message_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('your_message', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">رسالتك (إنجليزي)</label>
                                        <input type="text" name="contact_your_message_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('your_message', 'en') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">إرسال الرسالة (عربي)</label>
                                        <input type="text" name="contact_send_message_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('send_message_btn', 'ar') }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">إرسال الرسالة (إنجليزي)</label>
                                        <input type="text" name="contact_send_message_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('send_message_btn', 'en') }}">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-yellow-500 to-orange-600 text-white py-2 px-4 rounded-lg hover:from-yellow-600 hover:to-orange-700 transition duration-200">حفظ التعديلات</button>
                        </div>
                    </form>
                    @else
                    <p class="text-gray-500 text-center py-8">لم يتم إنشاء بيانات التواصل بعد</p>
                    @endif
                </div>
            </div>

            {{-- Footer Section --}}
            <div class="bg-gray-900  rounded-xl shadow-lg overflow-hidden lg:col-span-2">
                <div class="bg-gradient-to-r from-gray-500 to-gray-600 p-4">
                    <h3 class="text-white text-lg font-semibold flex items-center">
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        قسم الفوتر
                    </h3>
                </div>
                <div class="p-6 bg-gray-900">
                    @if($footer)
                    <form action="{{ route('admin.footer.update', $footer->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Basic Info -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">الشعار</label>
                                    <input type="text" name="logo" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white" value="{{ $footer->logo }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">الوصف (عربي)</label>
                                    <textarea name="description[ar]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white">{{ $footer->getTranslation('description', 'ar') }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">الوصف (إنجليزي)</label>
                                    <textarea name="description[en]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white">{{ $footer->getTranslation('description', 'en') }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">حقوق النشر (عربي)</label>
                                    <input type="text" name="copyright[ar]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white" value="{{ $footer->getTranslation('copyright', 'ar') }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">حقوق النشر (إنجليزي)</label>
                                    <input type="text" name="copyright[en]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white" value="{{ $footer->getTranslation('copyright', 'en') }}">
                                </div>

                                <!-- Footer Translations -->
                                <div class="mt-6 bg-gray-700 p-4 rounded-lg">
                                    <h4 class="text-white font-semibold mb-4">ترجمات قسم الفوتر</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-300 mb-2">معلومات التواصل (عربي)</label>
                                            <input type="text" name="footer_contact_us_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('contact_us', 'ar') }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-300 mb-2">معلومات التواصل (إنجليزي)</label>
                                            <input type="text" name="footer_contact_us_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('contact_us', 'en') }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-300 mb-2">روابط سريعة (عربي)</label>
                                            <input type="text" name="footer_quick_links_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('quick_links', 'ar') }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-300 mb-2">روابط سريعة (إنجليزي)</label>
                                            <input type="text" name="footer_quick_links_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('quick_links', 'en') }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-300 mb-2">تابعنا (عربي)</label>
                                            <input type="text" name="footer_follow_us_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('follow_us', 'ar') }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-300 mb-2">تابعنا (إنجليزي)</label>
                                            <input type="text" name="footer_follow_us_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('follow_us', 'en') }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-300 mb-2">المزيد (عربي)</label>
                                            <input type="text" name="footer_more_ar" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('more', 'ar') }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-300 mb-2">المزيد (إنجليزي)</label>
                                            <input type="text" name="footer_more_en" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent" value="{{ \App\Models\Translation::getTranslation('more', 'en') }}">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-300 mb-2">نص الاشتراك في النشرة (عربي)</label>
                                            <textarea name="footer_newsletter_ar" rows="2" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">{{ \App\Models\Translation::getTranslation('newsletter_text', 'ar') }}</textarea>
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-300 mb-2">نص الاشتراك في النشرة (إنجليزي)</label>
                                            <textarea name="footer_newsletter_en" rows="2" class="w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">{{ \App\Models\Translation::getTranslation('newsletter_text', 'en') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Info -->
                            <div class="space-y-4 bg-gray-900">
                                <h4 class="block text-sm font-medium text-gray-300 mb-2">معلومات التواصل</h4>
                                <div id="contact-info-container bg-gray-900">
                                    @php
                                        $contactInfo = is_string($footer->contactInfo) ? json_decode($footer->contactInfo, true) : ($footer->contactInfo ?? []);
                                        $contactInfo = $contactInfo ?: [];
                                    @endphp
                                    @foreach($contactInfo as $index => $contact)
                                    <div class="contact-item bg-gray-800 p-3 rounded-lg">
                                        <div class="grid grid-cols-1 gap-2">
                                            <input type="text" name="contactInfo[{{ $index }}][label]" placeholder="التسمية (مثل: الهاتف)" class="px-3 py-2 border border-gray-600 rounded focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white" value="{{ $contact['label'] ?? '' }}">
                                            <input type="text" name="contactInfo[{{ $index }}][text]" placeholder="النص (مثل: +1 234 567 890)" class="px-3 py-2 border border-gray-600 rounded focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white" value="{{ $contact['text'] ?? '' }}">
                                            <select name="contactInfo[{{ $index }}][icon]" class="px-3 py-2 border border-gray-600 rounded focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white">
                                                <option value="">اختر الأيقونة</option>
                                                <option value="phone" {{ str_contains($contact['icon'] ?? '', 'phone') ? 'selected' : '' }}>هاتف</option>
                                                <option value="email" {{ str_contains($contact['icon'] ?? '', 'email') ? 'selected' : '' }}>بريد إلكتروني</option>
                                                <option value="location" {{ str_contains($contact['icon'] ?? '', 'location') ? 'selected' : '' }}>موقع</option>
                                            </select>
                                        </div>
                                        <button type="button" class="remove-contact mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">حذف</button>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" id="add-contact" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">إضافة معلومات تواصل</button>
                            </div>

                            <!-- Social Links -->
                            <div class="space-y-4 bg-gray-900">
                                <h4 class="block text-sm font-medium text-gray-300 mb-2">روابط السوشيال</h4>
                                <div id="social-links-container">
                                    @php
                                        $socialLinks = is_string($footer->socialLinks) ? json_decode($footer->socialLinks, true) : ($footer->socialLinks ?? []);
                                        $socialLinks = $socialLinks ?: [];
                                    @endphp
                                    @foreach($socialLinks as $index => $social)
                                    <div class="social-item bg-gray-800 p-3 rounded-lg">
                                        <div class="grid grid-cols-1 gap-2">
                                            <input type="text" name="socialLinks[{{ $index }}][label]" placeholder="التسمية (مثل: فيسبوك)" class="px-3 py-2 border border-gray-600 rounded focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white" value="{{ $social['label'] ?? '' }}">
                                            <input type="url" name="socialLinks[{{ $index }}][href]" placeholder="الرابط" class="px-3 py-2 border border-gray-600 rounded focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white" value="{{ $social['href'] ?? '' }}">
                                            <select name="socialLinks[{{ $index }}][icon]" class="px-3 py-2 border border-gray-600 rounded focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white">
                                                <option value="">اختر المنصة</option>
                                                <option value="facebook" {{ str_contains($social['icon'] ?? '', 'facebook') || str_contains($social['label'] ?? '', 'Facebook') ? 'selected' : '' }}>فيسبوك</option>
                                                <option value="twitter" {{ str_contains($social['icon'] ?? '', 'twitter') || str_contains($social['label'] ?? '', 'Twitter') ? 'selected' : '' }}>تويتر/X</option>
                                                <option value="linkedin" {{ str_contains($social['icon'] ?? '', 'linkedin') || str_contains($social['label'] ?? '', 'LinkedIn') ? 'selected' : '' }}>لينكد إن</option>
                                                <option value="whatsapp" {{ str_contains($social['icon'] ?? '', 'whatsapp') || str_contains($social['label'] ?? '', 'WhatsApp') ? 'selected' : '' }}>واتساب</option>
                                            </select>
                                        </div>
                                        <button type="button" class="remove-social mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">حذف</button>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" id="add-social" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">إضافة رابط سوشيال</button>
                            </div>

                            <!-- Navigation Links -->
                            <div class="space-y-4 bg-gray-900">
                                <h4 class="block text-sm font-medium text-gray-300 mb-2">روابط التنقل</h4>
                                <div id="nav-links-container">
                                    @php
                                        $navLinks = $footer ? (is_string($footer->navLinks) ? json_decode($footer->navLinks, true) : ($footer->navLinks ?? [])) : [];
                                        $navLinks = $navLinks ?: [];
                                    @endphp
                                    @foreach($navLinks as $index => $link)
                                    <div class="nav-item bg-gray-800 p-3 rounded-lg">
                                        <div class="grid grid-cols-1 gap-2">
                                            <input type="text" name="navLinks[{{ $index }}][label]" placeholder="التسمية (مثل: الرئيسية)" class="px-3 py-2 border border-gray-600 rounded focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white" value="{{ $link['label'] ?? '' }}">
                                            <input type="text" name="navLinks[{{ $index }}][href]" placeholder="الرابط (مثل: #)" class="px-3 py-2 border border-gray-600 rounded focus:ring-2 focus:ring-gray-500 focus:border-transparent bg-gray-700 text-white" value="{{ $link['href'] ?? '' }}">
                                        </div>
                                        <button type="button" class="remove-nav mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">حذف</button>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" id="add-nav" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">إضافة رابط تنقل</button>
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="w-full bg-gradient-to-r from-gray-500 to-gray-600 text-white py-3 px-6 rounded-lg hover:from-gray-600 hover:to-gray-700 transition duration-200">حفظ التعديلات</button>
                        </div>
                    </form>
                    @else
                    <p class="text-gray-500 text-center py-8">لم يتم إنشاء بيانات الفوتر بعد</p>
                    @endif
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Contact Info Management
                @php
                    $contactInfoCount = $footer ? (is_string($footer->contactInfo) ? count(json_decode($footer->contactInfo, true) ?: []) : count($footer->contactInfo ?? [])) : 0;
                @endphp
                let contactIndex = {{ $contactInfoCount }};
                document.getElementById('add-contact').addEventListener('click', function() {
                    const container = document.getElementById('contact-info-container');
                    const newItem = document.createElement('div');
                    newItem.className = 'contact-item bg-gray-800 p-3 rounded-lg';
                    newItem.innerHTML = `
                        <div class="grid grid-cols-1 gap-2">
                            <input type="text" name="contactInfo[${contactIndex}][label]" placeholder="التسمية (مثل: الهاتف)" class="px-3 py-2 border border-gray-600 rounded bg-gray-700 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                            <input type="text" name="contactInfo[${contactIndex}][text]" placeholder="النص (مثل: +1 234 567 890)" class="px-3 py-2 border border-gray-600 rounded bg-gray-700 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                            <select name="contactInfo[${contactIndex}][icon]" class="px-3 py-2 border border-gray-600 rounded bg-gray-700 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                                <option value="">اختر الأيقونة</option>
                                <option value="phone">هاتف</option>
                                <option value="email">بريد إلكتروني</option>
                                <option value="location">موقع</option>
                            </select>
                        </div>
                        <button type="button" class="remove-contact mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">حذف</button>
                    `;
                    container.appendChild(newItem);
                    contactIndex++;
                });

                document.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-contact')) {
                        e.target.closest('.contact-item').remove();
                    }
                });

                // Social Links Management
                @php
                    $socialLinksCount = $footer ? (is_string($footer->socialLinks) ? count(json_decode($footer->socialLinks, true) ?: []) : count($footer->socialLinks ?? [])) : 0;
                @endphp
                let socialIndex = {{ $socialLinksCount }};
                document.getElementById('add-social').addEventListener('click', function() {
                    const container = document.getElementById('social-links-container');
                    const newItem = document.createElement('div');
                    newItem.className = 'social-item bg-gray-800 p-3 rounded-lg';
                    newItem.innerHTML = `
                        <div class="grid grid-cols-1 gap-2">
                            <input type="text" name="socialLinks[${socialIndex}][label]" placeholder="التسمية (مثل: فيسبوك)" class="px-3 py-2 border border-gray-600 rounded bg-gray-700 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                            <input type="url" name="socialLinks[${socialIndex}][href]" placeholder="الرابط" class="px-3 py-2 border border-gray-600 rounded bg-gray-700 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                            <select name="socialLinks[${socialIndex}][icon]" class="px-3 py-2 border border-gray-600 rounded bg-gray-700 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                                <option value="">اختر المنصة</option>
                                <option value="facebook">فيسبوك</option>
                                <option value="twitter">تويتر/X</option>
                                <option value="linkedin">لينكد إن</option>
                                <option value="whatsapp">واتساب</option>
                            </select>
                        </div>
                        <button type="button" class="remove-social mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">حذف</button>
                    `;
                    container.appendChild(newItem);
                    socialIndex++;
                });

                document.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-social')) {
                        e.target.closest('.social-item').remove();
                    }
                });

                // Navigation Links Management
                @php
                    $navLinksCount = $footer ? (is_string($footer->navLinks) ? count(json_decode($footer->navLinks, true) ?: []) : count($footer->navLinks ?? [])) : 0;
                @endphp
                let navIndex = {{ $navLinksCount }};
                document.getElementById('add-nav').addEventListener('click', function() {
                    const container = document.getElementById('nav-links-container');
                    const newItem = document.createElement('div');
                    newItem.className = 'nav-item bg-gray-800 p-3 rounded-lg';
                    newItem.innerHTML = `
                        <div class="grid grid-cols-1 gap-2">
                            <input type="text" name="navLinks[${navIndex}][label]" placeholder="التسمية (مثل: الرئيسية)" class="px-3 py-2 border border-gray-600 rounded bg-gray-700 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                            <input type="text" name="navLinks[${navIndex}][href]" placeholder="الرابط (مثل: #)" class="px-3 py-2 border border-gray-600 rounded bg-gray-700 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                        </div>
                        <button type="button" class="remove-nav mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">حذف</button>
                    `;
                    container.appendChild(newItem);
                    navIndex++;
                });

                document.addEventListener('click', function(e) {
                    if (e.target.classList.contains('remove-nav')) {
                        e.target.closest('.nav-item').remove();
                    }
                });
            });
            </script>
        </div>
    </div>
</div>

<script>
// CSRF Token Refresh Function
function refreshCsrfToken() {
    fetch('/csrf-token', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.token) {
            document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.token);
        }
    })
    .catch(error => console.log('CSRF token refresh failed'));
}

// Refresh CSRF token every 30 minutes
setInterval(refreshCsrfToken, 30 * 60 * 1000);

document.addEventListener('DOMContentLoaded', function() {
    // Tab Navigation
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');

            // Remove active class from all buttons and panes
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.classList.remove('border-b-2', 'border-indigo-500', 'bg-gray-700');
                btn.classList.add('text-gray-300');
            });
            tabPanes.forEach(pane => pane.classList.add('hidden'));

            // Add active class to clicked button and corresponding pane
            this.classList.add('active');
            this.classList.remove('text-gray-300');
            this.classList.add('text-white', 'border-b-2', 'border-indigo-500', 'bg-gray-700');

            const targetPane = document.getElementById(tabName + '-tab');
            if (targetPane) {
                targetPane.classList.remove('hidden');
            }
        });
    });

    // Hero Title Word Management
    @if($hero)
    let wordIndex = {{ count(explode(' ', strip_tags($hero->titleHtml ?? ''))) }};
    @else
    let wordIndex = 0;
    @endif

    document.getElementById('add-word')?.addEventListener('click', function() {
        const container = document.getElementById('title-words-container');
        const newItem = document.createElement('div');
        newItem.className = 'flex items-center space-x-2 word-item';
        newItem.innerHTML = `
            <input type="text" name="title_words[]" class="flex-1 px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="كلمة">
            <input type="color" name="title_colors[]" value="#FFFFFF" class="w-12 h-10 border border-gray-600 rounded cursor-pointer">
            <button type="button" class="remove-word bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600">×</button>
        `;
        container.appendChild(newItem);
        wordIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-word')) {
            e.target.closest('.word-item').remove();
        }
    });

    // Contact Info Management
    @php
        $contactInfoCount = $footer ? (is_string($footer->contactInfo ?? '') ? count(json_decode($footer->contactInfo, true) ?: []) : count($footer->contactInfo ?? [])) : 0;
    @endphp
    let contactIndex = {{ $contactInfoCount }};
    document.getElementById('add-contact')?.addEventListener('click', function() {
        const container = document.getElementById('contact-info-container');
        const newItem = document.createElement('div');
        newItem.className = 'contact-item bg-gray-700 p-3 rounded-lg';
        newItem.innerHTML = `
            <div class="grid grid-cols-1 gap-2">
                <input type="text" name="contactInfo[${contactIndex}][label]" placeholder="التسمية (مثل: الهاتف)" class="px-3 py-2 border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                <input type="text" name="contactInfo[${contactIndex}][text]" placeholder="النص (مثل: +1 234 567 890)" class="px-3 py-2 border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                <select name="contactInfo[${contactIndex}][icon]" class="px-3 py-2 border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                    <option value="">اختر الأيقونة</option>
                    <option value="phone">هاتف</option>
                    <option value="email">بريد إلكتروني</option>
                    <option value="location">موقع</option>
                </select>
            </div>
            <button type="button" class="remove-contact mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">حذف</button>
        `;
        container.appendChild(newItem);
        contactIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-contact')) {
            e.target.closest('.contact-item').remove();
        }
    });

    // Social Links Management
    @php
        $socialLinksCount = $footer ? (is_string($footer->socialLinks ?? '') ? count(json_decode($footer->socialLinks, true) ?: []) : count($footer->socialLinks ?? [])) : 0;
    @endphp
    let socialIndex = {{ $socialLinksCount }};
    document.getElementById('add-social')?.addEventListener('click', function() {
        const container = document.getElementById('social-links-container');
        const newItem = document.createElement('div');
        newItem.className = 'social-item bg-gray-700 p-3 rounded-lg';
        newItem.innerHTML = `
            <div class="grid grid-cols-1 gap-2">
                <input type="text" name="socialLinks[${socialIndex}][label]" placeholder="التسمية (مثل: فيسبوك)" class="px-3 py-2 border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                <input type="url" name="socialLinks[${socialIndex}][href]" placeholder="الرابط" class="px-3 py-2 border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                <select name="socialLinks[${socialIndex}][icon]" class="px-3 py-2 border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                    <option value="">اختر المنصة</option>
                    <option value="facebook">فيسبوك</option>
                    <option value="twitter">تويتر/X</option>
                    <option value="linkedin">لينكد إن</option>
                    <option value="whatsapp">واتساب</option>
                </select>
            </div>
            <button type="button" class="remove-social mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">حذف</button>
        `;
        container.appendChild(newItem);
        socialIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-social')) {
            e.target.closest('.social-item').remove();
        }
    });

    // Navigation Links Management
    @php
        $navLinksCount = $footer ? (is_string($footer->navLinks ?? '') ? count(json_decode($footer->navLinks, true) ?: []) : count($footer->navLinks ?? [])) : 0;
    @endphp
    let navIndex = {{ $navLinksCount }};
    document.getElementById('add-nav')?.addEventListener('click', function() {
        const container = document.getElementById('nav-links-container');
        const newItem = document.createElement('div');
        newItem.className = 'nav-item bg-gray-700 p-3 rounded-lg';
        newItem.innerHTML = `
            <div class="grid grid-cols-1 gap-2">
                <input type="text" name="navLinks[${navIndex}][label]" placeholder="التسمية (مثل: الرئيسية)" class="px-3 py-2 border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                <input type="text" name="navLinks[${navIndex}][href]" placeholder="الرابط (مثل: #)" class="px-3 py-2 border border-gray-600 rounded bg-gray-600 text-white focus:ring-2 focus:ring-gray-500 focus:border-transparent">
            </div>
            <button type="button" class="remove-nav mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">حذف</button>
        `;
        container.appendChild(newItem);
        navIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-nav')) {
            e.target.closest('.nav-item').remove();
        }
    });
});
</script>

@endsection
