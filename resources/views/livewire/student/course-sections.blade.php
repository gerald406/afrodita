{{--
    Vista: Catálogo de contenido del curso por secciones
    Componente: App\Livewire\Student\CourseSections
    Layout: layouts.classroom (tema oscuro)
--}}
<div
    class="min-h-screen bg-slate-900 text-white font-sans"
    x-data="courseSections()"
    @keydown.escape.window="closeVideo()"
    >

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- HEADER FIJO                                            --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div class="sticky top-0 z-40 h-16 bg-slate-950/95 backdrop-blur-sm
            border-b border-slate-800 flex items-center
            justify-between px-4 lg:px-8">

        {{-- Lado Izquierdo: Botón volver y Título del curso --}}
        <div class="flex items-center gap-3 overflow-hidden">
            <a href="{{ route('student.my-courses') }}"
            class="text-slate-400 hover:text-white transition flex-shrink-0
                    flex items-center gap-2 text-sm font-medium">
                <i class="fas fa-arrow-left"></i>
                <span class="hidden sm:inline">Mis cursos</span>
            </a>
            <div class="w-px h-5 bg-slate-700 flex-shrink-0"></div>
            <h1 class="font-bold text-sm sm:text-base lg:text-lg
                    truncate text-white">
                {{ $course->title }}
            </h1>
        </div>

        {{-- Lado Derecho: Botón de Exámenes 👈 NUEVO --}}
        <div class="flex items-center">
            <button @click="showQuizzesModal = true" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-lg shadow-indigo-500/20 flex items-center gap-2">
                <i class="fas fa-clipboard-list"></i>
                <span class="hidden sm:inline">Exámenes</span>
            </button>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- CONTENIDO PRINCIPAL                                    --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-16">

        @if($course->description)
            <p class="text-slate-400 text-sm mb-8 max-w-2xl">
                {{ Str::limit($course->description, 120) }}
            </p>
        @endif

        <div class="space-y-10">

            @forelse($sections as $section)

                <div wire:key="section-{{ $section->id }}">

                    <div class="flex items-center gap-3 mb-4">
                        <span class="flex-shrink-0 w-7 h-7 rounded-full
                                    bg-indigo-600 text-white text-xs font-black
                                    flex items-center justify-center">
                            {{ $sections->count() - $loop->index }}
                        </span>
                        <h2 class="text-base sm:text-lg font-bold text-white">
                            {{ $section->title }}
                        </h2>
                        <div class="flex-1 h-px bg-slate-800"></div>
                    </div>

                    <div class="flex gap-4 overflow-x-auto pb-3
                                scrollbar-thin scrollbar-track-slate-900
                                scrollbar-thumb-slate-700 snap-x snap-mandatory
                                lg:grid lg:grid-cols-3 lg:overflow-visible
                                lg:pb-0">

                        @php
                            $slotsMeta = [
                                'material' => [
                                    'label'     => 'Material',
                                    'icon'      => 'fa-file-alt',
                                    'gradient'  => 'from-blue-900/80 to-slate-900',
                                    'badge_bg'  => 'bg-blue-500/20 text-blue-300
                                                    border border-blue-500/30',
                                    'btn_class' => 'bg-blue-600 hover:bg-blue-700',
                                ],
                                'video' => [
                                    'label'     => 'Video',
                                    'icon'      => 'fa-play-circle',
                                    'gradient'  => 'from-red-900/80 to-slate-900',
                                    'badge_bg'  => 'bg-red-500/20 text-red-300
                                                    border border-red-500/30',
                                    'btn_class' => 'bg-red-600 hover:bg-red-700',
                                ],
                                'solucionario' => [
                                    'label'     => 'Solucionario',
                                    'icon'      => 'fa-check-circle',
                                    'gradient'  => 'from-green-900/80 to-slate-900',
                                    'badge_bg'  => 'bg-green-500/20 text-green-300
                                                    border border-green-500/30',
                                    'btn_class' => 'bg-green-600 hover:bg-green-700',
                                ],
                            ];
                        @endphp

                        @foreach($slotsMeta as $slotKey => $meta)
                            @php
                                $content    = $section->contents->firstWhere('slot', $slotKey);
                                $hasContent = $content && $content->hasContent();
                            @endphp

                            <div class="flex-shrink-0 w-72 sm:w-80 lg:w-auto snap-start
                                        bg-slate-800 rounded-2xl overflow-hidden border
                                        border-slate-700 hover:border-slate-500
                                        transition-all duration-300 hover:-translate-y-1
                                        hover:shadow-2xl group flex flex-col">

                                <div class="relative h-44 overflow-hidden bg-slate-900
                                            flex items-center justify-center">

                                    @if($hasContent && $slotKey === 'video')
                                        <img
                                            src="{{ $content->thumbnail ?? $course->image_path }}"
                                            alt="{{ $content->title ?? $meta['label'] }}"
                                            class="w-full h-full object-cover transition-transform
                                                   duration-500 group-hover:scale-105"
                                            onerror="this.src='{{ $course->image_path }}'"
                                        >
                                        {{-- Overlay clickeable --}}
                                        <div
                                            data-video-url="{{ $content->video_iframe }}"
                                            data-title="{{ $content->title ?? $meta['label'] }}"
                                            @click="openVideo($el.dataset.videoUrl, $el.dataset.title)"
                                            class="absolute inset-0 bg-black/40 group-hover:bg-black/20
                                                   transition-colors flex items-center justify-center
                                                   cursor-pointer">
                                            <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur-sm
                                                        border-2 border-white/50 flex items-center justify-center
                                                        group-hover:scale-110 transition-transform
                                                        pointer-events-none">
                                                <i class="fas fa-play text-white text-xl ml-1"></i>
                                            </div>
                                        </div>
                                        <div class="absolute bottom-2 left-2 flex items-center
                                                    gap-1 bg-black/70 px-2 py-1 rounded-lg">
                                            <i class="fab fa-youtube text-red-500 text-xs"></i>
                                            <span class="text-white text-[10px] font-bold">
                                                YouTube
                                            </span>
                                        </div>

                                    @elseif($hasContent && $content->file_type === 'image'
                                            && $content->path_or_url)
                                        <img
                                            src="{{ $content->public_url }}"
                                            alt="{{ $content->title ?? $meta['label'] }}"
                                            class="w-full h-full object-cover transition-transform
                                                   duration-500 group-hover:scale-105"
                                            onerror="this.closest('.relative').innerHTML =
                                                '<div class=\'w-full h-full flex flex-col
                                                items-center justify-center bg-slate-800/50\'>' +
                                                '<i class=\'fas fa-image text-4xl text-slate-600\'></i>' +
                                                '</div>'"
                                        >

                                    @elseif($hasContent && $content->file_type === 'pdf')
                                        <div class="w-full h-full bg-gradient-to-br
                                                    {{ $meta['gradient'] }}
                                                    flex flex-col items-center
                                                    justify-center gap-2">
                                            <i class="fas fa-file-pdf text-5xl text-red-400
                                                       group-hover:scale-110 transition-transform"></i>
                                            <span class="text-xs font-bold text-slate-400
                                                         uppercase tracking-widest">
                                                PDF
                                            </span>
                                        </div>

                                    @elseif($hasContent && $content->file_type === 'link')
                                        <div class="w-full h-full bg-gradient-to-br
                                                    {{ $meta['gradient'] }}
                                                    flex flex-col items-center
                                                    justify-center gap-2">
                                            <i class="fas fa-link text-4xl text-indigo-400
                                                       group-hover:scale-110 transition-transform"></i>
                                            <span class="text-xs font-bold text-slate-400
                                                         uppercase tracking-widest">
                                                Enlace
                                            </span>
                                        </div>

                                    @else
                                        <div class="w-full h-full bg-slate-800/50
                                                    flex flex-col items-center
                                                    justify-center gap-2">
                                            <i class="fas {{ $meta['icon'] }} text-4xl
                                                       text-slate-600"></i>
                                            <span class="text-xs text-slate-600
                                                         font-medium italic">
                                                Sin contenido
                                            </span>
                                        </div>
                                    @endif

                                    <div class="absolute top-2 right-2">
                                        <span class="text-[10px] font-bold px-2 py-0.5
                                                     rounded-full backdrop-blur-sm
                                                     {{ $meta['badge_bg'] }}">
                                            {{ $meta['label'] }}
                                        </span>
                                    </div>
                                </div>

                                <div class="p-4 flex-1 flex flex-col justify-between">
                                    <div>
                                        <p class="text-sm font-bold text-white
                                                   line-clamp-2 leading-snug mb-1">
                                            @if($hasContent && $content->title)
                                                {{ $content->title }}
                                            @else
                                                {{ $meta['label'] }} — {{ $section->title }}
                                            @endif
                                        </p>
                                        @if($hasContent && $slotKey !== 'video'
                                            && $content->file_type)
                                            <p class="text-[10px] text-slate-500
                                                       uppercase font-bold tracking-wider">
                                                {{ strtoupper($content->file_type) }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="mt-3">
                                        @if($hasContent)

                                            @if($slotKey === 'video')
                                                <button
                                                    data-video-url="{{ $content->video_iframe }}"
                                                    data-title="{{ $content->title ?? $meta['label'] }}"
                                                    @click="openVideo($el.dataset.videoUrl, $el.dataset.title)"
                                                    class="w-full flex items-center justify-center gap-2 py-2.5
                                                           rounded-xl text-xs font-bold text-white transition
                                                           shadow-lg {{ $meta['btn_class'] }}">
                                                    <i class="fas fa-play"></i>
                                                    Ver Video
                                                </button>

                                            @elseif($content->file_type === 'link')
                                                <a href="{{ $content->public_url }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="w-full flex items-center justify-center
                                                          gap-2 py-2.5 rounded-xl text-xs font-bold
                                                          text-white transition shadow-lg
                                                          {{ $meta['btn_class'] }}">
                                                    <i class="fas fa-external-link-alt"></i>
                                                    Abrir Enlace
                                                </a>

                                            @else
                                                <a href="{{ $content->public_url }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="w-full flex items-center justify-center
                                                          gap-2 py-2.5 rounded-xl text-xs font-bold
                                                          text-white transition shadow-lg
                                                          {{ $meta['btn_class'] }}">
                                                    <i class="fas fa-download"></i>
                                                    Descargar
                                                    {{ strtoupper($content->file_type) }}
                                                </a>
                                            @endif

                                        @else
                                            <button disabled
                                                    class="w-full flex items-center justify-center
                                                           gap-2 py-2.5 rounded-xl text-xs font-bold
                                                           text-slate-600 bg-slate-700/50
                                                           cursor-not-allowed">
                                                <i class="fas fa-lock text-xs"></i>
                                                No disponible
                                            </button>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>

            @empty
                <div class="text-center py-20 bg-slate-800/50 rounded-2xl
                            border border-dashed border-slate-700">
                    <i class="fas fa-layer-group text-5xl text-slate-600 mb-4"></i>
                    <p class="text-slate-400 font-medium">
                        Este curso aún no tiene contenido disponible.
                    </p>
                </div>
            @endforelse

        </div>

        {{-- ══════════════════════════════════════════════════ --}}
        {{-- TRIGGER DE CARGA PROGRESIVA                        --}}
        {{-- ══════════════════════════════════════════════════ --}}
        @if($hasMore)
            <div id="load-more-trigger" class="mt-10 flex justify-center">
                <div wire:loading wire:target="loadMore"
                     class="w-full space-y-10">
                    @for($i = 0; $i < 2; $i++)
                        <div class="animate-pulse">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-7 h-7 bg-slate-700 rounded-full"></div>
                                <div class="h-4 bg-slate-700 rounded w-48"></div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                @for($j = 0; $j < 3; $j++)
                                    <div class="bg-slate-800 rounded-2xl overflow-hidden">
                                        <div class="h-44 bg-slate-700"></div>
                                        <div class="p-4 space-y-2">
                                            <div class="h-3 bg-slate-700 rounded w-3/4"></div>
                                            <div class="h-3 bg-slate-700 rounded w-1/2"></div>
                                            <div class="h-8 bg-slate-700 rounded-xl mt-3"></div>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    @endfor
                </div>

                <button
                    wire:click="loadMore"
                    wire:loading.remove
                    wire:target="loadMore"
                    class="px-6 py-3 bg-slate-800 hover:bg-slate-700 border
                           border-slate-600 rounded-xl text-sm font-bold
                           text-slate-300 hover:text-white transition">
                    <i class="fas fa-chevron-down mr-2"></i>
                    Cargar más secciones
                </button>
            </div>
        @else
            @if($sections->count() > 0)
                <div class="mt-12 text-center">
                    <div class="inline-flex items-center gap-2 text-xs text-slate-600
                                font-medium border border-slate-800 px-4 py-2 rounded-full">
                        <i class="fas fa-check-circle text-green-600"></i>
                        Has visto todo el contenido del curso
                    </div>
                </div>
            @endif
        @endif

    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- MODAL DE EXÁMENES (Alpine.js)                          --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div x-show="showQuizzesModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-cloak>
        <div x-show="showQuizzesModal" x-transition.opacity class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"></div>
        
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div x-show="showQuizzesModal" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                @click.away="showQuizzesModal = false"
                class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl w-full max-w-4xl p-6 relative">
                
                <div class="flex justify-between items-center border-b border-slate-700 pb-4 mb-4">
                    <h3 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fas fa-tasks text-indigo-500"></i> Exámenes del Curso
                    </h3>
                    <button @click="showQuizzesModal = false" class="text-slate-400 hover:text-white transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="space-y-4 max-h-[70vh] overflow-y-auto pr-2 custom-scrollbar">
                    {{-- @forelse($this->courseQuizzes as $quiz) --}}
                    @forelse($quizzes as $quiz)
                        <div class="bg-slate-800/50 rounded-xl p-5 border {{ $quiz->best_attempt ? 'border-indigo-500/30' : 'border-slate-700' }} flex flex-col md:flex-row justify-between items-start md:items-center gap-6 transition hover:bg-slate-800">
                            
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h4 class="text-lg font-bold text-white">{{ $quiz->title }}</h4>
                                    @if($quiz->is_available)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Disponible</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">No Disponible</span>
                                    @endif
                                </div>
                                
                                <p class="text-sm text-slate-400 mb-4">{{ $quiz->description ?? 'Sin instrucciones previas.' }}</p>

                                <div class="flex flex-wrap gap-4 text-xs font-medium text-slate-300">
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-clock text-slate-500"></i> {{ $quiz->duration_minutes > 0 ? $quiz->duration_minutes . ' min' : 'Sin límite' }}
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-bullseye text-slate-500"></i> Porcentaje min: {{ $quiz->passing_score }} %
                                    </div>
                                    @if($quiz->max_attempts > 0)
                                    <div class="flex items-center gap-1">
                                        <i class="fas fa-redo text-slate-500"></i> Intentos: {{ $quiz->attempts_count }} / {{ $quiz->max_attempts }}
                                    </div>
                                    @endif
                                    @if($quiz->availability_message)
                                    <div class="flex items-center gap-1 text-amber-400">
                                        <i class="fas fa-calendar-alt"></i> {{ $quiz->availability_message }}
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-col items-start md:items-end gap-3 min-w-[200px] w-full md:w-auto">
    
                                {{-- Tarjeta de Calificación (Se mantiene intacta) --}}
                                @if($quiz->best_attempt)
                                    <div class="text-left md:text-right w-full">
                                        <div class="inline-flex items-center gap-3 px-4 py-2 rounded-lg {{ $quiz->best_attempt->is_passed ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-rose-500/10 text-rose-400 border-rose-500/20' }} border w-full justify-between md:justify-end">
                                            <div class="text-left">
                                                <span class="block text-[10px] font-semibold uppercase tracking-wider opacity-70">Calificación Máxima</span>
                                                <span class="block text-xl font-bold leading-none mt-1">{{ $quiz->best_attempt->score_obtained }} <span class="text-sm font-normal">pts</span></span>
                                            </div>
                                            <i class="fas {{ $quiz->best_attempt->is_passed ? 'fa-check-circle' : 'fa-times-circle' }} text-2xl opacity-80"></i>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-2">
                                            <i class="fas fa-history mr-1"></i> Rendido el {{ \Carbon\Carbon::parse($quiz->best_attempt->completed_at)->format('d/m/Y') }}
                                        </p>
                                    </div>
                                @endif

                                {{-- ════════════════════════════════════════════════════════════ --}}
                                {{-- SISTEMA DE BOTONES INTELIGENTES (UX/UI OPTIMIZED)            --}}
                                {{-- ════════════════════════════════════════════════════════════ --}}
                                <div class="w-full mt-1 flex flex-col gap-2">
                                    @php
                                        $hasCompleted = $quiz->attempts_count > 0;
                                        $isInProgress = $quiz->last_attempt && $quiz->last_attempt->status === 'in_progress';
                                    @endphp

                                    @if($hasCompleted)
                                        {{-- 1. Ya tiene intentos: Mostrar botón de acceso a la Retroalimentación --}}
                                        <a href="{{ route('student.quiz.show', $quiz->id) }}" 
                                        class="bg-teal-600 hover:bg-teal-500 text-white w-full py-2 px-4 rounded-lg text-center text-sm font-bold transition flex items-center justify-center gap-2 shadow-md">
                                            <i class="fas fa-clipboard-check"></i> Ver Retroalimentación
                                        </a>

                                        {{-- Opciones secundarias si ya completó al menos uno --}}
                                        @if($isInProgress)
                                            <a href="{{ route('student.quiz.show', $quiz->id) }}" 
                                            class="bg-amber-600 hover:bg-amber-500 text-white w-full py-2 px-4 rounded-lg text-center text-xs font-bold transition flex items-center justify-center gap-2">
                                                <i class="fas fa-play-circle"></i> Continuar nuevo intento
                                            </a>
                                        @elseif($quiz->is_available)
                                            <a href="{{ route('student.quiz.show', $quiz->id) }}" 
                                            class="bg-slate-700 hover:bg-slate-600 text-white w-full py-2 px-4 rounded-lg text-center text-xs font-bold transition flex items-center justify-center gap-2 border border-slate-600">
                                                <i class="fas fa-redo"></i> Intentar de nuevo
                                            </a>
                                        @endif

                                    @else
                                        {{-- 2. No tiene exámenes finalizados --}}
                                        @if($isInProgress)
                                            <a href="{{ route('student.quiz.show', $quiz->id) }}" 
                                            class="bg-amber-600 hover:bg-amber-500 text-white w-full py-2.5 px-4 rounded-lg text-center text-sm font-bold transition flex items-center justify-center gap-2 shadow-md">
                                                <i class="fas fa-play-circle"></i> Continuar Intento
                                            </a>
                                        @elseif($quiz->is_available)
                                            <a href="{{ route('student.quiz.show', $quiz->id) }}" 
                                            class="bg-indigo-600 hover:bg-indigo-500 text-white w-full py-2.5 px-4 rounded-lg text-center text-sm font-bold transition flex items-center justify-center gap-2 shadow-md">
                                                Rendir Examen <i class="fas fa-arrow-right"></i>
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 px-4">
                            <div class="bg-slate-800/50 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-folder-open text-3xl text-slate-600"></i>
                            </div>
                            <h4 class="text-lg font-medium text-slate-300">Aún no hay exámenes</h4>
                            <p class="text-slate-500 text-sm mt-1">El instructor no ha publicado evaluaciones para este curso.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- MODAL DE VIDEO (Alpine.js — fullscreen)               --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div
        x-show="modal.open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex flex-col bg-black/95 backdrop-blur-sm"
        style="display:none"
        >

    
        <div class="flex items-center justify-between px-4 sm:px-6 py-4
                    border-b border-white/10 flex-shrink-0">
            <h3 class="font-bold text-white text-sm sm:text-base truncate pr-4"
                x-text="modal.title">
            </h3>
            <button
                @click="closeVideo()"
                class="flex-shrink-0 w-9 h-9 rounded-full bg-white/10
                       hover:bg-white/20 flex items-center justify-center
                       text-white transition">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="flex-1 flex items-center justify-center p-4 sm:p-8">
            <div class="w-full max-w-5xl aspect-video bg-black rounded-xl
                        overflow-hidden shadow-2xl">
                <iframe id="modal-video-iframe" src="" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-white/10 flex-shrink-0 text-center">
            <p class="text-xs text-slate-500">
                Presiona <kbd class="bg-slate-800 text-slate-300 px-1.5 py-0.5
                              rounded text-xs font-mono">ESC</kbd>
                para cerrar
            </p>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- JAVASCRIPT: Alpine + Intersection Observer             --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <script>
        function courseSections() {
            return {
                showQuizzesModal: false, // 👈 AÑADIR ESTA LÍNEA

                modal: {
                    open:  false,
                    title: ''
                },

                openVideo(videoUrl, title) {
                    console.log('[DEBUG] openVideo called');
                    console.log('[DEBUG] videoUrl recibida:', videoUrl);
                    console.log('[DEBUG] title:', title);

                    if (!videoUrl) {
                        console.error('[DEBUG] No video URL');
                        return;
                    }

                    let src = videoUrl;

                    // Agregar autoplay y mute para que se reproduzca automáticamente
                    if (src.includes('youtube.com/embed')) {
                        // YouTube: necesitamos mute=1 para autoplay
                        let separator = src.includes('?') ? '&' : '?';
                        src += separator + 'autoplay=1&mute=1&rel=0';
                        console.log('[DEBUG] YouTube URL final:', src);
                    } else if (src.includes('vimeo.com')) {
                        // Vimeo: muted=1
                        let separator = src.includes('?') ? '&' : '?';
                        src += separator + 'autoplay=1&muted=1';
                        console.log('[DEBUG] Vimeo URL final:', src);
                    } else {
                        console.warn('[DEBUG] Dominio no reconocido:', src);
                    }

                    // Primero asignar título y abrir modal
                    this.modal.title = title;
                    this.modal.open = true;
                    document.body.classList.add('overflow-hidden');

                    // Esperar a que termine la transición CSS (350ms)
                    setTimeout(() => {
                        const iframeEl = document.getElementById('modal-video-iframe');
                        if (iframeEl) {
                            iframeEl.src = src;
                            console.log('[DEBUG] iframe.src asignado:', iframeEl.src);
                        } else {
                            console.error('[DEBUG] No se encontró el iframe #modal-video-iframe');
                        }
                    }, 350);
                },

                closeVideo() {
                    const iframeEl = document.getElementById('modal-video-iframe');
                    if (iframeEl) iframeEl.src = '';

                    this.modal.open  = false;
                    this.modal.title = '';
                    document.body.classList.remove('overflow-hidden');
                }
            };
        }

        document.addEventListener('livewire:initialized', () => {
            function setupObserver() {
                const trigger = document.getElementById('load-more-trigger');
                if (!trigger) return;

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            observer.disconnect();
                            @this.call('loadMore');
                        }
                    });
                }, {
                    root:       null,
                    threshold:  0.1,
                    rootMargin: '100px'
                });

                observer.observe(trigger);
            }

            setupObserver();

            Livewire.hook('commit', ({ succeed }) => {
                succeed(() => setTimeout(setupObserver, 150));
            });
        });
    </script>

    <style>
        .scrollbar-thin::-webkit-scrollbar        { height: 4px; }
        .scrollbar-track-slate-900::-webkit-scrollbar-track  { background: #0f172a; }
        .scrollbar-thumb-slate-700::-webkit-scrollbar-thumb  {
            background: #334155;
            border-radius: 2px;
        }
        .scrollbar-thumb-slate-700::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>

</div>