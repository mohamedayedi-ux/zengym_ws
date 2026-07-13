<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgrammeUser extends Model
{
    use HasFactory;
    protected $fillable = [
        'date_validation',
        'programme_id',
        'user_id',

    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
