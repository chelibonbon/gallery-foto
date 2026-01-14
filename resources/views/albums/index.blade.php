@extends('layouts.app')

@section('title', 'My Albums')
@section('page-title', 'My Albums')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-folder text-blue-500 mr-2"></i>
                My Albums
            </h1>
            <p class="text-gray-600">Organize your photos into beautiful collections</p>
        </div>
        <a href="{{ route('albums.create') }}" class="btn-primary inline-flex items-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Create Album</span>
        </a>
    </div>
</div>

<!-- Stats Bar -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <div class="flex items-center justify-around text-center">
        <div>
            <p class="text-2xl font-bold text-blue-600">{{ $albums->count() }}</p>
            <p class="text-sm text-gray-600">Total Albums</p>
        </div>
        <div class="w-px h-8 bg-gray-300"></div>
        <div>
            <p class="text-2xl font-bold text-green-600">{{ $albums->sum('photos_count') }}</p>
            <p class="text-sm text-gray-600">Total Photos</p>
        </div>
        <div class="w-px h-8 bg-gray-300"></div>
        <div>
            <p class="text-2xl font-bold text-purple-600">{{ $albums->where('TanggalDibuat', '>=', now()->subDays(30))->count() }}</p>
            <p class="text-sm text-gray-600">New This Month</p>
        </div>
    </div>
</div>

<!-- Albums Grid -->
@if($albums->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($albums as $album)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <!-- Album Header -->
                <div class="h-32 bg-gradient-to-r from-blue-500 to-purple-600 relative">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <i class="fas fa-folder text-white text-5xl opacity-80"></i>
                    </div>
                    <div class="absolute top-3 right-3 bg-white/20 backdrop-filter backdrop-blur-sm px-3 py-1 rounded-full text-white text-sm font-medium">
                        {{ $album->photos_count }} photos
                    </div>
                </div>
                
                <!-- Album Content -->
                <div class="p-6">
                    <h3 class="font-bold text-xl text-gray-800 mb-2">{{ $album->NamaAlbum }}</h3>
                    
                    @if($album->Deskripsi)
                        <p class="text-gray-600 mb-4 line-clamp-2">{{ $album->Deskripsi }}</p>
                    @else
                        <p class="text-gray-400 mb-4 italic">No description</p>
                    @endif
                    
                    <!-- Album Actions -->
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-calendar mr-1"></i>
                            {{ \Carbon\Carbon::parse($album->TanggalDibuat)->format('M d, Y') }}
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('albums.show', $album->AlbumID) }}" 
                               class="text-blue-600 hover:text-blue-800 transition-colors"
                               title="View Album">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('albums.edit', $album->AlbumID) }}" 
                               class="text-green-600 hover:text-green-800 transition-colors"
                               title="Edit Album">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('albums.destroy', $album->AlbumID) }}" 
                                  method="POST" 
                                  class="inline"
                                  onclick="event.stopPropagation(); return confirm('Are you sure you want to delete this album and all its photos?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-800 transition-colors"
                                        title="Delete Album">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <!-- Empty State -->
    <div class="text-center py-16">
        <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-6">
            <i class="fas fa-folder text-white text-4xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800 mb-4">No albums yet</h3>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">
            Create your first album to start organizing your photos into beautiful collections
        </p>
        <a href="{{ route('albums.create') }}" class="btn-primary inline-flex items-center space-x-2">
            <i class="fas fa-folder-plus"></i>
            <span>Create Your First Album</span>
        </a>
    </div>
@endif

<!-- Floating Action Button -->
<a href="{{ route('albums.create') }}" class="floating-action">
    <i class="fas fa-folder-plus text-xl"></i>
</a>
@endsection
