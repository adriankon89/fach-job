@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Oferty pracy</h1>

    <div class="mb-8">
        <form method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-64">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Szukaj ofert pracy..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="min-w-48">
                <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Wszystkie kategorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-48">
                <input type="text" name="location" value="{{ request('location') }}" placeholder="Lokalizacja" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500">Szukaj</button>
        </form>
    </div>

    <div class="grid gap-6">
        @foreach($jobs as $job)
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 mb-2">
                            <a href="{{ route('jobs.show', $job) }}" class="hover:text-blue-600">{{ $job->title }}</a>
                        </h2>
                        <p class="text-gray-600 mb-2">{{ $job->company->name }}</p>
                        <p class="text-gray-500">{{ $job->location }}</p>
                    </div>
                    @if($job->salary)
                        <div class="text-right">
                            <p class="text-2xl font-bold text-green-600">{{ number_format($job->salary) }}zł</p>
                        </div>
                    @endif
                </div>
                <p class="text-gray-700 mb-4">{{ Str::limit($job->content, 200) }}</p>
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($job->categories as $category)
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">{{ $category->name }}</span>
                    @endforeach
                </div>
                <div class="flex gap-4">
                    @auth
                        <livewire:favorite-toggle :job="$job" :key="'job-'.$job->id" />
                    @endauth
                    <a href="{{ route('jobs.show', $job) }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Zobacz szczegóły</a>
                </div>
            </div>
        @endforeach
    </div>

    {{ $jobs->appends(request()->query())->links() }}
</div>
@endsection