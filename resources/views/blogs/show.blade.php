@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 bg-white rounded-lg shadow-md">
    <!-- Blog Title -->
    <h2 class="text-3xl font-bold text-gray-800 mb-4">{{ $blog->title }}</h2>

    <!-- Blog Description -->
    <p class="text-gray-700 text-lg mb-4">{{ $blog->description }}</p>

    <!-- Author and Date -->
    <div class="text-sm text-gray-500 mb-4">
        <span>Author: {{ $blog->user->name }}</span> • 
        <span>Date: {{ $blog->created_at->format('d M Y') }}</span>
    </div>

    <!-- Tags -->
    <div class="mb-6">
        <h4 class="font-semibold text-gray-700 mb-2">Tags:</h4>
        <div class="flex flex-wrap gap-2">
            @foreach($blog->tags as $tag)
                <span class="inline-block bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full">
                    {{ $tag->name }}
                </span>
            @endforeach
        </div>
    </div>

    <!-- Images -->
    @if($blog->images->count())
        <div class="mb-6">
            <h4 class="font-semibold text-gray-700 mb-2">Images:</h4>
            <div class="flex flex-wrap gap-4">
                @foreach($blog->images as $image)
                    <img src="{{ asset('storage/' . $image->path) }}" alt="Blog Image" class="w-36 h-36 object-cover rounded-md shadow-sm">
                @endforeach
            </div>
        </div>
    @endif

    <!-- Links -->
    @if($blog->links->count())
        <div class="mb-6">
            <h4 class="font-semibold text-gray-700 mb-2">Related Links:</h4>
            <div class="flex flex-wrap gap-3">
                @foreach($blog->links as $link)
                    <a href="{{ $link->url }}" target="_blank"
                       class="inline-block px-4 py-2 text-sm bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                        {{ $link->title }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
