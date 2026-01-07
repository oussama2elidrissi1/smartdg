@extends('layouts.frontend')

@section('title', $page->title)

@section('content')
<div class="bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h1 class="text-4xl font-bold text-gray-900 mb-6">{{ $page->title }}</h1>
        <div class="prose max-w-none">
            {!! nl2br(e($page->content)) !!}
        </div>
    </div>
</div>
@endsection



