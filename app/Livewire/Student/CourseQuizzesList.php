<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\GeneralSetting;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseQuizzesList extends Component
{
    public Course $course;

    public function mount(Course $course)
    {
        $this->course = $course;
        $this->authorizeAccess(); // ✅ Validar acceso al curso
    }

    private function authorizeAccess(): void
    {
        $user = Auth::user();
        if ($user->role === 'admin') return;

        if (!$user->hasActiveEnrollment($this->course->id)) {
            $settings = GeneralSetting::first();
            if ($settings && $settings->isFreeModeCurrentlyActive()) return;

            abort(403, 'No tienes acceso a este curso o tu suscripción ha expirado.');
        }
    }

    public function render()
    {
        $user = Auth::user();

        $quizzes = $this->course->quizzes()
            ->where('status', 'published')
            ->withCount('questions')
            ->withSum('questions', 'points')
            ->latest()
            ->get();

        $quizzes->map(function ($quiz) use ($user) {
            $quiz->userAttempt = QuizAttempt::where('quiz_id', $quiz->id)
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->first();
            return $quiz;
        });

        return view('livewire.student.course-quizzes-list', [
            'quizzes' => $quizzes
        ])->layout('layouts.classroom');
    }
}
