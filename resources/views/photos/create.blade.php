@extends('layouts.app')

@section('title', 'Upload Photo')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Upload New Photo 📸</h1>
        <p class="text-gray-600 mt-2">Add a new photo to your gallery</p>
    </div>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-blue-800">Dashboard</a>
        <span>›</span>
        <a href="{{ route('photos.index') }}" class="hover:text-blue-800">Photos</a>
        <span>›</span>
        <span>Upload</span>
    </div>

    <!-- Upload Form -->
    <div class="bg-white rounded-xl shadow-lg p-8 border border-blue-100">
        <form method="POST" action="{{ route('photos.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label for="JudulFoto" class="block text-sm font-medium text-gray-700 mb-2">
                    Photo Title *
                </label>
                <input 
                    type="text" 
                    id="JudulFoto" 
                    name="JudulFoto" 
                    class="input-field" 
                    placeholder="Enter photo title"
                    value="{{ old('JudulFoto') }}" 
                    required
                    autofocus
                >
                @error('JudulFoto') 
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mb-6">
                <label for="DeskripsiFoto" class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>
                <textarea 
                    id="DeskripsiFoto" 
                    name="DeskripsiFoto" 
                    class="input-field" 
                    placeholder="Describe your photo (optional)"
                    rows="3"
                >{{ old('DeskripsiFoto') }}</textarea>
                @error('DeskripsiFoto') 
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mb-6">
                <label for="AlbumID" class="block text-sm font-medium text-gray-700 mb-2">
                    Album *
                </label>
                <select 
                    id="AlbumID" 
                    name="AlbumID" 
                    class="input-field" 
                    required
                >
                    <option value="">Select an album</option>
                    @foreach($albums as $album)
                        <option value="{{ $album->AlbumID }}" 
                                {{ old('AlbumID') == $album->AlbumID || (request('album') == $album->AlbumID) ? 'selected' : '' }}>
                            {{ $album->NamaAlbum }}
                        </option>
                    @endforeach
                </select>
                @error('AlbumID') 
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mb-6">
                <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">
                    Photo File *
                </label>
                <div class="border-2 border-dashed border-blue-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                    <input
                        type="file"
                        id="LokasiFile"
                        name="LokasiFile"
                        class="hidden"
                        accept="image/*"
                        required
                        onchange="previewImage(this)"
                    >
                    <label for="LokasiFile" class="cursor-pointer">
                        <div id="preview-container" class="mb-4">
                            <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                        </div>
                        <p class="text-gray-600">Click to upload or drag and drop</p>
                        <p class="text-sm text-gray-500 mt-1">PNG, JPG, GIF up to 2MB</p>
                    </label>
                </div>
                @error('photo') 
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div> 
                @enderror
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('photos.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Upload Photo
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const previewContainer = document.getElementById('preview-container');
            previewContainer.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="w-full h-48 object-cover rounded-lg">
            `;
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Drag and drop functionality
const dropZone = document.querySelector('.border-dashed');
const fileInput = document.getElementById('LokasiFile');

dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('border-blue-500', 'bg-blue-50');
});

dropZone.addEventListener('dragleave', (e) => {
    e.preventDefault();
    dropZone.classList.remove('border-blue-500', 'bg-blue-50');
});

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('border-blue-500', 'bg-blue-50');
    
    const files = e.dataTransfer.files;
    if (files.length > 0 && files[0].type.startsWith('image/')) {
        fileInput.files = files;
        previewImage(fileInput);
    }
});
</script>
@endsection
