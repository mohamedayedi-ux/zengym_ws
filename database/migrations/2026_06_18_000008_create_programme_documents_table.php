<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('programme_documents', function (Blueprint $table) {
            $table->id();
            $table->longText('path')->nullable();
            $table->string('titre')->nullable();
            $table->string('desc')->nullable();
            $table->unsignedBigInteger('programme_id')->nullable();
            $table->foreign('programme_id')
                ->references('id')
                ->on('programmes')
                ->onDelete('restrict')
                ->onUpdate('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programme_documents');
    }
};
