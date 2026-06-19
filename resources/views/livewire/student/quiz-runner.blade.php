<div class="max-w-3xl mx-auto px-4 py-8">

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- PANTALLA DE RESULTADOS CON RETROALIMENTACIÓN           --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    @if($isFinished)
        @php
            $percentage = $this->scorePercentage;
            $passingPercent = $this->passingPercentage;
            $hasApproved = $percentage >= $passingPercent;
        @endphp

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden text-center border border-gray-100">

            {{-- Banner de Estado --}}
            <div class="{{ $hasApproved ? 'bg-gradient-to-r from-emerald-500 to-teal-600' : 'bg-gradient-to-r from-rose-500 to-red-600' }} px-8 py-10 relative">
                @if($hasApproved)
                    <div class="mx-auto w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mb-3">
                        <i class="fas fa-trophy text-3xl text-white"></i>
                    </div>
                    <h2 class="text-3xl font-black text-white tracking-tight">¡Examen Aprobado!</h2>
                    <p class="mt-1 text-emerald-100 text-sm font-medium">Has demostrado un excelente dominio sobre esta materia.</p>
                @else
                    <div class="mx-auto w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mb-3">
                        <i class="fas fa-times-circle text-3xl text-white"></i>
                    </div>
                    <h2 class="text-3xl font-black text-white tracking-tight">Sigue Intentándolo</h2>
                    <p class="mt-1 text-rose-100 text-sm font-medium">Revisa las lecciones del curso para reforzar tus conocimientos.</p>
                @endif

                <div class="mt-6 inline-flex flex-col items-center bg-black/10 backdrop-blur-sm rounded-2xl px-10 py-4 border border-white/10 shadow-sm">
                    <div class="flex items-baseline text-white">
                        <span class="text-6xl font-black tracking-tighter">{{ $percentage }}</span>
                        <span class="text-2xl font-bold ml-0.5 text-white/80">%</span>
                    </div>
                    <span class="text-white/70 text-xs uppercase tracking-widest font-bold mt-1">
                        Calificación Final
                    </span>
                </div>
            </div>

            {{-- Fichas Analíticas --}}
            <div class="p-6 bg-gray-50/50 border-b border-gray-100 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm text-center">
                    <span class="block text-xl font-bold text-gray-800">
                        {{ round($score) }} <span class="text-sm font-normal text-gray-400">/ {{ round($totalPoints) }}</span>
                    </span>
                    <span class="text-xs text-gray-400 font-medium block mt-1 uppercase tracking-wider">
                        <i class="fas fa-star text-yellow-500 mr-1"></i> Puntos Logrados
                    </span>
                </div>

                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm text-center">
                    <span class="block text-xl font-bold {{ $hasApproved ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $passingPercent }}% <span class="text-xs font-normal text-gray-400">mínimo</span>
                    </span>
                    <span class="text-xs text-gray-400 font-medium block mt-1 uppercase tracking-wider">
                        <i class="fas fa-check-circle mr-1"></i> Para Aprobar
                    </span>
                </div>

                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm text-center">
                    <span class="block text-xl font-bold text-indigo-600">
                        {{ $quiz->max_attempts == 0 ? '∞' : "$attemptsCount / {$quiz->max_attempts}" }}
                    </span>
                    <span class="text-xs text-gray-400 font-medium block mt-1 uppercase tracking-wider">
                        <i class="fas fa-history mr-1"></i> Intentos Usados
                    </span>
                </div>
            </div>

            {{-- Botonera de Acciones (Inyección del botón de feedback) --}}
            <div class="p-6 flex flex-col sm:flex-row justify-center gap-3 bg-white border-b border-gray-100">
                <button wire:click="backToCourse" class="inline-flex justify-center items-center px-5 py-3 border border-gray-200 text-sm font-bold rounded-xl text-gray-700 bg-white hover:bg-gray-50 transition shadow-sm active:scale-95">
                    <i class="fas fa-arrow-left mr-2 text-gray-400"></i> Volver al temario
                </button>

                <button wire:click="toggleFeedback" class="inline-flex justify-center items-center px-5 py-3 border border-transparent text-sm font-bold rounded-xl shadow-md text-white {{ $showFeedback ? 'bg-gray-700 hover:bg-gray-800' : 'bg-teal-600 hover:bg-teal-700' }} transition active:scale-95">
                    <i class="fas {{ $showFeedback ? 'fa-eye-slash' : 'fa-clipboard-check' }} mr-2"></i>
                    {{ $showFeedback ? 'Ocultar Revisión' : 'Ver Retroalimentación' }}
                </button>

                @if($remainingAttempts > 0 || $quiz->max_attempts == 0)
                    <button wire:click="retryQuiz" wire:confirm="¿Estás seguro? Tu nota actual quedará guardada en el historial." class="inline-flex justify-center items-center px-5 py-3 border border-transparent text-sm font-bold rounded-xl shadow-md text-white bg-indigo-600 hover:bg-indigo-700 transition active:scale-95">
                        <i class="fas fa-redo mr-2"></i> Intentar de nuevo
                    </button>
                @else
                    <div class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-gray-100 text-gray-400 text-sm font-bold border border-gray-200">
                        <i class="fas fa-lock mr-2"></i> Sin intentos disponibles
                    </div>
                @endif
            </div>

            {{-- ══════════════════════════════════════════════════ --}}
            {{-- SECCIÓN COMPLETA DE RETROALIMENTACIÓN DESPLEGABLE --}}
            {{-- ══════════════════════════════════════════════════ --}}
            @if($showFeedback)
                <div class="p-6 sm:p-8 bg-gray-50 text-left space-y-6 max-h-[700px] overflow-y-auto">
                    <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                        <h3 class="text-lg font-bold text-gray-800 uppercase tracking-tight">Revisión Detallada de Respuestas</h3>
                        <span class="text-xs font-semibold text-gray-400 bg-white px-3 py-1 rounded-lg border border-gray-200 shadow-sm">
                            Haga scroll para ver todo el examen
                        </span>
                    </div>

                    @foreach($questions as $qIndex => $question)
                        @php
                            $userAnswerId = $selectedAnswers[$question->id] ?? null;
                            $selectedAnswer = $question->answers->firstWhere('id', $userAnswerId);
                            $isCorrectQuestion = $selectedAnswer?->is_correct ?? false;
                        @endphp

                        <div class="bg-white rounded-xl border p-5 shadow-sm transition duration-200 hover:shadow-md
                            {{ $isCorrectQuestion ? 'border-l-4 border-l-emerald-500' : 'border-l-4 border-l-rose-500' }}">
                            
                            {{-- Encabezado de Pregunta --}}
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="w-7 h-7 rounded-full text-white flex items-center justify-center text-xs font-black flex-shrink-0
                                    {{ $isCorrectQuestion ? 'bg-emerald-500' : 'bg-rose-500' }}">
                                    {{ $qIndex + 1 }}
                                </span>
                                <span class="text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-100 px-2 py-0.5 rounded-md">
                                    {{ $question->type === 'multiple_choice' ? 'Múltiple' : ($question->type === 'true_false' ? 'V / F' : 'Única') }}
                                </span>
                                <span class="text-xs font-bold bg-yellow-50 text-yellow-700 px-2 py-0.5 rounded-md ml-auto">
                                    {{ $question->points }} pt(s)
                                </span>
                                <span class="text-xs font-bold px-2 py-0.5 rounded-md shadow-sm border
                                    {{ $isCorrectQuestion ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-rose-50 border-rose-200 text-rose-700' }}">
                                    <i class="fas {{ $isCorrectQuestion ? 'fa-check' : 'fa-times' }} mr-1"></i>
                                    {{ $isCorrectQuestion ? 'Correcta' : 'Incorrecta' }}
                                </span>
                            </div>

                            {{-- Enunciado --}}
                            @if($question->content)
                                <div class="prose prose-sm max-w-none text-gray-800 leading-relaxed font-medium mb-3">
                                    {!! $question->content !!}
                                </div>
                            @endif

                            {{-- Imagen adjunta de la pregunta --}}
                            @if($question->question_image)
                                <div class="my-3 flex justify-start">
                                    <img src="{{ Storage::url($question->question_image) }}" alt="Imagen descriptiva" class="max-h-40 w-auto object-contain rounded-lg border border-gray-200 bg-gray-50">
                                </div>
                            @endif

                            {{-- Lista de Opciones Evaluadas --}}
                            <div class="space-y-2 mt-4">
                                @foreach($question->answers as $answer)
                                    @php
                                        $isThisSelected = $userAnswerId == $answer->id;
                                        $isThisCorrect  = (bool) $answer->is_correct;
                                    @endphp

                                    <div class="flex items-center gap-3 p-3 rounded-xl border text-sm transition font-medium select-none
                                        {{ $isThisSelected && $isThisCorrect ? 'border-emerald-500 bg-emerald-50 text-emerald-900 ring-1 ring-emerald-200' : '' }}
                                        {{ $isThisSelected && !$isThisCorrect ? 'border-rose-500 bg-rose-50 text-rose-900 ring-1 ring-rose-200' : '' }}
                                        {{ !$isThisSelected && $isThisCorrect ? 'border-emerald-400 bg-emerald-50/30 text-emerald-800 border-dashed' : '' }}
                                        {{ !$isThisSelected && !$isThisCorrect ? 'border-gray-100 bg-gray-50/50 text-gray-500' : '' }}
                                    ">
                                        {{-- Icono representativo de estado --}}
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-xs flex-shrink-0 border shadow-xs
                                            {{ $isThisSelected && $isThisCorrect ? 'bg-emerald-600 text-white border-transparent' : '' }}
                                            {{ $isThisSelected && !$isThisCorrect ? 'bg-rose-600 text-white border-transparent' : '' }}
                                            {{ !$isThisSelected && $isThisCorrect ? 'bg-white text-emerald-600 border-emerald-400' : 'bg-white text-gray-300 border-gray-200' }}
                                        ">
                                            @if($isThisSelected && $isThisCorrect)
                                                <i class="fas fa-check"></i>
                                            @elseif($isThisSelected && !$isThisCorrect)
                                                <i class="fas fa-times"></i>
                                            @elseif(!$isThisSelected && $isThisCorrect)
                                                <i class="fas fa-arrow-right"></i>
                                            @else
                                                <div class="w-1.5 h-1.5 rounded-full bg-gray-200"></div>
                                            @endif
                                        </div>

                                        {{-- Imagen de la opción --}}
                                        @if(!empty($answer->answer_image))
                                            <img src="{{ Storage::url($answer->answer_image) }}" alt="Opción" class="w-12 h-12 object-cover rounded-md border bg-white">
                                        @endif

                                        {{-- Texto de la opción --}}
                                        <span class="flex-1 leading-tight">
                                            {{ $answer->answer_text ?? 'Sin contenido textual' }}
                                            @if($isThisSelected)
                                                <span class="text-xs font-bold tracking-wide italic ml-1 opacity-70">(Tu respuesta)</span>
                                            @endif
                                        </span>

                                        {{-- Badge explicativo lateral --}}
                                        @if($isThisCorrect)
                                            <span class="text-[10px] font-black uppercase bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded border border-emerald-200">Correcta</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif

        </div>

    @else
        {{-- ══════════════════════════════════════════════════════ --}}
        {{-- PANTALLA DEL EXAMEN (Mantiene tu UI actual intacta)  --}}
        {{-- ══════════════════════════════════════════════════════ --}}
        <div class="mb-5">
            <div class="flex justify-between items-center mb-2">
                <h1 class="text-lg font-bold text-gray-800 truncate pr-4">
                    {{ $quiz->title }}
                </h1>
                <span class="flex-shrink-0 text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
                    {{ $currentQuestionIndex + 1 }} / {{ $questions->count() }}
                </span>
            </div>

            <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                <div class="bg-indigo-500 h-2 rounded-full transition-all duration-500 ease-out" style="width: {{ (($currentQuestionIndex + 1) / $questions->count()) * 100 }}%"></div>
            </div>

            <div class="mt-2 flex justify-between text-xs text-gray-400 font-medium">
                <span>
                    <i class="fas fa-check-circle text-green-500 mr-1"></i>
                    {{ $this->answeredCount }} respondida(s)
                </span>
                <span>
                    {{ $questions->count() - $this->answeredCount }} sin responder
                </span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 flex flex-col min-h-[480px]">
            <div class="p-6 md:p-8 border-b border-gray-100">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center text-sm font-black flex-shrink-0">
                        {{ $currentQuestionIndex + 1 }}
                    </span>
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-100 px-2 py-1 rounded-lg">
                        {{ $this->currentQuestion->type === 'multiple_choice' ? 'Múltiple selección' : ($this->currentQuestion->type === 'true_false' ? 'Verdadero / Falso' : 'Selección única') }}
                    </span>
                    <span class="ml-auto text-xs font-bold text-yellow-600 bg-yellow-50 px-2 py-1 rounded-lg flex-shrink-0">
                        <i class="fas fa-star mr-1"></i>
                        {{ $this->currentQuestion->points }} pt(s)
                    </span>
                </div>

                @if($this->currentQuestion->content)
                    <div class="prose prose-base max-w-none text-gray-800 leading-relaxed">
                        {!! $this->currentQuestion->content !!}
                    </div>
                @endif

                @if($this->currentQuestion->question_image)
                    <div class="mt-4 flex justify-center">
                        <div class="relative w-full max-w-lg">
                            <img src="{{ Storage::url($this->currentQuestion->question_image) }}" alt="Imagen de la pregunta" class="w-full h-auto max-h-72 object-contain rounded-xl border border-gray-200 shadow-sm bg-gray-50" loading="lazy" onerror="this.closest('div').innerHTML = '<div class=\'flex items-center justify-center h-24 bg-gray-50 rounded-xl border border-dashed border-gray-300 text-gray-400\'><i class=\'fas fa-image text-2xl mr-2\'></i><span class=\'text-sm\'>Imagen no disponible</span></div>'">
                        </div>
                    </div>
                @endif
            </div>

            <div class="p-6 md:p-8 flex-1 bg-gray-50/50">
                <div class="space-y-3">
                    @foreach($this->currentQuestion->answers as $answer)
                        @php
                            $isSelected = isset($selectedAnswers[$this->currentQuestion->id]) && $selectedAnswers[$this->currentQuestion->id] == $answer->id;
                            $hasImage   = !empty($answer->answer_image);
                            $hasText    = !empty($answer->answer_text);
                        @endphp

                        <label wire:click="selectAnswer({{ $this->currentQuestion->id }}, {{ $answer->id }})" class="flex items-center gap-4 p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 select-none {{ $isSelected ? 'border-indigo-500 bg-indigo-50 shadow-sm ring-2 ring-indigo-200' : 'border-gray-200 bg-white hover:border-indigo-300 hover:bg-indigo-50/50 hover:shadow-sm' }}">
                            <div class="flex-shrink-0 w-5 h-5 rounded-full border-2 transition-all flex items-center justify-center {{ $isSelected ? 'border-indigo-600 bg-indigo-600' : 'border-gray-300 bg-white' }}">
                                @if($isSelected)
                                    <div class="w-2 h-2 rounded-full bg-white"></div>
                                @endif
                            </div>

                            @if($hasImage)
                                <div class="flex-shrink-0">
                                    <img src="{{ Storage::url($answer->answer_image) }}" alt="Imagen de la opción" class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-lg border-2 shadow-sm transition-all duration-200 {{ $isSelected ? 'border-indigo-400' : 'border-gray-200' }}" loading="lazy" onerror="this.outerHTML = '<div class=\'w-20 h-20 sm:w-24 sm:h-24 rounded-lg bg-gray-100 border border-dashed border-gray-300 flex items-center justify-center\'><i class=\'fas fa-image text-gray-300 text-xl\'></i></div>'">
                                </div>
                            @endif

                            @if($hasText)
                                <span class="flex-1 text-sm sm:text-base font-medium leading-snug {{ $isSelected ? 'text-indigo-900' : 'text-gray-700' }}">
                                    {{ $answer->answer_text }}
                                </span>
                            @elseif(!$hasImage)
                                <span class="flex-1 text-sm text-gray-400 italic">Sin contenido</span>
                            @endif

                            @if($isSelected)
                                <i class="fas fa-check-circle text-indigo-500 flex-shrink-0 text-lg"></i>
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="bg-white px-6 py-4 border-t border-gray-100 flex justify-between items-center">
                <button wire:click="prevQuestion" @if($currentQuestionIndex === 0) disabled @endif class="flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-xl transition {{ $currentQuestionIndex === 0 ? 'text-gray-300 cursor-not-allowed' : 'text-gray-600 hover:text-indigo-600 hover:bg-indigo-50' }}">
                    <i class="fas fa-arrow-left"></i>
                    <span class="hidden sm:inline">Anterior</span>
                </button>

                <div class="flex gap-1.5">
                    @foreach($questions as $qi => $q)
                        @php
                            $answered = isset($selectedAnswers[$q->id]);
                            $isCurrent = $qi === $currentQuestionIndex;
                        @endphp
                        <div class="rounded-full transition-all duration-300 {{ $isCurrent ? 'w-5 h-2.5 bg-indigo-600' : ($answered ? 'w-2.5 h-2.5 bg-green-500' : 'w-2.5 h-2.5 bg-gray-200') }}"></div>
                    @endforeach
                </div>

                @if($currentQuestionIndex < $questions->count() - 1)
                    <button wire:click="nextQuestion" class="flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 transition focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <span class="hidden sm:inline">Siguiente</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                @else
                    <button wire:click="submitQuiz" wire:confirm="¿Estás seguro de que deseas enviar el examen? No podrás cambiar tus respuestas." class="flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl shadow-sm text-white bg-green-600 hover:bg-green-700 transition focus:outline-none focus:ring-2 focus:ring-green-500">
                        <i class="fas fa-check-circle"></i>
                        <span>Finalizar</span>
                    </button>
                @endif
            </div>
        </div>

        @if(!isset($selectedAnswers[$this->currentQuestion->id]))
            <p class="mt-3 text-center text-xs text-amber-600 font-medium">
                <i class="fas fa-exclamation-circle mr-1"></i>
                Esta pregunta aún no ha sido respondida
            </p>
        @endif
    @endif
</div>
