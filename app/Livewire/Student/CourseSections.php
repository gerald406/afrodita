<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Computed; // 👈 NUEVO
use Carbon\Carbon;                // 👈 NUEVO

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

    #[Computed]
    public function courseQuizzes()
    {
        return $this->course->quizzes()
            ->where('status', '!=', 'archived') // Ocultar archivados
            ->with(['attempts' => function ($query) {
                // Eager loading: Traer solo los intentos del alumno actual
                $query->where('user_id', Auth::id())->latest();
            }])
            ->get()
            ->map(function ($quiz) {
                $now = Carbon::now();

                // Extraer información de los intentos del alumno
                $completedAttempts = $quiz->attempts->where('status', 'completed');
                $attemptsCount = $completedAttempts->count();
                $bestAttempt = $completedAttempts->sortByDesc('score_obtained')->first();
                $lastAttempt = $quiz->attempts->first(); // Puede ser in_progress

                // 1. Lógica por defecto
                $isAvailable = $quiz->status === 'published';
                $availabilityMessage = '';

                // 2. Validación de Fechas
                if ($quiz->start_time && $now->lt($quiz->start_time)) {
                    $isAvailable = false;
                    $availabilityMessage = 'Disponible desde el ' . $quiz->start_time->format('d/m/Y H:i');
                } elseif ($quiz->end_time && $now->gt($quiz->end_time)) {
                    $isAvailable = false;
                    $availabilityMessage = 'Cerrado el ' . $quiz->end_time->format('d/m/Y H:i');
                }

                // 3. Validación de Límite de Intentos
                if ($quiz->max_attempts > 0 && $attemptsCount >= $quiz->max_attempts) {
                    $isAvailable = false;
                    $availabilityMessage = 'Límite de intentos alcanzado (' . $quiz->max_attempts . ')';
                }

                // Devolvemos un objeto limpio para la vista Blade
                return (object)[
                    'id'                   => $quiz->id,
                    'title'                => $quiz->title,
                    'description'          => $quiz->description,
                    'duration_minutes'     => $quiz->duration_minutes,
                    'passing_score'        => $quiz->passing_score,
                    'max_attempts'         => $quiz->max_attempts,
                    'is_available'         => $isAvailable,
                    'availability_message' => $availabilityMessage,
                    'attempts_count'       => $attemptsCount,
                    'best_attempt'         => $bestAttempt,
                    'last_attempt'         => $lastAttempt,
                ];
            });
    }

    /* public function render()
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
    } */

    public function render()
    {
        // 1. Obtener las secciones del curso (Mantenemos tu lógica con el FIX del orden secuencial 'asc')
        $sections = $this->course
            ->sections()
            ->with('contents')
            ->reorder('sort_order', 'asc')
            ->take($this->loadedCount)
            ->get()
            ->each(function ($section) {
                $section->contents->each(function ($content) {
                    if ($content->slot === 'video' && $content->video_iframe) {
                        $content->thumbnail = $this->getYoutubeThumbnail($content->video_iframe);
                    }
                });
            });

        // ⚡ 2. OBTENCIÓN DIRECTA Y SEGURA DE EXÁMENES (Evita fallos de relación y Livewire magic)
        $now = \Carbon\Carbon::now();
        $quizzes = \App\Models\Quiz::where('course_id', $this->course->id)
            ->where('status', '!=', 'archived') // Muestra publicados ('published') y en prueba ('draft')
            ->latest()
            ->with(['attempts' => function ($query) {
                // Traer solo intentos del alumno actual para evitar N+1 queries
                $query->where('user_id', \Illuminate\Support\Facades\Auth::id())->latest();
            }])
            ->get()
            ->map(function ($quiz) use ($now) {
                $completedAttempts = $quiz->attempts->where('status', 'completed');
                $attemptsCount = $completedAttempts->count();
                $bestAttempt = $completedAttempts->sortByDesc('score_obtained')->first();
                $lastAttempt = $quiz->attempts->first();

                $isAvailable = $quiz->status === 'published';
                $availabilityMessage = '';

                // Validación de Fechas
                if ($quiz->start_time && $now->lt($quiz->start_time)) {
                    $isAvailable = false;
                    $availabilityMessage = 'Disponible desde el ' . $quiz->start_time->format('d/m/Y H:i');
                } elseif ($quiz->end_time && $now->gt($quiz->end_time)) {
                    $isAvailable = false;
                    $availabilityMessage = 'Cerrado el ' . $quiz->end_time->format('d/m/Y H:i');
                }

                // Validación de Límite de Intentos
                if ($quiz->max_attempts > 0 && $attemptsCount >= $quiz->max_attempts) {
                    $isAvailable = false;
                    $availabilityMessage = 'Límite de intentos alcanzado (' . $quiz->max_attempts . ')';
                }

                return (object)[
                    'id'                   => $quiz->id,
                    'title'                => $quiz->title,
                    'description'          => $quiz->description,
                    'duration_minutes'     => $quiz->duration_minutes,
                    'passing_score'        => $quiz->passing_score,
                    'max_attempts'         => $quiz->max_attempts,
                    'is_available'         => $isAvailable,
                    'availability_message' => $availabilityMessage,
                    'attempts_count'       => $attemptsCount,
                    'best_attempt'         => $bestAttempt,
                    'last_attempt'         => $lastAttempt,
                ];
            });
        // dd($quizzes);

        // 3. Pasamos las variables explícitamente a la vista vía compact()
        return view('livewire.student.course-sections', compact('sections', 'quizzes'))
            ->layout('layouts.classroom');
    }
}
