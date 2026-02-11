@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    @if(session('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $job->title }}</h1>

        <div class="mb-6">
            <p class="text-xl text-gray-600 mb-2">{{ $job->company->name }}</p>
            <p class="text-lg text-gray-500 mb-2">{{ $job->location }}</p>
            @if($job->salary)
                <p class="text-2xl font-bold text-green-600 mb-4">{{ number_format($job->salary) }}zł</p>
            @endif
        </div>

        <div class="flex flex-wrap gap-2 mb-6">
            @foreach($job->categories as $category)
                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">{{ $category->name }}</span>
            @endforeach
        </div>

        <div class="prose max-w-none mb-8">
            {!! nl2br(e($job->content)) !!}
        </div>

        <div class="flex gap-4">
            @auth
                <form method="POST" action="{{ route('jobs.apply', $job) }}" class="inline">
                    @csrf
                    <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700" onclick="alert('Aplikacja została wysłana!')">Aplikuj na stanowisko</button>
                </form>

                <livewire:favorite-toggle :job="$job" :key="'job-detail-'.$job->id" />
            @else
                <a href="{{ route('login') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Zaloguj się, aby aplikować</a>
                <a href="{{ route('login') }}" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Zaloguj się, aby dodać do ulubionych</a>
            @endauth
        </div>
    </div>
</div>
@endsection