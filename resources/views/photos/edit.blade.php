@extends('layouts.app')

@section('title', 'Edit Photo')
@section('page-title', 'Edit Photo')

@section('content')
<!-- Breadcrumb -->
<div style="margin-bottom: 24px;">
    <a href="{{ route('photos.index') }}" style="color: var(--primary); text-decoration: none; font-size: 14px;">
        <i class="fas fa-arrow-left"></i> Back to My Photos
    </a>
</div>

<!-- Edit Form -->
<div style="max-width: 600px; margin: 0 auto;">
    <div style="background: var(--surface); border-radius: 20px; padding: 32px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05); border: 1px solid var(--border);">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 32px;">
            <div style="width: 80px; height: 80px; background: var(--gradient-1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <i class="fas fa-edit" style="color: white; font-size: 32px;"></i>
            </div>
            <h2 style="font-size: 24px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px;">Edit Photo</h2>
            <p style="color: var(--text-secondary);">Update your photo details</p>
        </div>

        <!-- Current Image Preview -->
        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">Current Image</label>
            @if($photo->LokasiFile)
                <div style="width: 100%; height: 200px; border-radius: 12px; overflow: hidden; border: 2px solid var(--border);">
                    <img src="{{ $photo->file_url }}" alt="{{ $photo->JudulFoto }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            @else
                <div style="width: 100%; height: 200px; background: var(--background); border-radius: 12px; display: flex; align-items: center; justify-content: center; border: 2px solid var(--border);">
                    <i class="fas fa-image" style="color: var(--text-secondary); font-size: 32px;"></i>
                </div>
            @endif
        </div>

        <form action="{{ route('photos.update', $photo->FotoID) }}" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
            @csrf
            @method('PUT')

            <!-- Title Field -->
            <div>
                <label for="JudulFoto" style="display: block; font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                    Photo Title <span style="color: #ef4444;">*</span>
                </label>
                <input 
                    type="text" 
                    id="JudulFoto" 
                    name="JudulFoto" 
                    value="{{ old('JudulFoto', $photo->JudulFoto) }}"
                    required
                    maxlength="255"
                    style="width: 100%; padding: 12px 16px; border: 2px solid var(--border); border-radius: 12px; font-size: 14px; color: var(--text-primary); background: var(--surface); transition: all 0.3s;"
                    placeholder="Enter photo title">
                @error('JudulFoto')
                    <p style="color: #ef4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description Field -->
            <div>
                <label for="DeskripsiFoto" style="display: block; font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                    Description
                </label>
                <textarea 
                    id="DeskripsiFoto" 
                    name="DeskripsiFoto" 
                    rows="4"
                    style="width: 100%; padding: 12px 16px; border: 2px solid var(--border); border-radius: 12px; font-size: 14px; color: var(--text-primary); background: var(--surface); transition: all 0.3s; resize: vertical;"
                    placeholder="Add a description for your photo">{{ old('DeskripsiFoto', $photo->DeskripsiFoto) }}</textarea>
                @error('DeskripsiFoto')
                    <p style="color: #ef4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Album Field -->
            <div>
                <label for="AlbumID" style="display: block; font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">
                    Album <span style="color: #ef4444;">*</span>
                </label>
                <select 
                    id="AlbumID" 
                    name="AlbumID" 
                    required
                    style="width: 100%; padding: 12px 16px; border: 2px solid var(--border); border-radius: 12px; font-size: 14px; color: var(--text-primary); background: var(--surface); transition: all 0.3s;">
                    <option value="">Select an album</option>
                    @foreach($albums as $album)
                        <option value="{{ $album->AlbumID }}" {{ old('AlbumID', $photo->AlbumID) == $album->AlbumID ? 'selected' : '' }}>
                            {{ $album->NamaAlbum }}
                        </option>
                    @endforeach
                </select>
                @error('AlbumID')
                    <p style="color: #ef4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 12px; margin-top: 8px;">
                <button type="submit" style="flex: 1; padding: 14px 24px; background: var(--gradient-1); color: white; border: none; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                    <i class="fas fa-save"></i> Update Photo
                </button>
                <a href="{{ route('photos.show', $photo->FotoID) }}" style="flex: 1; padding: 14px 24px; background: var(--surface); color: var(--text-primary); border: 2px solid var(--border); border-radius: 12px; font-size: 14px; font-weight: 600; text-decoration: none; text-align: center; transition: all 0.3s;">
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
    box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
}

a:hover {
    background: var(--gradient-1);
    color: white;
    border-color: transparent;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
}
</style>
@endsection
