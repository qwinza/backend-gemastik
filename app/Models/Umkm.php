<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $fillable = ['user_id', 'nama_usaha', 'nama_pemilik'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
