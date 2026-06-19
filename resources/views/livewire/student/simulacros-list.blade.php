<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Cabecera --}}
        <div class="mb-8">
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Centro de Simulacros</h2>
            <p class="text-slate-500 mt-2 text-sm">Aquí encontrarás todas las evaluaciones correspondientes a los cursos que has adquirido.</p>
        </div>

        {{-- Grid de Exámenes --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($quizzes as $quiz)
                <div class="bg-white rounded-2xl shadow-sm border {{ $quiz->best_attempt ? 'border-emerald-200' : 'border-slate-200' }} p-6 flex flex-col transition hover:shadow-md">
                    
                    {{-- Badge de Estado y Curso --}}
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-md line-clamp-1">
                            <i class="fas fa-book-open mr-1"></i> {{ $quiz->course_title }}
                        </span>
                        @if($quiz->is_available)
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase tracking-wide">Habilitado</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 uppercase tracking-wide">Deshabilitado</span>
                        @endif
                    </div>

                    {{-- Título --}}
                    <h3 class="text-lg font-bold text-slate-800 mb-2 leading-tight">{{ $quiz->title }}</h3>
                    
                    {{-- Detalles técnicos --}}
                    <div class="flex flex-wrap gap-3 text-xs text-slate-500 mb-6 font-medium">
                        <div class="flex items-center gap-1"><i class="fas fa-clock"></i> {{ $quiz->duration_minutes > 0 ? $quiz->duration_minutes . ' min' : 'Sin límite' }}</div>
                        <div class="flex items-center gap-1"><i class="fas fa-bullseye"></i> Porcentaje min: {{ $quiz->passing_score }} %</div>
                        @if($quiz->max_attempts > 0)
                            <div class="flex items-center gap-1"><i class="fas fa-redo"></i> Intentos: {{ $quiz->attempts_count }}/{{ $quiz->max_attempts }}</div>
                        @endif
                    </div>

                    {{-- Resultados o Mensajes --}}
                    <div class="mt-auto">
                        @if($quiz->best_attempt)
                            <div class="bg-slate-50 rounded-xl p-3 mb-4 flex justify-between items-center border border-slate-100">
                                <div>
                                    <span class="block text-[10px] font-bold text-slate-400 uppercase">Mejor Calificación</span>
                                    <span class="text-lg font-black {{ $quiz->best_attempt->is_passed ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $quiz->best_attempt->score_obtained }} pts
                                    </span>
                                </div>
                                <i class="fas {{ $quiz->best_attempt->is_passed ? 'fa-check-circle text-emerald-500' : 'fa-times-circle text-rose-500' }} text-2xl"></i>
                            </div>
                        @endif

                        @if(!$quiz->is_available && $quiz->availability_message)
                            <div class="text-xs text-amber-600 font-bold bg-amber-50 px-3 py-2 rounded-lg mb-4 text-center">
                                <i class="fas fa-info-circle mr-1"></i> {{ $quiz->availability_message }}
                            </div>
                        @endif

                        {{-- Botón de Acción --}}
                        @if($quiz->is_available)
                            <a href="{{ route('student.quiz.show', $quiz->id) }}" class="block w-full bg-slate-900 hover:bg-indigo-600 text-white text-center font-bold py-2.5 rounded-xl transition text-sm">
                                {{ $quiz->last_attempt && $quiz->last_attempt->status === 'in_progress' ? 'Continuar prueba' : 'Desarrollar prueba' }}
                            </a>
                        @else
                            <button disabled class="block w-full bg-slate-100 text-slate-400 text-center font-bold py-2.5 rounded-xl text-sm cursor-not-allowed">
                                Prueba no disponible
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clipboard-list text-3xl text-slate-300"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-700">Aún no hay simulacros</h3>
                    <p class="text-slate-500 mt-2">No tienes evaluaciones programadas en tus cursos adquiridos actualmente.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>