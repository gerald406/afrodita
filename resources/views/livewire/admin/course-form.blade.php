<div>
    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- TABS                                                   --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div class="mb-6 border-b border-gray-200 bg-white rounded-t-lg
                px-4 pt-4 shadow-sm">
        <nav class="-mb-px flex space-x-8">
            <button wire:click="$set('activeTab', 'info')"
                    class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm
                           transition-colors focus:outline-none
                           {{ $activeTab === 'info'
                               ? 'border-indigo-500 text-indigo-600'
                               : 'border-transparent text-gray-500 hover:text-gray-700
                                  hover:border-gray-300' }}">
                <i class="fas fa-info-circle mr-2"></i> Información Básica
            </button>

            @if($course)
                <button wire:click="$set('activeTab', 'curriculum')"
                        class="whitespace-nowrap pb-4 px-1 border-b-2 font-medium text-sm
                               transition-colors focus:outline-none
                               {{ $activeTab === 'curriculum'
                                   ? 'border-indigo-500 text-indigo-600'
                                   : 'border-transparent text-gray-500 hover:text-gray-700
                                      hover:border-gray-300' }}">
                    <i class="fas fa-list-ul mr-2"></i> Temario (Constructor)
                </button>
            @else
                <span class="whitespace-nowrap pb-4 px-1 border-b-2 border-transparent
                             font-medium text-sm text-gray-300 cursor-not-allowed"
                      title="Guarda la información básica primero">
                    <i class="fas fa-lock mr-2"></i> Temario
                </span>
            @endif
        </nav>
    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- TAB: INFORMACIÓN BÁSICA                               --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div class="{{ $activeTab === 'info' ? 'block' : 'hidden' }}">
        <div class="bg-white shadow-xl sm:rounded-lg p-6 border border-gray-100">
            <form wire:submit="saveInfo"
                  class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">
                            Título del Curso
                        </label>
                        <input wire:model.live="title" type="text"
                               class="mt-1 block w-full rounded-md border-gray-300
                                      shadow-sm focus:border-indigo-500
                                      focus:ring-indigo-500">
                        @error('title')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">
                            Slug (URL Amigable)
                        </label>
                        <input wire:model="slug" type="text" readonly
                               class="mt-1 block w-full bg-gray-50 rounded-md
                                      border-gray-300 text-gray-500 cursor-not-allowed">
                        @error('slug')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">
                                Precio Actual
                            </label>
                            <div class="relative mt-1 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0
                                            flex items-center pl-3">
                                    <span class="text-gray-500 sm:text-sm">S/.</span>
                                </div>
                                <input wire:model="price" type="number" step="0.01"
                                       class="block w-full rounded-md border-gray-300
                                              pl-7 focus:border-indigo-500
                                              focus:ring-indigo-500">
                            </div>
                            @error('price')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">
                                Precio Anterior
                                <span class="font-normal text-gray-400">(Opcional)</span>
                            </label>
                            <input wire:model="compare_price" type="number" step="0.01"
                                   class="mt-1 block w-full rounded-md border-gray-300
                                          shadow-sm focus:border-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">
                            Estado de Publicación
                        </label>
                        <select wire:model="status"
                                class="mt-1 block w-full rounded-md border-gray-300
                                       shadow-sm focus:border-indigo-500">
                            <option value="draft">Borrador (Oculto)</option>
                            <option value="published">Publicado (Visible)</option>
                            <option value="archived">Archivado</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700">
                            Categoría
                        </label>
                        <select wire:model="category_id"
                                class="mt-1 block w-full rounded-md border-gray-300
                                       shadow-sm focus:border-indigo-500
                                       focus:ring-indigo-500">
                            <option value="">-- Seleccionar --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">
                            Asignar Docente
                        </label>
                        <select wire:model="user_id"
                                class="mt-1 block w-full rounded-md border-gray-300
                                       shadow-sm">
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">
                            Imagen de Portada
                        </label>
                        <div class="mt-2 flex flex-col gap-4">
                            <div class="w-full h-48 bg-gray-100 rounded-lg overflow-hidden
                                        border border-gray-200 flex items-center
                                        justify-center relative">
                                @if($newImage)
                                    <img src="{{ $newImage->temporaryUrl() }}"
                                         class="object-cover w-full h-full">
                                @elseif($image)
                                    <img src="{{ $image }}"
                                         class="object-cover w-full h-full">
                                @else
                                    <div class="text-center p-4">
                                        <i class="fas fa-image text-4xl text-gray-300 mb-2"></i>
                                        <p class="text-xs text-gray-400">Sin imagen</p>
                                    </div>
                                @endif
                            </div>
                            <input wire:model="newImage" type="file" accept="image/*"
                                   class="block w-full text-sm text-gray-500
                                          file:mr-3 file:py-2 file:px-4 file:rounded-lg
                                          file:border-0 file:text-sm file:font-semibold
                                          file:bg-indigo-50 file:text-indigo-700
                                          hover:file:bg-indigo-100 cursor-pointer">
                            @error('newImage')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700">
                            Descripción del Curso
                        </label>
                        <textarea wire:model="description" rows="4"
                                  class="mt-1 block w-full rounded-md border-gray-300
                                         shadow-sm focus:border-indigo-500
                                         focus:ring-indigo-500 text-sm"
                                  placeholder="Describe brevemente el curso...">
                        </textarea>
                    </div>
                </div>

                <div class="md:col-span-2 flex justify-end border-t pt-4">
                    <button type="submit"
                            class="px-6 py-2 bg-indigo-600 text-white font-bold
                                   rounded-lg shadow hover:bg-indigo-700 transition
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <span wire:loading.remove wire:target="saveInfo">
                            <i class="fas fa-save mr-2"></i>
                            {{ $course ? 'Actualizar Curso' : 'Crear Curso' }}
                        </span>
                        <span wire:loading wire:target="saveInfo">
                            <i class="fas fa-spinner fa-spin mr-2"></i> Guardando...
                        </span>
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- TAB: CURRICULUM                                        --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    <div class="{{ $activeTab === 'curriculum' ? 'block' : 'hidden' }}">
    @if($course)

        <div class="space-y-6">

            {{-- ── Agregar nueva sección ───────────────────── --}}
            <div class="bg-white shadow-sm rounded-xl p-5 border border-gray-100">
                <h3 class="text-sm font-black text-gray-700 uppercase
                           tracking-wider mb-3">
                    <i class="fas fa-plus-circle text-indigo-500 mr-2"></i>
                    Nuevo Módulo
                </h3>
                <div class="flex gap-3">
                    <input wire:model="sectionTitle"
                           type="text"
                           placeholder="Ej: Módulo 1 – Introducción al tema"
                           class="flex-1 rounded-lg border-gray-300 shadow-sm text-sm
                                  focus:border-indigo-500 focus:ring-indigo-500">
                    <button wire:click="addSection"
                            class="px-5 py-2 bg-indigo-600 text-white text-sm font-bold
                                   rounded-lg hover:bg-indigo-700 transition shadow-sm">
                        <i class="fas fa-plus mr-1"></i> Agregar
                    </button>
                </div>
                @error('sectionTitle')
                    <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- ── Lista de secciones ──────────────────────── --}}
            @forelse(
                $course->sections()
                       ->with('contents')
                       ->orderBy('sort_order')
                       ->get()
                as $sectionIndex => $section
                )
                <div class="bg-white shadow-sm rounded-xl border border-gray-100
                            overflow-hidden">

                    {{-- Cabecera de la sección --}}
                    <div class="flex items-center justify-between px-5 py-4
                                bg-gradient-to-r from-indigo-50 to-white
                                border-b border-indigo-100 group">
                        
                        <div class="flex items-center gap-3 flex-1">
                            {{-- Número de sección --}}
                            <span class="w-8 h-8 rounded-full bg-indigo-600 text-white
                                        flex items-center justify-center text-sm font-black
                                        shadow-sm flex-shrink-0">
                                {{ $sectionIndex + 1 }}
                            </span>

                            @if($editingSectionId === $section->id)
                                {{-- 🖊️ Modo edición: input + botones --}}
                                <div class="flex items-center gap-2 flex-1 max-w-md">
                                    <input type="text"
                                        wire:model="editingSectionTitle"
                                        wire:keydown.enter="updateSectionTitle"
                                        wire:keydown.escape="cancelEditSection"
                                        class="w-full border-2 border-indigo-400 rounded-lg px-3 py-1.5
                                                text-sm font-medium text-gray-800 bg-white
                                                focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                                transition shadow-sm"
                                        autofocus>
                                    <button wire:click="updateSectionTitle"
                                            class="text-green-600 hover:text-white hover:bg-green-600
                                                p-1.5 rounded-lg transition-colors"
                                            title="Guardar (Enter)">
                                        <i class="fas fa-check-circle text-lg"></i>
                                    </button>
                                    <button wire:click="cancelEditSection"
                                            class="text-gray-400 hover:text-white hover:bg-gray-500
                                                p-1.5 rounded-lg transition-colors"
                                            title="Cancelar (Esc)">
                                        <i class="fas fa-times-circle text-lg"></i>
                                    </button>
                                </div>
                            @else
                                {{-- 👁️ Modo visual: título editable + botón lápiz --}}
                                <div class="flex items-center gap-2 group/title">
                                    <h4 class="font-bold text-gray-800 cursor-pointer
                                            hover:text-indigo-600 transition-colors
                                            border-b border-dashed border-transparent
                                            hover:border-indigo-300"
                                        wire:click="startEditSection({{ $section->id }})"
                                        title="Haz clic para editar el título">
                                        {{ $section->title }}
                                    </h4>
                                    <button wire:click="startEditSection({{ $section->id }})"
                                            class="text-indigo-300 hover:text-indigo-600
                                                transition-all p-1 rounded-full
                                                opacity-0 group-hover/title:opacity-100
                                                focus:opacity-100"
                                            title="Editar título">
                                        <i class="fas fa-pencil-alt text-xs"></i>
                                    </button>
                                </div>
                            @endif
                        </div>

                        {{-- 🗑️ Botón eliminar (siempre visible) --}}
                        <button wire:click="deleteSection({{ $section->id }})"
                                wire:confirm="¿Eliminar el módulo '{{ $section->title }}' y todo su contenido? Esta acción no se puede deshacer."
                                class="text-gray-300 hover:text-red-500 transition p-2 rounded-lg
                                    hover:bg-red-50 ml-2"
                                title="Eliminar módulo completo">
                            <i class="fas fa-trash-alt text-sm"></i>
                        </button>
                    </div>

                    {{-- ── Los 3 slots fijos ───────────────── --}}
                    @php
                        $slots = [
                            'material' => [
                                'label'    => 'Material',
                                'icon'     => 'fa-file-alt',
                                'bgColor'  => 'bg-blue-50',
                                'txtColor' => 'text-blue-600',
                                'border'   => 'border-blue-200',
                                'btnClass' => 'bg-blue-600 hover:bg-blue-700',
                                'badge'    => 'bg-blue-100 text-blue-700',
                                'ring'     => 'focus:ring-blue-500',
                            ],
                            'video' => [
                                'label'    => 'Video',
                                'icon'     => 'fa-play-circle',
                                'bgColor'  => 'bg-red-50',
                                'txtColor' => 'text-red-600',
                                'border'   => 'border-red-200',
                                'btnClass' => 'bg-red-600 hover:bg-red-700',
                                'badge'    => 'bg-red-100 text-red-700',
                                'ring'     => 'focus:ring-red-500',
                            ],
                            'solucionario' => [
                                'label'    => 'Solucionario',
                                'icon'     => 'fa-check-circle',
                                'bgColor'  => 'bg-green-50',
                                'txtColor' => 'text-green-600',
                                'border'   => 'border-green-200',
                                'btnClass' => 'bg-green-600 hover:bg-green-700',
                                'badge'    => 'bg-green-100 text-green-700',
                                'ring'     => 'focus:ring-green-500',
                            ],
                        ];
                    @endphp

                    <div class="divide-y divide-gray-100">
                    @foreach($slots as $slotKey => $slotMeta)

                        @php
                            $content    = $section->contents->firstWhere('slot', $slotKey);
                            $hasContent = $content && $content->hasContent();
                            $isEditing  = $activeSlot
                                && $activeSlot['section_id'] == $section->id
                                && $activeSlot['slot'] === $slotKey;
                        @endphp

                        <div class="p-4 md:p-5">

                            {{-- Fila resumen del slot --}}
                            <div class="flex items-center gap-3 flex-wrap">

                                {{-- Ícono del slot --}}
                                <div class="flex-shrink-0 w-9 h-9 rounded-lg
                                            {{ $slotMeta['bgColor'] }}
                                            flex items-center justify-center">
                                    <i class="fas {{ $slotMeta['icon'] }}
                                               {{ $slotMeta['txtColor'] }}"></i>
                                </div>

                                {{-- Info --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-xs font-black uppercase
                                                     tracking-wider
                                                     {{ $slotMeta['txtColor'] }}">
                                            {{ $slotMeta['label'] }}
                                        </span>

                                        @if($hasContent)
                                            <span class="text-xs px-2 py-0.5 rounded-full
                                                         font-semibold
                                                         {{ $slotMeta['badge'] }}">
                                                <i class="fas fa-check mr-1"></i>
                                                {{ $content->title ?: 'Guardado' }}
                                            </span>

                                            {{-- Preview link/archivo --}}
                                            @if($slotKey !== 'video' && $content->path_or_url)
                                                <a href="{{ $content->public_url }}"
                                                   target="_blank"
                                                   class="text-xs text-gray-400
                                                          hover:text-indigo-600
                                                          underline truncate max-w-xs">
                                                    <i class="fas {{ $content->file_icon }} mr-1"></i>
                                                    Ver archivo
                                                </a>
                                            @elseif($slotKey === 'video')
                                                <span class="text-xs text-gray-400">
                                                    <i class="fab fa-youtube
                                                               text-red-500 mr-1"></i>
                                                    Video guardado
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-xs text-gray-400 italic">
                                                Sin contenido
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Acciones --}}
                                @if(!$isEditing)
                                    <div class="flex gap-2 flex-shrink-0">
                                        <button
                                            wire:click="openSlot({{ $section->id }},
                                                        '{{ $slotKey }}')"
                                            class="text-xs px-3 py-1.5 rounded-lg font-bold
                                                   border {{ $slotMeta['border'] }}
                                                   {{ $slotMeta['txtColor'] }}
                                                   {{ $slotMeta['bgColor'] }}
                                                   hover:opacity-80 transition">
                                            <i class="fas fa-edit mr-1"></i>
                                            {{ $hasContent ? 'Editar' : 'Agregar' }}
                                        </button>

                                        @if($hasContent)
                                            <button
                                                wire:click="clearSlot(
                                                    {{ $section->id }},
                                                    '{{ $slotKey }}')"
                                                wire:confirm="¿Eliminar el {{ $slotMeta['label'] }} de este módulo?"
                                                class="text-xs px-2 py-1.5 rounded-lg
                                                       text-gray-400 hover:text-red-500
                                                       hover:bg-red-50 transition"
                                                title="Eliminar {{ $slotMeta['label'] }}">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- ── Formulario inline del slot ─ --}}
                            @if($isEditing)
                                <div class="mt-4 p-4 rounded-xl border-2
                                            {{ $slotMeta['border'] }}
                                            {{ $slotMeta['bgColor'] }}
                                            space-y-4">

                                    {{-- Título del slot --}}
                                    <div>
                                        <label class="text-xs font-bold text-gray-600
                                                      uppercase tracking-wider">
                                            Título
                                            <span class="font-normal
                                                         text-gray-400">(opcional)</span>
                                        </label>
                                        <input wire:model="slotTitle"
                                               type="text"
                                               placeholder="Ej: Material de la semana 1"
                                               class="mt-1 block w-full text-sm
                                                      rounded-lg border-gray-300 shadow-sm
                                                      focus:border-indigo-500
                                                      focus:ring-indigo-500">
                                    </div>

                                    {{-- ── VIDEO (CAMBIADO: URL en lugar de iframe) ── --}}
                                    @if($slotKey === 'video')
                                        <div>
                                            <label class="text-xs font-bold text-gray-600
                                                          uppercase tracking-wider">
                                                URL del video (YouTube o Vimeo)
                                            </label>
                                            <input wire:model="slotVideoUrl"
                                                   type="url"
                                                   placeholder="https://www.youtube.com/watch?v=VIDEO_ID"
                                                   class="mt-1 block w-full text-sm rounded-lg border-gray-300
                                                          shadow-sm focus:border-red-400 focus:ring-red-400">
                                            @error('slotVideoUrl')
                                                <span class="text-red-500 text-xs mt-1 block">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                            <p class="text-xs text-gray-400 mt-1.5">
                                                <i class="fab fa-youtube text-red-500 mr-1"></i>
                                                Formatos aceptados:
                                                <code class="bg-gray-100 px-1 rounded">youtube.com/watch?v=ID</code>
                                                o <code class="bg-gray-100 px-1 rounded">youtu.be/ID</code>
                                            </p>
                                        </div>

                                    {{-- ── MATERIAL / SOLUCIONARIO ── --}}
                                    @else
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

                                            {{-- Tipo de archivo --}}
                                            <div>
                                                <label class="text-xs font-bold text-gray-600
                                                              uppercase tracking-wider">
                                                    Tipo de archivo
                                                </label>
                                                <select wire:model.live="slotFileType"
                                                        class="mt-1 block w-full text-sm
                                                               rounded-lg border-gray-300
                                                               shadow-sm
                                                               focus:border-indigo-500
                                                               focus:ring-indigo-500">
                                                    <option value="pdf">
                                                        📄 PDF
                                                    </option>
                                                    <option value="image">
                                                        🖼️ Imagen
                                                    </option>
                                                    <option value="link">
                                                        🔗 Link externo
                                                    </option>
                                                </select>
                                            </div>

                                            {{-- Archivo o URL --}}
                                            <div class="md:col-span-2">
                                                <label class="text-xs font-bold text-gray-600
                                                              uppercase tracking-wider">
                                                    {{ $slotFileType === 'link'
                                                        ? 'URL externa'
                                                        : 'Archivo' }}
                                                </label>

                                                @if($slotFileType === 'link')
                                                    <input wire:model="slotUrl"
                                                           type="url"
                                                           placeholder="https://..."
                                                           class="mt-1 block w-full text-sm
                                                                  rounded-lg border-gray-300
                                                                  shadow-sm
                                                                  focus:border-indigo-500
                                                                  focus:ring-indigo-500">
                                                    @error('slotUrl')
                                                        <span class="text-red-500 text-xs
                                                                     mt-1 block">
                                                            {{ $message }}
                                                        </span>
                                                    @enderror
                                                @else
                                                    <input
                                                        wire:model="slotFile"
                                                        type="file"
                                                        accept="{{ $slotFileType === 'pdf'
                                                            ? 'application/pdf'
                                                            : 'image/*' }}"
                                                        class="mt-1 block w-full text-xs
                                                               text-gray-500 file:mr-3
                                                               file:py-2 file:px-3
                                                               file:rounded-lg file:border-0
                                                               file:text-xs file:font-bold
                                                               file:bg-white file:text-gray-700
                                                               hover:file:bg-gray-100
                                                               cursor-pointer">

                                                    {{-- Loading upload --}}
                                                    <div wire:loading
                                                         wire:target="slotFile"
                                                         class="text-xs text-indigo-600
                                                                mt-1 font-bold">
                                                        <i class="fas fa-spinner
                                                                   fa-spin mr-1"></i>
                                                        Subiendo archivo...
                                                    </div>

                                                    @error('slotFile')
                                                        <span class="text-red-500 text-xs
                                                                     mt-1 block">
                                                            {{ $message }}
                                                        </span>
                                                    @enderror

                                                    {{-- Archivo actual guardado --}}
                                                    @php
                                                        $currentContent = $section->contents
                                                            ->firstWhere('slot', $slotKey);
                                                    @endphp
                                                    @if($currentContent?->path_or_url
                                                        && $currentContent->file_type !== 'link')
                                                        <p class="text-xs text-gray-400
                                                                  mt-1 flex items-center gap-1">
                                                            <i class="fas fa-paperclip"></i>
                                                            Hay un archivo guardado.
                                                            Selecciona uno nuevo
                                                            para reemplazarlo.
                                                        </p>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Botones del formulario --}}
                                    <div class="flex justify-end gap-3 pt-2
                                                border-t border-white/60">
                                        <button wire:click="closeSlot"
                                                type="button"
                                                class="px-4 py-2 text-sm font-medium
                                                       text-gray-600 bg-white border
                                                       border-gray-300 rounded-lg
                                                       hover:bg-gray-50 transition
                                                       shadow-sm">
                                            Cancelar
                                        </button>
                                        <button wire:click="saveSlot"
                                                type="button"
                                                class="px-5 py-2 text-sm font-bold
                                                       text-white rounded-lg shadow-sm
                                                       transition focus:outline-none
                                                       focus:ring-2 focus:ring-offset-1
                                                       {{ $slotMeta['btnClass'] }}
                                                       {{ $slotMeta['ring'] }}">
                                            <span wire:loading.remove
                                                  wire:target="saveSlot">
                                                <i class="fas fa-save mr-1"></i>
                                                Guardar {{ $slotMeta['label'] }}
                                            </span>
                                            <span wire:loading
                                                  wire:target="saveSlot">
                                                <i class="fas fa-spinner
                                                           fa-spin mr-1"></i>
                                                Guardando...
                                            </span>
                                        </button>
                                    </div>

                                </div>{{-- fin formulario slot --}}
                            @endif

                        </div>{{-- fin slot --}}
                    @endforeach
                    </div>{{-- fin divide-y --}}

                </div>{{-- fin sección --}}

            @empty
                <div class="text-center py-16 bg-white rounded-xl border-2
                            border-dashed border-gray-300">
                    <i class="fas fa-layer-group text-gray-200 text-5xl mb-4"></i>
                    <p class="text-gray-500 font-medium">
                        Aún no hay módulos en este curso.
                    </p>
                    <p class="text-gray-400 text-sm mt-1">
                        Escribe un título arriba y haz clic en Agregar.
                    </p>
                </div>
            @endforelse

        </div>

    @endif
    </div>{{-- fin tab curriculum --}}

</div>