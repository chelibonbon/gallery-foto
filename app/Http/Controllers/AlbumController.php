<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Album;
use App\Models\Foto;


class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::where('UserID', Auth::user()->UserID)
            ->with(['user', 'fotos' => function($query) {
                $query->orderBy('created_at', 'desc');
            }])
            ->withCount('fotos')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('albums.index', compact('albums'));
    }

    public function create()
    {
        return view('albums.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'nullable|string',
        ]);

        $validated['UserID'] = Auth::user()->UserID;
        $validated['TanggalDibuat'] = now();

        Album::create($validated);

        return redirect()->route('albums.index')
            ->with('success', 'Album berhasil dibuat!');
    }

    public function show($id)
    {
        $album = Album::with(['user', 'fotos' => function($query) {
                $query->with(['user', 'komentar', 'likes'])
                      ->withCount(['komentar', 'likes'])
                      ->orderBy('created_at', 'desc');
            }])
            ->where('UserID', Auth::user()->UserID)
            ->findOrFail($id);

        return view('albums.show', compact('album'));
    }

    public function edit($id)
    {
        $album = Album::where('UserID', Auth::user()->UserID)
            ->findOrFail($id);

        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, $id)
    {
        $album = Album::where('UserID', Auth::user()->UserID)
            ->findOrFail($id);

        $validated = $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'nullable|string',
        ]);

        $album->update($validated);

        return redirect()->route('albums.index')
            ->with('success', 'Album berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $album = Album::where('UserID', Auth::user()->UserID)
            ->findOrFail($id);

        // Delete all photos in the album
        foreach ($album->fotos as $photo) {
            if ($photo->LokasiFile) {
                Storage::disk('public')->delete($photo->LokasiFile);
            }
            $photo->delete();
        }

        $album->delete();

        return redirect()->route('albums.index')
            ->with('success', 'Album dan semua foto di dalamnya berhasil dihapus!');
    }
}
