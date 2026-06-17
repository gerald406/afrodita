<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Quiz;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SimulacrosList extends Component
{
    public function render()
    {
        $userId = Auth::id();
        $now = Carbon::now();

        // 1. OBTENER CURSOS ADQUIRIDOS: Buscamos en qué cursos está matriculado activamente
        $enrolledCourseIds = Enrollment::where('user_id', $userId)
            ->where('status', 'active')
            ->pluck('course_id');

        // 2. OBTENER EXÁMENES DE ESOS CURSOS
        $quizzes = Quiz::whereIn('course_id', $enrolledCourseIds)
            ->where('status', '!=', 'archived')
            ->with(['course', 'attempts' => function ($query) use ($userId) {
                // Traer solo los intentos de este estudiante
                $query->where('user_id', $userId)->latest();
            }])
            ->latest()
            ->get()
            ->map(function ($quiz) use ($now) {
                $completedAttempts = $quiz->attempts->where('status', 'completed');
                $attemptsCount = $completedAttempts->count();
                $bestAttempt = $completedAttempts->sortByDesc('score_obtained')->first();
                $lastAttempt = $quiz->attempts->first();

                $isAvailable = $quiz->status === 'published';
                $availabilityMessage = '';

                // Validaciones de Fecha e Intentos
                if ($quiz->start_time && $now->lt($quiz->start_time)) {
                    $isAvailable = false;
                    $availabilityMessage = 'Disponible el ' . $quiz->start_time->format('d/m/Y');
                } elseif ($quiz->end_time && $now->gt($quiz->end_time)) {
                    $isAvailable = false;
                    $availabilityMessage = 'Cerrado el ' . $quiz->end_time->format('d/m/Y');
                }

                if ($quiz->max_attempts > 0 && $attemptsCount >= $quiz->max_attempts) {
                    $isAvailable = false;
                    $availabilityMessage = 'Límite de intentos alcanzado';
                }

                return (object)[
                    'id'                   => $quiz->id,
                    'title'                => $quiz->title,
                    'course_title'         => $quiz->course->title, // 👈 Extraemos el nombre del curso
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

        // ⚠️ Asegúrate de cambiar 'layouts.app' por el layout que use tu panel de estudiante
        return view('livewire.student.simulacros-list', compact('quizzes'))
            ->layout('layouts.web');
    }
}
