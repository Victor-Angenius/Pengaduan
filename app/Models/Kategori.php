<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function inputaspirasi()
    {
        return $this->hasMany(InputAspirasi::class, 'kategori_id', 'id');
    }
}
