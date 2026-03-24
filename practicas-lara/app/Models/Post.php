<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['id', 'title', 'content', 'image', 'user_id'];

    // Paso 11: un post pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
