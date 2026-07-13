<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LangueProgramme extends Model
{
    use HasFactory;
    protected $fillable = [
        'langue',
        'programme_id',
    ];
}
