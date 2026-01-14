<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Foto extends Model
{
    use HasFactory;

    protected $primaryKey = 'FotoID';

    protected $fillable = [
        'JudulFoto',
        'DeskripsiFoto',
        'TanggalUnggah',
        'LokasiFile',
        'AlbumID',
        'UserID',
    ];

    public function album()
    {
        return $this->belongsTo(Album::class, 'AlbumID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    public function komentar()
    {
        return $this->hasMany(KomentarFoto::class, 'FotoID');
    }

    public function likes()
    {
        return $this->hasMany(LikeFoto::class, 'FotoID');
    }

    public function getFileUrlAttribute()
    {
        if (!$this->LokasiFile) {
            return null;
        }
        
        // Use the current request base URL for dynamic generation
        $baseUrl = request()->getSchemeAndHttpHost();
        
        // Ensure the file path starts with 'photos/'
        $filePath = $this->LokasiFile;
        if (!str_starts_with($filePath, 'photos/')) {
            $filePath = 'photos/' . $filePath;
        }
        
        // Encode the filename part to handle spaces and special characters
        $pathParts = explode('/', $filePath);
        $filename = end($pathParts);
        $directory = implode('/', array_slice($pathParts, 0, -1));
        
        return $baseUrl . '/storage/' . $directory . '/' . rawurlencode($filename);
    }
}
