<?php
// app/Models/CourseSection.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSection extends Model
{
    use HasFactory;

    protected $fillable = ['course_id', 'title', 'sort_order'];

    // ── Relaciones existentes (sin cambios) ───────────────────

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    // ── NUEVA relación ← esto faltaba ─────────────────────────

    public function contents()
    {
        return $this->hasMany(SectionContent::class)->orderBy('slot');
    }

    // ── Helper: obtener slot específico ───────────────────────

    public function getSlot(string $slot): ?SectionContent
    {
        return $this->contents->firstWhere('slot', $slot);
    }
}
