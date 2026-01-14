<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;

    protected $primaryKey = 'UserID';

    protected $fillable = [
        'Username',
        'Password',
        'Email',
        'NamaLengkap',
        'Alamat',
    ];

    protected $hidden = [
        'Password',
    ];

    /**
     * Untuk auth Laravel karena kolom password bukan "password"
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }

    /**
     * RELATIONSHIPS
     */
    public function albums()
    {
        return $this->hasMany(Album::class, 'UserID');
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'UserID');
    }
}
