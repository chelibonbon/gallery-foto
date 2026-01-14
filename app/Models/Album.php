<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Album extends Model
{
    use HasFactory;

    protected $primaryKey = 'AlbumID';

    protected $fillable = [
        'NamaAlbum',
        'Deskripsi',
        'TanggalDibuat',
        'UserID',
    ];

    protected $dates = [
        'TanggalDibuat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'AlbumID');
    }
}
