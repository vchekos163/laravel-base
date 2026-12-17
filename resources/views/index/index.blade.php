@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-12 px-6 text-center">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ config('app.name') }}</h1>

        <div class="bg-green-100 text-green-800 p-4 rounded shadow">
            You are logged in as <strong>{{ auth()->user()->name }}</strong>
            @if (auth()->user()->getRoleNames()->isNotEmpty())
                ({{ auth()->user()->getRoleNames()->implode(', ') }})
            @endif
        </div>
    </div>
@endsection
