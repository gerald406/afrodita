<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\SectionContent;
use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;

class CourseForm extends Component
{
    use WithFileUploads;

    public $course;

    // ── Información básica ────────────────────────────────────
    public $title;
    public $slug;
    public $description;
    public $price;
    public $compare_price;
    public $status      = 'draft';
    public $image;
    public $newImage;
    public $user_id;
    public $category_id;

    // ── Tabs ──────────────────────────────────────────────────
    public $activeTab = 'info';

    // ── Secciones ─────────────────────────────────────────────
    public $sectionTitle;

    // ── Slot activo en edición ────────────────────────────────
    public $activeSlot = null;

    // ── Campos del formulario de slot ─────────────────────────
    public $slotTitle    = '';
    public $slotFileType = 'pdf';
    public $slotFile     = null;
    public $slotUrl      = '';
    public $slotVideoUrl = '';   // URL del video (YouTube/Vimeo)

    // ── Listas ────────────────────────────────────────────────
    public $teachers   = [];
    public $categories = [];

    // ── Edición de título de sección ─────────────────────────
    public $editingSectionId = null;
    public $editingSectionTitle = null;

    public function startEditSection($sectionId)
    {
        $section = CourseSection::find($sectionId);
        if ($section && $section->course_id === $this->course->id) {
            $this->editingSectionId = $sectionId;
            $this->editingSectionTitle = $section->title;
        }
    }

    public function cancelEditSection()
    {
        $this->editingSectionId = null;
        $this->editingSectionTitle = null;
    }

    public function updateSectionTitle()
    {
        $this->validate([
            'editingSectionTitle' => 'required|string|min:3|max:255',
        ]);

        $section = CourseSection::find($this->editingSectionId);
        if ($section && $section->course_id === $this->course->id) {
            $section->update(['title' => $this->editingSectionTitle]);
            $this->course->refresh();
            $this->notify('Título del módulo actualizado', 'success');
        } else {
            $this->notify('No se pudo actualizar el módulo', 'error');
        }

        $this->cancelEditSection();
    }

    // ─────────────────────────────────────────────────────────

    public function mount($course = null)
    {
        $this->teachers   = User::where('role', 'instructor')
            ->orWhere('role', 'admin')
            ->get();
        $this->categories = Category::all();

        if ($course) {
            $this->course        = $course;
            $this->title         = $course->title;
            $this->slug          = $course->slug;
            $this->description   = $course->description;
            $this->price         = $course->price;
            $this->compare_price = $course->compare_price;
            $this->status        = $course->status;
            $this->category_id   = $course->category_id;
            $this->image         = $course->image_path;
            $this->user_id       = $course->user_id;
        } else {
            $this->price   = 0.00;
            $this->user_id = auth()->id();
        }
    }

    public function updatedTitle($value)
    {
        if (!$this->course) {
            $this->slug = Str::slug($value);
        }
    }

    // =========================================================
    //  UTILIDADES
    // =========================================================

    #[On('trigger-delete')]
    public function confirmedDelete($data)
    {
        $method = $data['method'];
        if (method_exists($this, $method)) {
            if ($method === 'clearSlot') {
                $this->clearSlot($data['section_id'], $data['slot']);
            } else {
                $this->$method($data['id']);
            }
        }
    }

    public function notify(string $title, string $type = 'success', string $text = ''): void
    {
        $this->dispatch('swal:toast', [
            'title' => $title,
            'type'  => $type,
            'text'  => $text,
        ]);
    }

    // =========================================================
    //  INFORMACIÓN BÁSICA
    // =========================================================

    public function saveInfo()
    {
        $this->validate([
            'title'       => 'required|min:5',
            'slug'        => [
                'required',
                'alpha_dash',
                'unique:courses,slug,' . ($this->course->id ?? ''),
            ],
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'newImage'    => 'nullable|image|max:2048',
            'user_id'     => 'required|exists:users,id',
        ]);

        $data = [
            'user_id'       => $this->user_id,
            'category_id'   => $this->category_id,
            'title'         => $this->title,
            'slug'          => $this->slug,
            'description'   => $this->description,
            'price'         => $this->price,
            'compare_price' => $this->compare_price,
            'status'        => $this->status,
        ];

        if ($this->newImage) {
            $path            = $this->newImage->store('courses', 'public');
            $data['image_path'] = '/storage/' . $path;
        }

        if ($this->course) {
            $this->course->update($data);
            $this->notify('Curso actualizado correctamente');
        } else {
            $this->course = Course::create($data);
            $this->notify('Curso creado. Ahora agrega el contenido.', 'success');
            return redirect()->route('admin.courses.edit', $this->course);
        }
    }

    // =========================================================
    //  SECCIONES
    // =========================================================

    public function addSection()
    {
        $this->validate(['sectionTitle' => 'required|min:3']);

        $this->course->sections()->create([
            'title'      => $this->sectionTitle,
            'sort_order' => $this->course->sections()->count() + 1,
        ]);

        $this->reset('sectionTitle');
        $this->course->refresh();
        $this->notify('Módulo agregado');
    }

    public function deleteSection(int $id): void
    {
        $section = CourseSection::find($id);

        if (!$section) {
            $this->notify('Módulo no encontrado', 'error');
            return;
        }

        if ((int) $section->course_id !== (int) $this->course->id) {
            $this->notify('No autorizado', 'error');
            return;
        }

        foreach ($section->contents as $content) {
            $this->deleteContentFile($content);
        }

        $section->delete();
        $this->course->refresh();
        $this->notify('Módulo eliminado', 'info');
    }

    // =========================================================
    //  SLOTS (material | video | solucionario)
    // =========================================================

    public function openSlot(int $sectionId, string $slot)
    {
        $this->resetSlotForm();
        $this->activeSlot = ['section_id' => $sectionId, 'slot' => $slot];

        $existing = SectionContent::where('course_section_id', $sectionId)
            ->where('slot', $slot)
            ->first();

        if ($existing) {
            $this->slotTitle = $existing->title ?? '';

            if ($slot === 'video') {
                $this->slotVideoUrl = $existing->video_iframe ?? '';
            } else {
                // ✅ Corregido: eliminada la línea $this->slotIframe = ''
                $this->slotFileType = $existing->file_type ?? 'pdf';
                $this->slotUrl      = ($existing->file_type === 'link')
                    ? ($existing->path_or_url ?? '')
                    : '';
            }
        }
    }

    public function closeSlot()
    {
        $this->resetSlotForm();
    }

    public function saveSlot()
    {
        if (!$this->activeSlot) return;

        $slot      = $this->activeSlot['slot'];
        $sectionId = $this->activeSlot['section_id'];

        if (!$this->validateSlotFields($slot, $sectionId)) return;

        $existing = SectionContent::where('course_section_id', $sectionId)
            ->where('slot', $slot)
            ->first();

        $data = [
            'course_section_id' => $sectionId,
            'slot'              => $slot,
            'title'             => $this->slotTitle ?: null,
        ];

        if ($slot === 'video') {
            // ── VIDEO: convertir URL a embed y guardar ─────────
            $embedUrl = $this->convertToEmbedUrl($this->slotVideoUrl);
            if (!$embedUrl) {
                $this->addError('slotVideoUrl', 'No se pudo procesar la URL del video. Asegúrate de que sea de YouTube o Vimeo.');
                return;
            }
            $data['video_iframe'] = $embedUrl;
            $data['file_type']    = null;
            $data['path_or_url']  = null;
        } else {
            // ── MATERIAL / SOLUCIONARIO ────────────────────────
            $data['video_iframe'] = null;
            $data['file_type']    = $this->slotFileType;

            if ($this->slotFileType === 'link') {
                $data['path_or_url'] = $this->slotUrl;
            } else {
                if ($this->slotFile) {
                    if ($existing?->path_or_url && $existing->file_type !== 'link') {
                        Storage::disk('public')->delete($existing->path_or_url);
                    }
                    $folder = "courses/section-{$sectionId}/{$slot}";
                    $data['path_or_url'] = $this->slotFile->store($folder, 'public');
                } else {
                    $data['path_or_url'] = $existing?->path_or_url;
                }
            }
        }

        SectionContent::updateOrCreate(
            ['course_section_id' => $sectionId, 'slot' => $slot],
            $data
        );

        $this->resetSlotForm();
        $this->course->refresh();
        $this->notify(ucfirst($slot) . ' guardado correctamente');
    }

    public function clearSlot(int $sectionId, string $slot)
    {
        $content = SectionContent::where('course_section_id', $sectionId)
            ->where('slot', $slot)
            ->first();

        if ($content) {
            $this->deleteContentFile($content);
            $content->delete();
            $this->course->refresh();
            $this->notify(ucfirst($slot) . ' eliminado', 'info');
        }
    }

    // =========================================================
    //  HELPERS PRIVADOS
    // =========================================================

    private function validateSlotFields(string $slot, int $sectionId): bool
    {
        $rules    = ['slotTitle' => 'nullable|string|max:255'];
        $messages = [];

        if ($slot === 'video') {
            $rules['slotVideoUrl'] = 'required|url';
            $messages['slotVideoUrl.required'] = 'Debes ingresar la URL del video.';
            $messages['slotVideoUrl.url']      = 'La URL no es válida.';
        } else {
            $rules['slotFileType'] = 'required|in:pdf,link,image';

            if ($this->slotFileType === 'link') {
                $rules['slotUrl']             = 'required|url';
                $messages['slotUrl.required'] = 'Debes ingresar una URL válida.';
                $messages['slotUrl.url']      = 'La URL no tiene un formato válido.';
            } else {
                $existing = SectionContent::where('course_section_id', $sectionId)
                    ->where('slot', $slot)->first();

                $fileRequired = $existing?->path_or_url ? 'nullable' : 'required';
                $mimes        = match ($this->slotFileType) {
                    'pdf'   => '|mimes:pdf',
                    'image' => '|mimes:jpg,jpeg,png,gif,webp',
                    default => '',
                };
                $rules['slotFile']             = "{$fileRequired}|file|max:10240{$mimes}";
                $messages['slotFile.required'] = 'Debes seleccionar un archivo.';
                $messages['slotFile.mimes']    = 'El archivo no tiene el formato permitido.';
            }
        }

        $this->validate($rules, $messages);
        return true;
    }

    /**
     * Convierte una URL de YouTube o Vimeo a su URL embed.
     */
    private function convertToEmbedUrl(string $url): ?string
    {
        $url = trim($url);

        // YouTube
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]+)/', $url, $matches)) {
            $videoId = $matches[1];
            return "https://www.youtube.com/embed/{$videoId}";
        }

        // Vimeo
        if (preg_match('/(?:vimeo\.com\/|player\.vimeo\.com\/video\/)(\d+)/', $url, $matches)) {
            $videoId = $matches[1];
            return "https://player.vimeo.com/video/{$videoId}";
        }

        return null;
    }

    private function deleteContentFile(SectionContent $content): void
    {
        if ($content->path_or_url && $content->file_type !== 'link') {
            Storage::disk('public')->delete($content->path_or_url);
        }
    }

    private function resetSlotForm(): void
    {
        $this->reset(['activeSlot', 'slotTitle', 'slotFile', 'slotUrl', 'slotVideoUrl']);
        $this->slotFileType = 'pdf';
    }

    // =========================================================
    public function render()
    {
        return view('livewire.admin.course-form');
    }
}
