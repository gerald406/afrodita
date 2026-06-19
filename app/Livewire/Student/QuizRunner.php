<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class QuizRunner extends Component
{
    public Quiz $quiz;
    public $questions;
    public $currentQuestionIndex = 0;

    public ?QuizAttempt $currentAttempt = null;
    public $selectedAnswers = [];

    public $isFinished = false;
    public $score = 0;

    public $attemptsCount     = 0;
    public $remainingAttempts = 0;
    public $totalPoints = 0;

    public bool $isPassed = false;
    public bool $showFeedback = false;

    public function mount(Quiz $quiz)
    {
        $user = Auth::user();
        $course = $quiz->course;

        // Validar acceso al curso
        if (!$user->hasActiveEnrollment($course->id) && $user->role !== 'admin') {
            abort(403, 'No tienes acceso a este examen porque tu suscripción ha expirado o no estás matriculado.');
        }

        $query = $this->quiz->questions()->with('answers');

        // Aplicar orden aleatorio si está configurado
        if ($this->quiz->is_randomized) {
            $query->inRandomOrder();
        } else {
            $query->orderBy('sort_order', 'asc');
        }

        // 🛠️ FIX OPCIÓN B: Ignorar 'questions_to_show' y forzar a traer TODAS las preguntas
        $this->questions = $query->get();

        if ($this->questions->isEmpty()) {
            abort(404, 'Este examen aún no tiene preguntas configuradas.');
        }

        // Calcular el total de puntos posibles
        $this->totalPoints = $this->questions->sum('points');

        $this->initializeState();
    }

    public function initializeState()
    {
        $this->currentAttempt = QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $this->quiz->id)
            ->where('status', 'in_progress')
            ->first();

        if ($this->currentAttempt) {
            $this->currentQuestionIndex = $this->currentAttempt->current_question_index;

            // Hidratar respuestas de un intento en progreso
            foreach ($this->currentAttempt->answers as $ans) {
                $this->selectedAnswers[$ans->question_id] = $ans->question_answer_id;
            }
        } else {
            $lastAttempt = QuizAttempt::where('user_id', Auth::id())
                ->where('quiz_id', $this->quiz->id)
                ->where('status', '!=', 'in_progress')
                ->latest()
                ->first();

            if ($lastAttempt) {
                $this->currentAttempt = $lastAttempt;
                $this->score          = $lastAttempt->score_obtained;
                $this->isFinished     = true;

                // 🛠️ FIX RETROALIMENTACIÓN: Hidratar las respuestas del intento finalizado
                foreach ($lastAttempt->answers as $ans) {
                    $this->selectedAnswers[$ans->question_id] = $ans->question_answer_id;
                }
            } else {
                $this->startNewAttempt();
            }
        }

        $this->refreshAttemptsCount();
    }

    public function startNewAttempt()
    {
        $this->refreshAttemptsCount();

        if ($this->quiz->max_attempts > 0 && $this->remainingAttempts <= 0) {
            return;
        }

        $this->currentAttempt = QuizAttempt::create([
            'user_id'                => Auth::id(),
            'quiz_id'                => $this->quiz->id,
            'started_at'             => Carbon::now(),
            'status'                 => 'in_progress',
            'current_question_index' => 0,
            'score_obtained'         => 0,
        ]);

        $this->currentQuestionIndex = 0;
        $this->selectedAnswers      = [];
        $this->isFinished           = false;
        $this->score                = 0;
        $this->showFeedback         = false;
    }

    public function refreshAttemptsCount()
    {
        $this->attemptsCount = QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $this->quiz->id)
            ->count();

        $this->remainingAttempts = $this->quiz->max_attempts == 0
            ? 9999
            : max(0, $this->quiz->max_attempts - $this->attemptsCount);
    }

    public function getCurrentQuestionProperty()
    {
        return $this->questions[$this->currentQuestionIndex] ?? null;
    }

    public function getAnsweredCountProperty(): int
    {
        return count($this->selectedAnswers);
    }

    public function getScorePercentageProperty(): int
    {
        if ($this->totalPoints <= 0) return 0;
        return min(100, round(($this->score / $this->totalPoints) * 100));
    }

    public function getPassingPercentageProperty(): int
    {
        return (int) ($this->quiz->passing_score ?? 0);
    }

    public function toggleFeedback()
    {
        $this->showFeedback = !$this->showFeedback;
    }

    public function nextQuestion()
    {
        if ($this->currentQuestionIndex < $this->questions->count() - 1) {
            $this->currentQuestionIndex++;
            if ($this->currentAttempt?->status === 'in_progress') {
                $this->currentAttempt->update([
                    'current_question_index' => $this->currentQuestionIndex,
                ]);
            }
        }
    }

    public function prevQuestion()
    {
        if ($this->currentQuestionIndex > 0) {
            $this->currentQuestionIndex--;
            if ($this->currentAttempt?->status === 'in_progress') {
                $this->currentAttempt->update([
                    'current_question_index' => $this->currentQuestionIndex,
                ]);
            }
        }
    }

    public function selectAnswer($questionId, $questionAnswerId)
    {
        $this->selectedAnswers[$questionId] = $questionAnswerId;

        if ($this->currentAttempt?->status === 'in_progress') {
            QuizAttemptAnswer::updateOrCreate(
                [
                    'quiz_attempt_id' => $this->currentAttempt->id,
                    'question_id'     => $questionId,
                ],
                [
                    'question_answer_id' => $questionAnswerId,
                ]
            );
        }
    }

    public function submitQuiz()
    {
        if (!$this->currentAttempt || $this->currentAttempt->status !== 'in_progress') return;

        $totalScore = 0;

        foreach ($this->questions as $question) {
            $userAnswerId = $this->selectedAnswers[$question->id] ?? null;
            if ($userAnswerId) {
                $selectedOption = $question->answers->firstWhere('id', $userAnswerId);
                if ($selectedOption?->is_correct) {
                    $totalScore += $question->points;
                }
            }
        }

        $achievedPercentage = $this->totalPoints > 0 ? ($totalScore / $this->totalPoints) * 100 : 0;
        $isPassed = $achievedPercentage >= $this->passingPercentage;

        $this->currentAttempt->update([
            'completed_at'           => Carbon::now(),
            'score_obtained'         => $totalScore,
            'is_passed'              => $isPassed,
            'status'                 => 'completed',
            'current_question_index' => 0,
        ]);

        $this->score = $totalScore;
        $this->isFinished = true;
        $this->refreshAttemptsCount();
    }

    public function retryQuiz()
    {
        $this->startNewAttempt();
    }

    public function backToCourse()
    {
        return redirect()->route('student.course.sections', [
            'course' => $this->quiz->course->slug
        ]);
    }

    public function render()
    {
        return view('livewire.student.quiz-runner')->layout('layouts.classroom');
    }
}
