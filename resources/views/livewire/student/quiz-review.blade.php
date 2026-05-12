<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Revisión: {{ $attempt->quiz->title }}</h1>
            <p class="text-gray-500">Puntaje obtenido: {{ round($attempt->score_obtained) }} pts</p>
        </div>
        <a href="{{ route('student.course.quizzes', $attempt->quiz->course->slug) }}" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50 transition shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i> Volver a la lista
        </a>
    </div>

    <div class="space-y-6">
        @foreach($attempt->quiz->questions as $index => $question)
            @php
                // Buscamos qué respondió el usuario en esta pregunta
                $userAnswer = $attempt->answers->where('question_id', $question->id)->first();
                $userOptionId = $userAnswer?->question_answer_id;
            @endphp

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-600">
                            {{ $index + 1 }}
                        </span>
                        <h3 class="text-lg font-semibold text-gray-800">{!! $question->content !!}</h3>
                    </div>

                    <div class="grid grid-cols-1 gap-3 ml-11">
                        @foreach($question->answers as $option)
                            @php
                                $isUserChoice = $userOptionId == $option->id;
                                $isCorrect = $option->is_correct;
                                
                                // Clases CSS dinámicas
                                $cardClass = 'border-gray-100 bg-gray-50 text-gray-600';
                                if ($isUserChoice && $isCorrect) $cardClass = 'border-green-500 bg-green-50 text-green-700 ring-1 ring-green-500';
                                if ($isUserChoice && !$isCorrect) $cardClass = 'border-red-500 bg-red-50 text-red-700 ring-1 ring-red-500';
                                if (!$isUserChoice && $isCorrect) $cardClass = 'border-green-200 bg-green-50/50 text-green-600';
                            @endphp

                            <div class="flex items-center justify-between p-4 border-2 rounded-xl {{ $cardClass }}">
                                <div class="flex items-center gap-3">
                                    @if($isUserChoice)
                                        <i class="fas {{ $isCorrect ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                    @else
                                        <div class="w-4 h-4 rounded-full border-2 border-current opacity-30"></div>
                                    @endif
                                    <span>{{ $option->answer_text }}</span>
                                </div>
                                
                                @if($isCorrect)
                                    <span class="text-[10px] uppercase font-bold tracking-wider">Correcta</span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    {{-- 🛠️ RETROALIMENTACIÓN --}}
                    @if($question->feedback)
                        <div class="mt-6 ml-11 p-4 bg-amber-50 border-l-4 border-amber-400 rounded-r-lg">
                            <h4 class="text-xs font-bold text-amber-700 uppercase mb-1">Explicación:</h4>
                            <p class="text-sm text-amber-800 italic">{{ $question->feedback }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>