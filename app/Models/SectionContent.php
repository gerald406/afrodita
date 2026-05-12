<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SectionContent extends Model
{
    use HasFactory;

    // ── ESTE ES EL ARRAY QUE ESTABA CORRUPTO ─────────────────
    protected $fillable = [
        'course_section_id',   // ← verificar que esté
        'slot',
        'title',
        'file_type',
        'path_or_url',
        'video_iframe',
    ];

    // ── Relaciones ────────────────────────────────────────────

    public function section()
    {
        return $this->belongsTo(CourseSection::class, 'course_section_id');
    }

    // ── Helpers ───────────────────────────────────────────────

    public function hasContent(): bool
    {
        return match ($this->slot) {
            'video'  => !empty($this->video_iframe),
            default  => !empty($this->path_or_url),
        };
    }

    public function getFileIconAttribute(): string
    {
        return match ($this->file_type) {
            'pdf'   => 'fa-file-pdf text-red-500',
            'image' => 'fa-file-image text-blue-500',
            'link'  => 'fa-link text-indigo-500',
            default => 'fa-file text-gray-400',
        };
    }

    public function getPublicUrlAttribute(): ?string
    {
        if (!$this->path_or_url) return null;

        if ($this->file_type === 'link') {
            return $this->path_or_url;
        }

        return Storage::url($this->path_or_url);
    }
}
