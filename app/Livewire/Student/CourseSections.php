<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseSections extends Component
{
    public Course $course;

    public int $loadedCount  = 2;
    public int $totalSections = 0;
    public bool $hasMore     = false;

    public function mount(Course $course)
    {
        $this->course = $course;
        $this->authorizeAccess();

        $this->totalSections = $course->sections()->count();
        $this->hasMore       = $this->totalSections > $this->loadedCount;
    }

    private function authorizeAccess(): void
    {
        $user = Auth::user();
        if ($user->role === 'admin') return;

        // Usar el nuevo helper que verifica expiración
        if ($user->hasActiveEnrollment($this->course->id)) {
            return;
        }

        // Modo gratuito global (si está activo)
        $settings = GeneralSetting::first();
        if ($settings && $settings->isFreeModeCurrentlyActive()) return;

        abort(403, 'No tienes acceso a este curso o tu suscripción ha expirado.');
    }

    public function loadMore(): void
    {
        if ($this->loadedCount >= $this->totalSections) return;

        $this->loadedCount += 2;
        $this->hasMore = $this->loadedCount < $this->totalSections;
    }

    public function getYoutubeThumbnail(string $embedUrl): string
    {
        if (preg_match('/youtube\.com\/embed\/([a-zA-Z0-9_\-]+)/', $embedUrl, $m)) {
            return "https://img.youtube.com/vi/{$m[1]}/mqdefault.jpg";
        }
        if (str_contains($embedUrl, 'vimeo.com')) {
            return $this->course->image_path ?? '';
        }
        return $this->course->image_path ?? '';
    }

    public function render()
    {
        $sections = $this->course
            ->sections()
            ->with('contents')
            ->reorder('sort_order', 'desc')
            ->take($this->loadedCount)
            ->get()
            ->each(function ($section) {
                $section->contents->each(function ($content) {
                    if ($content->slot === 'video' && $content->video_iframe) {
                        $content->thumbnail = $this->getYoutubeThumbnail($content->video_iframe);
                    }
                });
            });

        return view('livewire.student.course-sections', [
            'sections' => $sections,
        ])->layout('layouts.classroom');
    }
}
