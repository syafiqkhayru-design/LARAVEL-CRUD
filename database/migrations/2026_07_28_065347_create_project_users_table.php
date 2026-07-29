<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{ // <-- PERIKSA: Pastikan kurung kurawal ini ADA sebelum kata 'public'
    public function up(): void
    {
        Schema::create('project_users', function (Blueprint $table) {
            $table->id('id_project_user'); // atau $table->id();
            $table->string('id_project');  // Pastikan namanya 'id_project'
            $table->unsignedBigInteger('id_user'); // Pastikan namanya 'id_user'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_users');
    }
}; // <-- PERIKSA: Pastikan ada penutup kurung kurawal dan titik koma