<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\QuestionAnswer;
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

    // En app/Livewire/Student/QuizRunner.php

    public $totalPoints = 0; // Nueva propiedad

    public function mount(Quiz $quiz)
    {
        $user = Auth::user();
        $course = $quiz->course; // Asume relación belongsTo en Quiz

        // Validar acceso al curso (expirado o sin matrícula)
        if (!$user->hasActiveEnrollment($course->id) && $user->role !== 'admin') {
            abort(403, 'No tienes acceso a este examen porque tu suscripción ha expirado o no estás matriculado.');
        }

        // 2. 🛠️ FIX: CARGAR LAS PREGUNTAS DEL EXAMEN
        $query = $this->quiz->questions()->with('answers');

        // Aplicar orden aleatorio si está configurado
        if ($this->quiz->is_randomized) {
            $query->inRandomOrder();
        } else {
            $query->orderBy('sort_order', 'asc');
        }

        // Limitar la cantidad de preguntas mostradas
        if ($this->quiz->questions_to_show > 0) {
            $this->questions = $query->take($this->quiz->questions_to_show)->get();
        } else {
            $this->questions = $query->get();
        }

        // Seguridad: Si el examen no tiene preguntas, evitar que el alumno entre
        if ($this->questions->isEmpty()) {
            abort(404, 'Este examen aún no tiene preguntas configuradas.');
        }

        // 3. 🛠️ FIX: CALCULAR EL TOTAL DE PUNTOS POSIBLES
        // Esto soluciona la variable nula en la pantalla de resultados final
        $this->totalPoints = $this->questions->sum('points');

        // 4. 🛠️ FIX: INICIAR EL ESTADO DEL INTENTO
        // Llamamos a la función que recupera un examen en pausa o crea uno nuevo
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

    // FIX: calcula cuántas preguntas ya fueron respondidas (para barra de progreso real)
    public function getAnsweredCountProperty(): int
    {
        return count($this->selectedAnswers);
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

        // 🛠️ FIX: Inicializamos la variable para sumar los PUNTOS, no la cantidad de respuestas
        $totalScore = 0;

        foreach ($this->questions as $question) {
            $userAnswerId = $this->selectedAnswers[$question->id] ?? null;
            if ($userAnswerId) {
                $selectedOption = $question->answers->firstWhere('id', $userAnswerId);
                if ($selectedOption?->is_correct) {
                    // 🛠️ FIX CRÍTICO: Sumamos los puntos reales que vale la pregunta
                    $totalScore += $question->points;
                }
            }
        }

        $this->currentAttempt->update([
            'completed_at'           => Carbon::now(),
            'score_obtained'         => $totalScore, // Guardamos los puntos totales acumulados
            'is_passed'              => $totalScore >= $this->quiz->passing_score, // Ahora la comparación será justa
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
        // 🛠️ FIX: Redirigimos al temario del curso exacto usando el slug
        return redirect()->route('student.course.sections', [
            'course' => $this->quiz->course->slug
        ]);
    }

    public function render()
    {
        return view('livewire.student.quiz-runner')->layout('layouts.classroom');
    }
}
