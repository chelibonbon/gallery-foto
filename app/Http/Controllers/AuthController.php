<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'Username' => 'required|string',
            'Password' => 'required|string',
        ]);

        $user = User::where('Username', $credentials['Username'])->first();

        if ($user && md5($credentials['Password']) === $user->Password) {
            Auth::guard('gallery')->login($user);
            $request->session()->regenerate();

            return redirect()->intended('/dashboard')
                ->with('success', 'Login berhasil! Selamat datang kembali.');
        }

        return back()->withErrors([
            'Username' => 'Username atau password salah.',
        ])->withInput($request->only('Username'));
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'Username' => 'required|string|max:255|unique:users',
            'Email' => 'required|string|email|max:255|unique:users',
            'Password' => 'required|string|min:6|confirmed',
            'NamaLengkap' => 'required|string|max:255',
            'Alamat' => 'nullable|string',
        ]);

        $user = User::create([
            'Username' => $validated['Username'],
            'Email' => $validated['Email'],
            'Password' => md5($validated['Password']),
            'NamaLengkap' => $validated['NamaLengkap'],
            'Alamat' => $validated['Alamat'] ?? '',
        ]);

        Auth::guard('gallery')->login($user);

        return redirect('/dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di Gallery Foto.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')
            ->with('success', 'Logout berhasil. Sampai jumpa lagi!');
    }

    public function dashboard()
    {
        $user = Auth::guard('gallery')->user();
        
        // Get user's albums with photo count
        $albums = \App\Models\Album::where('UserID', $user->UserID)
            ->withCount('fotos')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get recent photos with relationships
        $recentPhotos = \App\Models\Foto::where('UserID', $user->UserID)
            ->with(['user', 'album'])
            ->withCount(['komentar', 'likes'])
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Get statistics
        $totalPhotos = \App\Models\Foto::where('UserID', $user->UserID)->count();
        $totalAlbums = \App\Models\Album::where('UserID', $user->UserID)->count();
        $totalLikes = \App\Models\LikeFoto::where('UserID', $user->UserID)->count();
        $totalComments = \App\Models\KomentarFoto::where('UserID', $user->UserID)->count();

        return view('dashboard', compact(
            'user',
            'albums', 
            'recentPhotos',
            'totalPhotos',
            'totalAlbums',
            'totalLikes',
            'totalComments'
        ));
    }
}
