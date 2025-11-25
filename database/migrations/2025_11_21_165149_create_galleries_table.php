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
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul Album/Kegiatan
            $table->text('description')->nullable();
            $table->string('image_path'); // Foto
            $table->enum('type', ['photo', 'video'])->default('photo');
            $table->string('video_url')->nullable(); // Jika tipe video (Youtube)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
