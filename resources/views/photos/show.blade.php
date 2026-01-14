@extends('layouts.app')

@section('title', $photo->JudulFoto)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Photo Header -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6 border border-blue-100">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $photo->JudulFoto }}</h1>
                <div class="flex items-center space-x-4 text-sm text-gray-600">
                    <span>📁 {{ $photo->album->NamaAlbum }}</span>
                    <span>👤 {{ $photo->user->NamaLengkap }}</span>
                    <span>📅 {{ \Carbon\Carbon::parse($photo->TanggalUnggah)->format('M d, Y') }}</span>
                </div>
            </div>
            <div class="flex space-x-2">
                @if($photo->UserID == auth('gallery')->user()->UserID)
                    <a href="{{ route('photos.edit', $photo->FotoID) }}" class="btn-secondary">
                        Edit
                    </a>
                    <form action="{{ route('photos.destroy', $photo->FotoID) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger" onclick="return confirm('Are you sure you want to delete this photo?')">
                            Delete
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Photo Display and Interaction -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Photo Section -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-blue-100">
                <div class="aspect-video bg-gray-100">
                    @if($photo->LokasiFile)
                        <img src="{{ $photo->file_url }}" 
                             alt="{{ $photo->JudulFoto }}" 
                             class="w-full h-full object-contain">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                
                <!-- Action Buttons -->
                <div class="p-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <button type="button" onclick="toggleLike({{ $photo->FotoID }})" class="flex items-center space-x-2 {{ $isLiked ? 'text-red-600' : 'text-gray-600' }} hover:text-red-600 transition-all duration-300" id="like-btn-{{ $photo->FotoID }}">
                                <svg class="w-6 h-6 heart-icon {{ $isLiked ? 'fill-current text-red-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                <span id="like-count-{{ $photo->FotoID }}">{{ $photo->likes_count }}</span>
                        </button>
                        
                        <div class="flex items-center space-x-2 text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <span>{{ $photo->comment_count }} Comments</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($photo->DeskripsiFoto)
                <div class="bg-white rounded-xl shadow-lg p-6 mt-6 border border-blue-100">
                    <h3 class="font-semibold text-gray-900 mb-2">Description</h3>
                    <p class="text-gray-700">{{ $photo->DeskripsiFoto }}</p>
                </div>
            @endif
        </div>

        <!-- Comments Section -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg p-6 border border-blue-100">
                <h3 class="font-semibold text-gray-900 mb-4">Comments 💬</h3>
                
                <!-- Add Comment Form -->
                <form action="{{ route('photos.comment', $photo->FotoID) }}" method="POST" class="mb-6">
                    @csrf
                    <textarea 
                        name="IsiKomentar" 
                        class="input-field resize-none" 
                        placeholder="Add a comment..."
                        rows="3"
                        required
                    ></textarea>
                    <button type="submit" class="btn-primary w-full mt-2">
                        Post Comment
                    </button>
                </form>

                <!-- Comments List -->
                <div class="space-y-4 max-h-96 overflow-y-auto">
                    @if($photo->komentar->count() > 0)
                        @foreach($photo->komentar as $comment)
                            <div class="border-b border-gray-200 pb-4 last:border-b-0">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                            {{ substr($comment->user->NamaLengkap, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <h4 class="font-medium text-gray-900 text-sm">{{ $comment->user->NamaLengkap }}</h4>
                                            <div class="flex items-center space-x-2">
                                                <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($comment->TanggalKomentar)->format('M d, Y') }}</span>
                                                @if($comment->UserID == auth('gallery')->user()->UserID)
                                                    <button type="button" onclick="editComment({{ $comment->KomentarID }})" class="text-blue-600 hover:text-blue-800 text-xs">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" onclick="deleteComment({{ $comment->KomentarID }})" class="text-red-600 hover:text-red-800 text-xs">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                        <div id="comment-content-{{ $comment->KomentarID }}">
                                            <p class="text-gray-700 text-sm mt-1">{{ $comment->IsiKomentar }}</p>
                                        </div>
                                        <div id="comment-edit-{{ $comment->KomentarID }}" class="hidden">
                                            <textarea class="w-full p-2 border rounded text-sm" rows="2">{{ $comment->IsiKomentar }}</textarea>
                                            <div class="flex space-x-2 mt-2">
                                                <button type="button" onclick="saveComment({{ $comment->KomentarID }})" class="bg-blue-600 text-white px-3 py-1 rounded text-xs">Save</button>
                                                <button type="button" onclick="cancelEdit({{ $comment->KomentarID }})" class="bg-gray-600 text-white px-3 py-1 rounded text-xs">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <p class="text-sm">No comments yet. Be the first to comment!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Back Navigation -->
    <div class="mt-6">
        <a href="{{ request()->header('referer') ?: route('dashboard') }}" class="btn-secondary inline-flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back
        </a>
    </div>
</div>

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
                heartIcon.classList.add('fill-current', 'text-red-600');
                heartIcon.classList.remove('text-gray-600');
            } else {
                heartIcon.classList.remove('fill-current', 'text-red-600');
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

// Edit Comment Function
function editComment(commentId) {
    const contentDiv = document.getElementById(`comment-content-${commentId}`);
    const editDiv = document.getElementById(`comment-edit-${commentId}`);
    
    contentDiv.classList.add('hidden');
    editDiv.classList.remove('hidden');
}

// Cancel Edit Function
function cancelEdit(commentId) {
    const contentDiv = document.getElementById(`comment-content-${commentId}`);
    const editDiv = document.getElementById(`comment-edit-${commentId}`);
    
    contentDiv.classList.remove('hidden');
    editDiv.classList.add('hidden');
}

// Save Comment Function
function saveComment(commentId) {
    const editDiv = document.getElementById(`comment-edit-${commentId}`);
    const textarea = editDiv.querySelector('textarea');
    const newContent = textarea.value.trim();
    
    if (!newContent) {
        showNotification('Comment cannot be empty', 'error');
        return;
    }
    
    fetch(`/comments/${commentId}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            IsiKomentar: newContent
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const contentDiv = document.getElementById(`comment-content-${commentId}`);
            contentDiv.querySelector('p').textContent = data.comment.IsiKomentar;
            
            cancelEdit(commentId);
            showNotification(data.message, 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to update comment', 'error');
    });
}

// Delete Comment Function
function deleteComment(commentId) {
    if (!confirm('Are you sure you want to delete this comment?')) {
        return false;
    }
    
    fetch(`/comments/${commentId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the comment element
            const commentElement = document.getElementById(`comment-content-${commentId}`).closest('.border-b');
            commentElement.remove();
            
            showNotification(data.message, 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to delete comment', 'error');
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
