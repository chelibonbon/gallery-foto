<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('like_fotos', function (Blueprint $table) {
            $table->id('LikeID');
            $table->unsignedBigInteger('FotoID');
            $table->unsignedBigInteger('UserID');
            $table->date('TanggalLike');
            $table->timestamps();

            $table->foreign('FotoID')->references('FotoID')->on('fotos')->cascadeOnDelete();
            $table->foreign('UserID')->references('UserID')->on('users')->cascadeOnDelete();

            $table->unique(['FotoID', 'UserID']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('like_fotos');
    }
};
