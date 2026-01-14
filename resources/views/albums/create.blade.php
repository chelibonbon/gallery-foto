@extends('layouts.app')

@section('title', 'Create Album')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Create New Album 📁</h1>
        <p class="text-gray-600 mt-2">Organize your photos into albums</p>
    </div>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-blue-800">Dashboard</a>
        <span>›</span>
        <a href="{{ route('albums.index') }}" class="hover:text-blue-800">Albums</a>
        <span>›</span>
        <span>Create</span>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-lg p-8 border border-blue-100">
        <form method="POST" action="{{ route('albums.store') }}">
            @csrf

            <div class="mb-6">
                <label for="NamaAlbum" class="block text-sm font-medium text-gray-700 mb-2">
                    Album Name *
                </label>
                <input 
                    type="text" 
                    id="NamaAlbum" 
                    name="NamaAlbum" 
                    class="input-field" 
                    placeholder="Enter album name"
                    value="{{ old('NamaAlbum') }}" 
                    required
                    autofocus
                >
                @error('NamaAlbum') 
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mb-6">
                <label for="Deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>
                <textarea 
                    id="Deskripsi" 
                    name="Deskripsi" 
                    class="input-field" 
                    placeholder="Describe your album (optional)"
                    rows="4"
                >{{ old('Deskripsi') }}</textarea>
                @error('Deskripsi') 
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div> 
                @enderror
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('albums.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Create Album
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
