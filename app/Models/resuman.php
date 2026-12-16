<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class resuman extends Authenticatable
{
    /**
     * Nama tabel yang digunakan model ini.
     * Modul resuman digunakan untuk mengelola data user aplikasi.
     */
    protected $table = 'users';

    /**
     * Atribut yang boleh diisi secara massal.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut model.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
