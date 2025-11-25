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
        Schema::table('teachers', function (Blueprint $table) {
            // Menambahkan kolom baru
            $table->string('university')->nullable()->after('position'); // Nama Kampus
            $table->year('graduation_year')->nullable()->after('university'); // Tahun Lulus
            $table->date('birth_date')->nullable()->after('graduation_year'); // Tanggal Lahir
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['university', 'graduation_year', 'birth_date']);
        });
    }
};
