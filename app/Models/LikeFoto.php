<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LikeFoto extends Model
{
    use HasFactory;

    protected $primaryKey = 'LikeID';

    protected $fillable = [
        'FotoID',
        'UserID',
        'TanggalLike',
    ];

    public function foto()
    {
        return $this->belongsTo(Foto::class, 'FotoID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }
}
