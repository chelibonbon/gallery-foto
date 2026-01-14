@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div style="margin-bottom: 32px;">
    <h2 style="font-size: 28px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
        Welcome back, {{ Auth::guard('gallery')->user()->NamaLengkap }}!
    </h2>
    <p style="color: var(--text-secondary); font-size: 16px;">Manage your photos and albums</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number">{{ $albums->count() }}</div>
        <div class="stat-label">Albums</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $user->fotos()->count() }}</div>
        <div class="stat-label">Photos</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $recentPhotos->count() }}</div>
        <div class="stat-label">Recent</div>
    </div>
</div>

<!-- Quick Actions -->
<div style="display: flex; gap: 12px; margin-bottom: 32px;">
    <a href="{{ route('photos.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Upload Photo
    </a>
    <a href="{{ route('albums.create') }}" class="btn btn-secondary">
        <i class="fas fa-folder-plus"></i>
        Create Album
    </a>
    <a href="{{ route('photos.all') }}" class="btn btn-secondary">
        <i class="fas fa-images"></i>
        Browse All
    </a>
</div>

<!-- Recent Photos -->
@if($recentPhotos->count() > 0)
    <div style="margin-bottom: 32px;">
        <h3 style="font-size: 20px; font-weight: 600; color: var(--text-primary); margin-bottom: 16px;">
            Recent Photos
        </h3>
        <div class="photo-grid">
            @foreach($recentPhotos as $photo)
                <div class="photo-card">
                    <a href="{{ route('photos.show', $photo->FotoID) }}" style="text-decoration: none; color: inherit;">
                        @if($photo->LokasiFile)
                            <img src="{{ $photo->file_url }}" alt="{{ $photo->JudulFoto }}" class="photo-image">
                        @else
                            <div class="photo-image" style="display: flex; align-items: center; justify-content: center; background: var(--background);">
                                <i class="fas fa-image" style="font-size: 32px; color: var(--text-secondary);"></i>
                            </div>
                        @endif
                        <div class="photo-info">
                            <div class="photo-title">{{ $photo->JudulFoto }}</div>
                            
                            <!-- Like and Comment Actions -->
                            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 12px;">
                                <button onclick="toggleLike({{ $photo->FotoID }})" class="like-btn" data-photo-id="{{ $photo->FotoID }}" style="background: none; border: none; cursor: pointer; display: flex; align-items: center; gap: 6px; color: var(--text-secondary); transition: all 0.3s;">
                                    <i class="fas fa-heart heart-icon" style="font-size: 16px;"></i>
                                    <span style="font-size: 13px;">{{ $photo->likes_count }}</span>
                                </button>
                                <button onclick="toggleCommentSection({{ $photo->FotoID }})" style="background: none; border: none; cursor: pointer; display: flex; align-items: center; gap: 6px; color: var(--text-secondary); transition: all 0.3s;">
                                    <i class="fas fa-comment" style="font-size: 16px;"></i>
                                    <span style="font-size: 13px;">{{ $photo->comment_count }}</span>
                                </button>
                            </div>
                            
                            <div class="photo-meta">
                                <span>{{ $photo->created_at->diffForHumans() }}</span>
                            </div>
                            
                            <!-- User Info -->
                            <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px; padding-top: 8px; border-top: 1px solid var(--border);">
                                <div style="width: 24px; height: 24px; border-radius: 50%; background: var(--gradient-2); display: flex; align-items: center; justify-content: center; color: white; font-size: 10px; font-weight: 600;">
                                    {{ substr($photo->user->NamaLengkap, 0, 1) }}
                                </div>
                                <div style="flex: 1;">
                                    <div style="font-size: 12px; font-weight: 600; color: var(--text-primary);">{{ $photo->user->NamaLengkap }}</div>
                                    <div style="font-size: 11px; color: var(--text-secondary);">@{{ $photo->user->Username }}</div>
                                </div>
                            </div>
                        </div>
                    </a>
                    
                    <!-- Comment Section (Hidden by default) -->
                    <div id="comment-section-{{ $photo->FotoID }}" style="display: none; padding: 16px; border-top: 1px solid var(--border); background: var(--background);">
                        <!-- Add Comment -->
                        <div style="display: flex; gap: 8px; margin-bottom: 12px;">
                            <div style="width: 24px; height: 24px; border-radius: 50%; background: var(--gradient-1); display: flex; align-items: center; justify-content: center; color: white; font-size: 10px; font-weight: 600; flex-shrink: 0;">
                                {{ substr(Auth::guard('gallery')->user()->NamaLengkap, 0, 1) }}
                            </div>
                            <input 
                                type="text" 
                                id="comment-input-{{ $photo->FotoID }}"
                                placeholder="Add a comment..."
                                style="flex: 1; padding: 8px 12px; border: 1px solid var(--border); border-radius: 20px; font-size: 12px; background: var(--surface);"
                                onkeypress="if(event.key === 'Enter') addComment({{ $photo->FotoID }})">
                            <button onclick="addComment({{ $photo->FotoID }})" style="background: var(--gradient-1); color: white; border: none; border-radius: 50%; width: 24px; height: 24px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-paper-plane" style="font-size: 10px;"></i>
                            </button>
                        </div>
                        
                        <!-- Comments List -->
                        <div id="comments-list-{{ $photo->FotoID }}" style="max-height: 200px; overflow-y: auto;">
                            <!-- Comments will be loaded here via AJAX -->
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- My Albums -->
@if($albums->count() > 0)
    <div>
        <h3 style="font-size: 20px; font-weight: 600; color: var(--text-primary); margin-bottom: 16px;">
            My Albums
        </h3>
        <div class="photo-grid">
            @foreach($albums as $album)
                <div class="photo-card">
                    <a href="{{ route('albums.show', $album->AlbumID) }}" style="text-decoration: none; color: inherit;">
                        <div class="photo-image" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-folder" style="font-size: 48px; color: white;"></i>
                        </div>
                        <div class="photo-info">
                            <div class="photo-title">{{ $album->NamaAlbum }}</div>
                            <div class="photo-meta">
                                <span><i class="fas fa-camera"></i> {{ $album->photos_count }} photos</span>
                                <span>{{ \Carbon\Carbon::parse($album->TanggalDibuat)->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Empty State -->
@if($albums->count() == 0 && $recentPhotos->count() == 0)
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-camera"></i>
        </div>
        <div class="empty-title">No photos yet</div>
        <div class="empty-description">
            Start by uploading your first photo or creating an album to organize your memories.
        </div>
        <div style="display: flex; gap: 12px; justify-content: center;">
            <a href="{{ route('photos.create') }}" class="btn btn-primary">
                <i class="fas fa-upload"></i>
                Upload Photo
            </a>
            <a href="{{ route('albums.create') }}" class="btn btn-secondary">
                <i class="fas fa-folder-plus"></i>
                Create Album
            </a>
        </div>
    </div>
@endif

<!-- Floating Action Button -->
<a href="{{ route('photos.create') }}" class="fab">
    <i class="fas fa-plus"></i>
</a>

<script>
// Toggle Like Function
function toggleLike(photoId) {
    const btn = document.querySelector(`.like-btn[data-photo-id="${photoId}"]`);
    const icon = btn.querySelector('i');
    const count = btn.querySelector('span');
    
    // Add heart animation
    icon.classList.add('animate-heart');
    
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
            if (data.is_liked) {
                icon.style.color = '#ef4444';
                btn.style.color = '#ef4444';
            } else {
                icon.style.color = 'var(--text-secondary)';
                btn.style.color = 'var(--text-secondary)';
            }
            count.textContent = data.total_likes;
            
            // Remove animation class
            setTimeout(() => {
                icon.classList.remove('animate-heart');
            }, 600);
            
            // Show notification
            showNotification(data.message, data.is_liked ? 'success' : 'info');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to toggle like', 'error');
        // Remove animation class on error
        icon.classList.remove('animate-heart');
    });
}

// Toggle Comment Section
function toggleCommentSection(photoId) {
    const section = document.getElementById(`comment-section-${photoId}`);
    const isVisible = section.style.display !== 'none';
    
    // Hide all comment sections
    document.querySelectorAll('[id^="comment-section-"]').forEach(sec => {
        sec.style.display = 'none';
    });
    
    // Show current section if it was hidden
    if (!isVisible) {
        section.style.display = 'block';
        // Load comments if not already loaded
        loadComments(photoId);
    }
}

// Add Comment Function
function addComment(photoId) {
    const input = document.getElementById(`comment-input-${photoId}`);
    const commentText = input.value.trim();
    
    if (!commentText) return;
    
    fetch(`/photos/${photoId}/comment`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            IsiKomentar: commentText
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            loadComments(photoId);
            
            // Update comment count
            const commentBtn = document.querySelector(`button[onclick="toggleCommentSection(${photoId})"]`);
            const countSpan = commentBtn.querySelector('span');
            countSpan.textContent = data.total_comments;
            
            showNotification('Comment added successfully!', 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to add comment', 'error');
    });
}

// Load Comments Function
function loadComments(photoId) {
    // For now, we'll use the existing comments from the photo data
    // In a real implementation, you might want to create an API endpoint to fetch comments
    const commentsList = document.getElementById(`comments-list-${photoId}`);
    
    // Fetch comments via AJAX
    fetch(`/photos/${photoId}/comments`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            commentsList.innerHTML = data.comments.map(comment => `
                <div style="display: flex; gap: 8px; margin-bottom: 8px; padding: 8px; background: var(--surface); border-radius: 8px;">
                    <div style="width: 20px; height: 20px; border-radius: 50%; background: var(--gradient-3); display: flex; align-items: center; justify-content: center; color: white; font-size: 8px; font-weight: 600; flex-shrink: 0;">
                        ${comment.user ? comment.user.NamaLengkap[0] : 'U'}
                    </div>
                    <div style="flex: 1;">
                        <div style="font-size: 11px; font-weight: 600; color: var(--text-primary);">${comment.user ? comment.user.NamaLengkap : 'Unknown'}</div>
                        <div style="font-size: 11px; color: var(--text-secondary);">${comment.IsiKomentar}</div>
                    </div>
                </div>
            `).join('');
        }
    })
    .catch(error => {
        console.error('Error loading comments:', error);
        // Fallback: show empty state
        commentsList.innerHTML = '<div style="text-align: center; padding: 16px; color: var(--text-secondary); font-size: 12px;">No comments yet</div>';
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

// Add CSRF token meta tag if not exists
if (!document.querySelector('meta[name="csrf-token"]')) {
    const meta = document.createElement('meta');
    meta.name = 'csrf-token';
    meta.content = document.querySelector('input[name="_token"]')?.value || '';
    document.head.appendChild(meta);
}
</script>
@endsection
