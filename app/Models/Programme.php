<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',
        'date',
        'heure',
        'nbr_participant',
        'titre',
        'sujet',
        'desc',
        'frais',
        'devise',
        'lieu',
        'nbr_place_max',
        'contact',
        'categ_programme_id',
        'instructeur_id',
        'organisateur_id',
        'user_id',
        'approuver',
        'refuser',
        'realiser',
        'encaisse',
        'enligne',
        'photo_principale',
        'path_livret_scientifique',
        'path_presentation_power_point',
        'path_video_basicone',
        'path_prog_de_programme',
        'enligne_url',
    ];
    public function candidats()
    {
        return $this->hasMany(ProgrammeCandidat::class);
    }

    public function utilisateurs()
    {
        return $this->hasMany(ProgrammeUser::class);
    }
    public function photos()
    {
        return $this->hasMany(ProgrammePhotos::class);
    }
    public function videos()
    {
        return $this->hasMany(ProgrammeVideos::class);
    }
    public function documents()
    {
        return $this->hasMany(ProgrammeDocument::class);
    }
    public function audios()
    {
        return $this->hasMany(ProgrammeAudio::class);
    }
}
