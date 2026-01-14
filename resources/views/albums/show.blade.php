@extends('layouts.app')

@section('title', $album->NamaAlbum)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Album Header -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6 border border-blue-100">
        <div class="flex justify-between items-start">
            <div>
                <div class="flex items-center mb-4">
                    <span class="text-4xl mr-4">📁</span>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $album->NamaAlbum }}</h1>
                        <p class="text-gray-600">{{ $album->fotos ? $album->fotos->count() : 0 }} photos • Created {{ \Carbon\Carbon::parse($album->TanggalDibuat)->format('M d, Y') }}</p>
                    </div>
                </div>
                @if($album->Deskripsi)
                    <p class="text-gray-700">{{ $album->Deskripsi }}</p>
                @endif
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('photos.create') }}?album={{ $album->AlbumID }}" class="btn-primary inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Photos
                </a>
                <a href="{{ route('albums.edit', $album->AlbumID) }}" class="btn-secondary">
                    Edit
                </a>
            </div>
        </div>
    </div>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-blue-800">Dashboard</a>
        <span>›</span>
        <a href="{{ route('albums.index') }}" class="hover:text-blue-800">Albums</a>
        <span>›</span>
        <span>{{ $album->NamaAlbum }}</span>
    </div>

    <!-- Photos Grid -->
    @if($album->fotos && $album->fotos->count() > 0)
        <div class="photo-grid">
            @foreach($album->fotos as $photo)
                <div class="photo-card">
                    <a href="{{ route('photos.show', $photo->FotoID) }}" class="block relative aspect-square overflow-hidden bg-gray-100">
                        @if($photo->LokasiFile)
                            <img src="{{ $photo->file_url }}" 
                                 alt="{{ $photo->JudulFoto }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300 flex items-center justify-center">
                            <div class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 text-center">
                                <p class="font-semibold truncate px-2">{{ $photo->JudulFoto }}</p>
                                <p class="text-xs mt-1">{{ $photo->like_count }} ❤️ {{ $photo->comment_count }} 💬</p>
                            </div>
                        </div>
                    </a>
                    <div class="p-3">
                        <h4 class="font-medium text-gray-900 truncate">{{ $photo->JudulFoto }}</h4>
                        <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($photo->TanggalUnggah)->format('M d, Y') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12 bg-white rounded-xl border border-blue-100">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-full mb-4">
                <span class="text-3xl">📸</span>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No photos in this album yet</h3>
            <p class="text-gray-600 mb-6">Add your first photo to get started</p>
            <a href="{{ route('photos.create') }}?album={{ $album->AlbumID }}" class="btn-primary">
                Add Photos
            </a>
        </div>
    @endif
</div>
@endsection
