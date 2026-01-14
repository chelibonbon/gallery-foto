@extends('layouts.app')

@section('title', 'My Photos')
@section('page-title', 'My Photos')

@section('content')
<!-- Header Section -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-user text-blue-500 mr-2"></i>
                My Photos
            </h1>
            <p class="text-gray-600">Manage and organize your beautiful memories</p>
        </div>
        <a href="{{ route('photos.create') }}" class="btn-primary inline-flex items-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Upload Photo</span>
        </a>
    </div>
</div>

<!-- Stats Bar -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <div class="flex items-center justify-around text-center">
        <div>
            <p class="text-2xl font-bold text-blue-600">{{ $photos->total() }}</p>
            <p class="text-sm text-gray-600">Total Photos</p>
        </div>
        <div class="w-px h-8 bg-gray-300"></div>
        <div>
            <p class="text-2xl font-bold text-green-600">{{ $photos->sum('like_count') }}</p>
            <p class="text-sm text-gray-600">Total Likes</p>
        </div>
        <div class="w-px h-8 bg-gray-300"></div>
        <div>
            <p class="text-2xl font-bold text-purple-600">{{ $photos->sum('comment_count') }}</p>
            <p class="text-sm text-gray-600">Total Comments</p>
        </div>
    </div>
</div>

<!-- Photo Grid -->
@if($photos->count() > 0)
    <div class="photo-grid">
        @foreach($photos as $photo)
            <div class="photo-card group">
                <div class="relative">
                    @if($photo->LokasiFile)
                        <img src="{{ $photo->file_url }}" 
                             alt="{{ $photo->JudulFoto }}" 
                             class="w-full h-64 object-cover">
                    @else
                        <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400 text-3xl"></i>
                        </div>
                    @endif
                    
                    <!-- Hover Actions -->
                    <div class="photo-overlay flex items-center justify-center">
                        <div class="flex space-x-2">
                            <a href="{{ route('photos.show', $photo->FotoID) }}" 
                               class="bg-white/90 hover:bg-white text-gray-800 p-2 rounded-lg transition-colors">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('photos.edit', $photo->FotoID) }}" 
                               class="bg-white/90 hover:bg-white text-gray-800 p-2 rounded-lg transition-colors">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('photos.destroy', $photo->FotoID) }}" 
                                  method="POST" 
                                  class="inline"
                                  onclick="event.stopPropagation(); return confirm('Are you sure you want to delete this photo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500/90 hover:bg-red-500 text-white p-2 rounded-lg transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Album Badge -->
                    <div class="absolute top-2 left-2 bg-blue-600 text-white px-2 py-1 rounded-full text-xs">
                        <i class="fas fa-folder mr-1"></i>{{ $photo->album->NamaAlbum }}
                    </div>
                </div>
                
                <!-- Photo Info -->
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-2 truncate">{{ $photo->JudulFoto }}</h3>
                    
                    <!-- Stats -->
                    <div class="flex items-center justify-between text-sm text-gray-600 mb-3">
                        <div class="flex items-center space-x-3">
                            <button onclick="toggleLike({{ $photo->FotoID }})" class="flex items-center space-x-1 hover:text-red-500 transition-colors" id="like-btn-{{ $photo->FotoID }}">
                                <i class="fas fa-heart {{ $photo->likes->count() > 0 ? 'text-red-600' : 'text-gray-600' }} heart-icon" style="font-size: 14px;"></i>
                                <span id="like-count-{{ $photo->FotoID }}">{{ $photo->likes_count }}</span>
                            </button>
                            <span class="flex items-center">
                                <i class="fas fa-comment text-blue-500 mr-1"></i>
                                {{ $photo->comment_count }}
                            </span>
                        </div>
                        <span class="text-xs">{{ $photo->created_at->diffForHumans() }}</span>
                    </div>
                    
                    <!-- Description -->
                    @if($photo->DeskripsiFoto)
                        <p class="text-sm text-gray-600 line-clamp-2">{{ $photo->DeskripsiFoto }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="mt-8">
        {{ $photos->links() }}
    </div>
@else
    <!-- Empty State -->
    <div class="text-center py-16">
        <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-6">
            <i class="fas fa-camera text-white text-4xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800 mb-4">No photos yet</h3>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">
            Start capturing and sharing your beautiful moments with the world!
        </p>
        <a href="{{ route('photos.create') }}" class="btn-primary inline-flex items-center space-x-2">
            <i class="fas fa-upload"></i>
            <span>Upload Your First Photo</span>
        </a>
    </div>
@endif

<!-- Floating Action Button -->
<a href="{{ route('photos.create') }}" class="floating-action">
    <i class="fas fa-plus text-xl"></i>
</a>

<script>
// Toggle Like Function
function toggleLike(photoId) {
    const btn = document.getElementById(`like-btn-${photoId}`);
    const count = document.getElementById(`like-count-${photoId}`);
    const heartIcon = btn.querySelector('.heart-icon');
    
    // Add heart animation
    heartIcon.classList.add('animate-heart');
    
    fetch(`/photos/${photoId}/like`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update heart icon state
            if (data.is_liked) {
                heartIcon.classList.add('text-red-600');
                heartIcon.classList.remove('text-gray-600');
            } else {
                heartIcon.classList.remove('text-red-600');
                heartIcon.classList.add('text-gray-600');
            }
            
            // Update count (replace, don't append)
            count.textContent = data.total_likes;
            
            // Remove animation class
            setTimeout(() => {
                heartIcon.classList.remove('animate-heart');
            }, 600);
            
            // Show notification
            showNotification(data.message, data.is_liked ? 'success' : 'info');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to toggle like', 'error');
        // Remove animation class on error
        heartIcon.classList.remove('animate-heart');
    });
}

// Show Notification Function
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        z-index: 9999;
        animation: slideIn 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    `;
    
    if (type === 'success') {
        notification.style.background = 'var(--gradient-4)';
        notification.style.color = 'white';
    } else if (type === 'error') {
        notification.style.background = 'var(--gradient-2)';
        notification.style.color = 'white';
    } else {
        notification.style.background = 'var(--gradient-1)';
        notification.style.color = 'white';
    }
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endsection
