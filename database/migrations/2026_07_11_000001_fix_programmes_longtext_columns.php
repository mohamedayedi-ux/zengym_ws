<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ces colonnes stockent des fichiers/images encodés en base64
        // (photo, livret scientifique, présentation PPT, vidéo, programme PDF).
        // VARCHAR(255) est beaucoup trop petit -> passage en LONGTEXT,
        // en miroir de ce qui est déjà utilisé pour programme_photos/documents/videos/audio.
        DB::statement('ALTER TABLE programmes MODIFY photo_principale LONGTEXT NULL');
        DB::statement('ALTER TABLE programmes MODIFY path_livret_scientifique LONGTEXT NULL');
        DB::statement('ALTER TABLE programmes MODIFY path_presentation_power_point LONGTEXT NULL');
        DB::statement('ALTER TABLE programmes MODIFY path_video_basicone LONGTEXT NULL');
        DB::statement('ALTER TABLE programmes MODIFY path_prog_de_programme LONGTEXT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE programmes MODIFY photo_principale VARCHAR(255) NULL");
        DB::statement("ALTER TABLE programmes MODIFY path_livret_scientifique VARCHAR(255) NULL");
        DB::statement("ALTER TABLE programmes MODIFY path_presentation_power_point VARCHAR(255) NULL");
        DB::statement("ALTER TABLE programmes MODIFY path_video_basicone VARCHAR(255) NULL");
        DB::statement("ALTER TABLE programmes MODIFY path_prog_de_programme VARCHAR(255) NULL");
    }
};
