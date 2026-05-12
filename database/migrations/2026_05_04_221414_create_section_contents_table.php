<?php
// database/migrations/xxxx_create_section_contents_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('section_contents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_section_id')
                ->constrained()
                ->cascadeOnDelete();

            // Slot fijo — 1 por sección de cada tipo
            $table->enum('slot', ['material', 'video', 'solucionario']);

            // Título descriptivo (opcional)
            $table->string('title')->nullable();

            // ── Para: material y solucionario ─────────────────
            $table->enum('file_type', ['pdf', 'link', 'image'])->nullable();
            $table->string('path_or_url', 500)->nullable();

            // ── Para: video ───────────────────────────────────
            $table->text('video_iframe')->nullable();

            // Garantiza máximo 1 slot de cada tipo por sección
            $table->unique(['course_section_id', 'slot']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_contents');
    }
};
