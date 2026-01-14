<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Foto;
use App\Models\Album;
use App\Models\KomentarFoto;
use App\Models\LikeFoto;

class PhotoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $photos = Foto::where('UserID', $user->UserID)
            ->with(['user', 'album'])
            ->withCount(['komentar', 'likes'])
            ->with(['likes' => function($query) use ($user) {
                $query->where('UserID', $user->UserID);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('photos.index', compact('photos'));
    }

    public function allPhotos()
    {
        $user = Auth::user();
        
        $photos = Foto::with(['user', 'album'])
            ->withCount(['komentar', 'likes'])
            ->with(['likes' => function($query) use ($user) {
                $query->where('UserID', $user->UserID);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('photos.all', compact('photos'));
    }

    public function create()
    {
        $albums = Album::where('UserID', Auth::user()->UserID)
            ->orderBy('NamaAlbum', 'asc')
            ->get();

        return view('photos.create', compact('albums'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'JudulFoto' => 'required|string|max:255',
            'DeskripsiFoto' => 'nullable|string',
            'AlbumID' => 'required|exists:albums,AlbumID',
            'LokasiFile' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('LokasiFile')) {
            $file = $request->file('LokasiFile');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . str_replace(' ', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $extension;
            $file->storeAs('photos', $filename, 'public');
            $validated['LokasiFile'] = 'photos/' . $filename;
        }

        $validated['UserID'] = Auth::user()->UserID;
        $validated['TanggalUnggah'] = now()->toDateString();

        Foto::create($validated);

        return redirect()->route('photos.index')
            ->with('success', 'Foto berhasil diunggah!');
    }

    public function show($id)
    {
        $photo = Foto::with(['user', 'album', 'komentar.user', 'likes.user'])
            ->findOrFail($id);

        $comments = KomentarFoto::where('FotoID', $id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        $isLiked = LikeFoto::where('FotoID', $id)
            ->where('UserID', Auth::user()->UserID)
            ->exists();

        return view('photos.show', compact('photo', 'comments', 'isLiked'));
    }

    public function edit($id)
    {
        $photo = Foto::where('UserID', Auth::user()->UserID)
            ->findOrFail($id);

        $albums = Album::where('UserID', Auth::user()->UserID)
            ->orderBy('NamaAlbum', 'asc')
            ->get();

        return view('photos.edit', compact('photo', 'albums'));
    }

    public function update(Request $request, $id)
    {
        $photo = Foto::where('UserID', Auth::user()->UserID)
            ->findOrFail($id);

        $validated = $request->validate([
            'JudulFoto' => 'required|string|max:255',
            'DeskripsiFoto' => 'nullable|string',
            'AlbumID' => 'required|exists:albums,AlbumID',
            'LokasiFile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('LokasiFile')) {
            // Delete old photo
            if ($photo->LokasiFile) {
                Storage::disk('public')->delete($photo->LokasiFile);
            }

            // Upload new photo
            $file = $request->file('LokasiFile');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . str_replace(' ', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $extension;
            $file->storeAs('photos', $filename, 'public');
            $validated['LokasiFile'] = 'photos/' . $filename;
        }

        $photo->update($validated);

        return redirect()->route('photos.index')
            ->with('success', 'Foto berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $photo = Foto::where('UserID', Auth::user()->UserID)
            ->findOrFail($id);

        // Delete photo file
        if ($photo->LokasiFile) {
            Storage::disk('public')->delete($photo->LokasiFile);
        }

        $photo->delete();

        return redirect()->route('photos.index')
            ->with('success', 'Foto berhasil dihapus!');
    }

    public function addComment(Request $request, $id)
    {
        $validated = $request->validate([
            'IsiKomentar' => 'required|string|max:1000',
        ]);

        KomentarFoto::create([
            'FotoID' => $id,
            'UserID' => Auth::user()->UserID,
            'IsiKomentar' => $validated['IsiKomentar'],
            'TanggalKomentar' => now()->toDateString(),
        ]);

        return redirect()->back()
            ->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function getComments($id)
    {
        $comments = KomentarFoto::where('FotoID', $id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($comments);
    }

    public function toggleLike($id)
    {
        $userId = Auth::user()->UserID;
        $existingLike = LikeFoto::where('FotoID', $id)
            ->where('UserID', $userId)
            ->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
        } else {
            LikeFoto::create([
                'FotoID' => $id,
                'UserID' => $userId,
                'TanggalLike' => now()->toDateString(),
            ]);
            $liked = true;
        }

        $likeCount = LikeFoto::where('FotoID', $id)->count();

        return response()->json([
            'success' => true,
            'is_liked' => $liked,
            'total_likes' => $likeCount,
            'message' => $liked ? 'Photo liked!' : 'Photo unliked!'
        ]);
    }

    public function editComment($id)
    {
        $comment = KomentarFoto::where('UserID', Auth::user()->UserID)
            ->findOrFail($id);
            
        return response()->json($comment);
    }

    public function updateComment(Request $request, $id)
    {
        $comment = KomentarFoto::where('UserID', Auth::user()->UserID)
            ->findOrFail($id);
            
        $validated = $request->validate([
            'IsiKomentar' => 'required|string|max:1000',
        ]);
        
        $comment->update([
            'IsiKomentar' => $validated['IsiKomentar'],
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil diperbarui!',
            'comment' => $comment->load('user')
        ]);
    }

    public function deleteComment($id)
    {
        $comment = KomentarFoto::where('UserID', Auth::user()->UserID)
            ->findOrFail($id);
            
        $comment->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil dihapus!'
        ]);
    }
}
