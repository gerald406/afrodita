<div class="max-w-5xl mx-auto px-4 py-8">
    
    {{-- Cabecera --}}
    <div class="mb-8 border-b border-gray-200 pb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        
        {{-- Título --}}
        <h1 class="text-3xl font-bold text-white flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 flex-shrink-0">
                <i class="fas fa-stopwatch text-2xl"></i>
            </div>
            <span class="truncate">Simulacros: {{ $course->title }}</span>
        </h1>

        {{-- 🛠️ NUEVO: Botón para volver a Mis Cursos --}}
        <a href="{{ route('student.my-courses') }}" 
           class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50 transition shadow-sm inline-flex items-center flex-shrink-0">
            <i class="fas fa-arrow-left mr-2"></i> Volver a Mis Cursos
        </a>
        
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($quizzes as $quiz)
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-700 p-6 flex flex-col h-full">
                
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                        {{ $quiz->title }}
                    </h3>
                    
                    {{-- Información en Puntos Naturales --}}
                    <div class="flex flex-wrap items-center gap-3 text-sm mb-6">
                        <span class="bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 px-3 py-1 rounded-full font-medium">
                            {{-- 🛠️ FIX 1: Cambiar total_questions por questions_count --}}
                            <i class="far fa-list-alt mr-1"></i> {{ $quiz->questions_count }} preguntas
                        </span>
                        <span class="bg-green-100 dark:bg-green-500/10 text-green-700 dark:text-green-400 px-3 py-1 rounded-full font-medium">
                            {{-- 🛠️ FIX 2: Cambiar passing_points por passing_score y forzar formato natural --}}
                            <i class="fas fa-check-double mr-1"></i> Mínimo: {{ round($quiz->passing_score) }} pts
                        </span>
                    </div>
                </div>

                <div class="mt-auto pt-4 border-t border-gray-100 dark:border-slate-700">
                    @if($quiz->userAttempt && $quiz->userAttempt->status === 'completed')
                        {{-- 🛠️ FIX: Cambiamos a flex-col para agrupar resultados arriba y el botón de reintentar abajo --}}
                        <div class="flex flex-col gap-4">
                            
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                                {{-- Puntaje --}}
                                <div class="flex items-center gap-3 w-full sm:w-auto">
                                    <div class="w-12 h-12 flex-shrink-0 rounded-lg {{ $quiz->userAttempt->is_passed ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} flex items-center justify-center">
                                        <i class="fas {{ $quiz->userAttempt->is_passed ? 'fa-graduation-cap' : 'fa-redo' }} text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500 uppercase font-bold tracking-wider">Tu Puntaje</div>
                                        <div class="text-lg font-black {{ $quiz->userAttempt->is_passed ? 'text-green-600' : 'text-red-600' }}">
                                            {{ round($quiz->userAttempt->score_obtained) }} / {{ round($quiz->questions_sum_points ?? 0) }} <span class="text-sm">pts</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- 🛠️ NUEVO: Botón de Ver Resultados --}}
                                <a href="{{ route('student.quiz.review', $quiz->userAttempt->id) }}" 
                                class="w-full sm:w-auto px-4 py-2 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-lg text-sm font-bold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-slate-600 transition shadow-sm flex items-center justify-center">
                                    <i class="fas fa-eye mr-2"></i> Ver Resultados
                                </a>
                            </div>

                            {{-- Link de Reintentar (Aparece abajo si aún hay intentos disponibles) --}}
                            @if($quiz->max_attempts == 0 || $quiz->userAttempt->attempts < $quiz->max_attempts)
                                <a href="{{ route('student.quiz.show', $quiz->id) }}" class="text-center text-indigo-600 dark:text-indigo-400 font-bold hover:text-indigo-700 dark:hover:text-indigo-300 transition text-sm">
                                    <i class="fas fa-redo mr-1"></i> Intentar de nuevo
                                </a>
                            @endif
                            
                        </div>
                    @else
                        <a href="{{ route('student.quiz.show', $quiz->id) }}" 
                        class="w-full py-3 px-4 bg-slate-900 dark:bg-amber-600 hover:bg-slate-800 dark:hover:bg-amber-500 text-white rounded-xl font-bold flex items-center justify-center gap-2 transition-all">
                            <i class="fas fa-play-circle"></i>
                            {{ $quiz->userAttempt && $quiz->userAttempt->status === 'in_progress' ? 'Continuar' : 'Iniciar Simulacro' }}
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
                <p class="text-gray-500">No se encontraron simulacros publicados.</p>
            </div>
        @endforelse
    </div>
</div>