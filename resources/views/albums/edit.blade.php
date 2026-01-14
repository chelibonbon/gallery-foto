@extends('layouts.app')

@section('title', 'Edit Album')
@section('page-title', 'Edit Album')

@section('content')
<!-- Breadcrumb -->
<div style="margin-bottom: 24px;">
    <a href="{{ route('albums.index') }}" style="color: var(--primary); text-decoration: none; font-size: 14px;">
        <i class="fas fa-arrow-left"></i> Back to My Albums
    </a>
</div>

<!-- Edit Form -->
<div style="max-width: 600px; margin: 0 auto;">
    <div style="background: var(--surface); border-radius: 20px; padding: 32px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05); border: 1px solid var(--border);">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 32px;">
            <div style="width: 80px; height: 80px; background: var(--gradient-2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <i class="fas fa-folder-edit" style="color: white; font-size: 32px;"></i>
            </div>
            <h2 style="font-size: 24px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px;">Edit Album</h2>
            <p style="color: var(--text-secondary);">Update your album details</p>
        </div>

        <!-- Album Stats -->
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 24px;">
            <div style="background: var(--gradient-1); color: white; padding: 16px; border-radius: 12px; text-align: center;">
                <div style="font-size: 24px; font-weight: 700;">{{ $album->photos_count }}</div>
                <div style="font-size: 12px; opacity: 0.8;">Photos</div>
            </div>
            <div style="background: var(--gradient-2); color: white; padding: 16px; border-radius: 12px; text-align: center;">
                <div style="font-size: 24px; font-weight: 700;">{{ $album->created_at->format('M d, Y') }}</div>
                <div style="font-size: 12px; opacity: 0.8;">Created</div>
            </div>
        </div>

        <form action="{{ route('albums.update', $album->AlbumID) }}" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
            @csrf
            @method('PUT')

            <!-- Album Name Field -->
            <div>
                <label for="NamaAlbum" style="display: block; font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                    Album Name <span style="color: #ef4444;">*</span>
                </label>
                <input 
                    type="text" 
                    id="NamaAlbum" 
                    name="NamaAlbum" 
                    value="{{ old('NamaAlbum', $album->NamaAlbum) }}"
                    required
                    maxlength="255"
                    style="width: 100%; padding: 12px 16px; border: 2px solid var(--border); border-radius: 12px; font-size: 14px; color: var(--text-primary); background: var(--surface); transition: all 0.3s;"
                    placeholder="Enter album name">
                @error('NamaAlbum')
                    <p style="color: #ef4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description Field -->
            <div>
                <label for="Deskripsi" style="display: block; font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                    Description
                </label>
                <textarea 
                    id="Deskripsi" 
                    name="Deskripsi" 
                    rows="4"
                    style="width: 100%; padding: 12px 16px; border: 2px solid var(--border); border-radius: 12px; font-size: 14px; color: var(--text-primary); background: var(--surface); transition: all 0.3s; resize: vertical;"
                    placeholder="Add a description for your album">{{ old('Deskripsi', $album->Deskripsi) }}</textarea>
                @error('Deskripsi')
                    <p style="color: #ef4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 12px; margin-top: 8px;">
                <button type="submit" style="flex: 1; padding: 14px 24px; background: var(--gradient-2); color: white; border: none; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(240, 147, 251, 0.3);">
                    <i class="fas fa-save"></i> Update Album
                </button>
                <a href="{{ route('albums.show', $album->AlbumID) }}" style="flex: 1; padding: 14px 24px; background: var(--surface); color: var(--text-primary); border: 2px solid var(--border); border-radius: 12px; font-size: 14px; font-weight: 600; text-decoration: none; text-align: center; transition: all 0.3s;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
input:focus, textarea:focus, select:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(0, 149, 246, 0.1);
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(240, 147, 251, 0.4);
}

a:hover {
    background: var(--gradient-2);
    color: white;
    border-color: transparent;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(240, 147, 251, 0.4);
}
</style>
@endsection
