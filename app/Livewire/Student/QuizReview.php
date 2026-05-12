<?php

namespace App\Livewire\Student;

use App\Models\GeneralSetting;
use App\Models\QuizAttempt;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class QuizReview extends Component
{
    public QuizAttempt $attempt;

    public function mount(QuizAttempt $attempt)
    {
        // Seguridad básica: solo el dueño del intento
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        // ✅ Validar que el usuario aún tiene acceso activo al curso del quiz
        $course = $attempt->quiz->course; // Asume relación quiz->course
        if (!$course) {
            abort(404, 'Curso no encontrado para este examen.');
        }

        $user = Auth::user();
        if ($user->role !== 'admin') {
            if (!$user->hasActiveEnrollment($course->id)) {
                $settings = GeneralSetting::first();
                if (!$settings || !$settings->isFreeModeCurrentlyActive()) {
                    abort(403, 'No puedes revisar este examen porque tu acceso al curso ha expirado.');
                }
            }
        }

        // Cargar relaciones necesarias
        $this->attempt->load([
            'quiz.questions.answers',
            'answers'
        ]);
    }

    public function render()
    {
        return view('livewire.student.quiz-review')->layout('layouts.classroom');
    }
}
