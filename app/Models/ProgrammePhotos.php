<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgrammePhotos extends Model
{
    use HasFactory;
    protected $fillable = [
        'photo',
        'titre',
        'desc',
        'programme_id',

    ];
    public function programme()
    {
        return $this->belongsTo(Programme::class, 'programme_id');
    }
}
