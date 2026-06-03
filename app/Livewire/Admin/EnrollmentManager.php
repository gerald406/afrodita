<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EnrollmentManager extends Component
{
    use WithPagination;

    // --- ESTADO DE LA UI (FILTROS Y TABS) ---
    public $activeTab = 'pending'; // 'pending' | 'active' | 'bulk'
    public $search = '';
    public $courseFilter = '';

    // --- SELECCIÓN MASIVA ---
    public $selected = [];
    public $selectAll = false;

    // --- MODAL MANUAL ---
    public $showManualModal = false;
    public $manualCourseId;
    public $manualUserId;
    public $userSearch = '';
    public $foundUsers = [];
    public $isCreatingUser = false;
    public $newUser = [
        'name' => '',
        'email' => '',
        'password' => '',
    ];

    // --- MODAL EDICIÓN ---
    public $showEditModal = false;
    public $editingId = null;
    public $editUser = '';
    public $editCourse = '';
    public $editStatus;
    public $editPrice;
    public $editDate;

    // --- NUEVAS PROPIEDADES PARA GESTIÓN POR CURSO ---
    public $bulkCourseId;
    public $newExpirationDate;
    public $deleteCourseId;

    // =================================================================
    //  LISTENERS Y RESETEOS
    // =================================================================

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCourseFilter()
    {
        $this->resetPage();
    }

    public function updatingActiveTab($value)
    {
        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;

        if ($value !== 'bulk') {
            $this->bulkCourseId = null;
            $this->newExpirationDate = null;
            $this->deleteCourseId = null;
        }
    }

    public function updatedSelectAll($value)
    {
        $this->selected = $value
            ? $this->getQuery()->pluck('id')->map(fn($id) => (string) $id)->toArray()
            : [];
    }

    // =================================================================
    //  BUSCADOR DE USUARIOS (MODAL MANUAL)
    // =================================================================

    public function updatedUserSearch()
    {
        if (strlen($this->userSearch) > 2) {
            $searchTerm = '%' . $this->userSearch . '%';
            $this->foundUsers = User::where('role', 'student')
                ->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', $searchTerm)
                        ->orWhere('email', 'like', $searchTerm);
                })
                ->take(5)
                ->get();
        } else {
            $this->foundUsers = [];
        }
    }

    public function selectUser($id, $name)
    {
        $this->manualUserId = $id;
        $this->userSearch = $name;
        $this->foundUsers = [];
    }

    // =================================================================
    //  CREAR USUARIO RÁPIDO
    // =================================================================

    public function createQuickUser()
    {
        $this->validate([
            'newUser.name' => 'required|min:3',
            'newUser.email' => 'required|email|unique:users,email',
            'newUser.password' => 'required|min:8',
        ]);

        $user = User::create([
            'name' => $this->newUser['name'],
            'email' => $this->newUser['email'],
            'password' => Hash::make($this->newUser['password']),
            'role' => 'student',
        ]);

        $this->selectUser($user->id, $user->name);
        $this->isCreatingUser = false;
        $this->newUser = ['name' => '', 'email' => '', 'password' => ''];

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Usuario creado y seleccionado']);
    }

    // =================================================================
    //  MATRÍCULA MANUAL
    // =================================================================

    public function saveManualEnrollment()
    {
        $this->validate([
            'manualUserId' => 'required|exists:users,id',
            'manualCourseId' => 'required|exists:courses,id',
        ]);

        $exists = Enrollment::where('user_id', $this->manualUserId)
            ->where('course_id', $this->manualCourseId)->exists();

        if ($exists) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => 'El usuario ya está inscrito en este curso']);
            return;
        }

        Enrollment::create([
            'user_id' => $this->manualUserId,
            'course_id' => $this->manualCourseId,
            'status' => 'active',
            'enrolled_at' => now(),
            'price_paid' => 0.00,
        ]);

        $this->showManualModal = false;
        $this->reset(['manualUserId', 'manualCourseId', 'userSearch', 'foundUsers', 'isCreatingUser']);
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Matrícula exitosa']);
    }

    // =================================================================
    //  ACCIONES MASIVAS
    // =================================================================

    public function approveSelected()
    {
        if (empty($this->selected)) return;

        Enrollment::whereIn('id', $this->selected)
            ->get()
            ->each(function ($enrollment) {
                $enrollment->update([
                    'status' => 'active',
                    'enrolled_at' => now()
                ]);
            });

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => count($this->selected) . ' matrícula(s) validadas']);
        $this->resetSelection();
    }

    // Método para eliminar múltiples registros seleccionados
    public function deleteSelected($payload = null)
    {
        if (empty($this->selected)) return;
        Enrollment::whereIn('id', $this->selected)->delete();
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Registros eliminados']);
        $this->resetSelection();
    }

    public function resetSelection()
    {
        $this->selected = [];
        $this->selectAll = false;
    }

    // =================================================================
    //  ACCIONES INDIVIDUALES (EDITAR / ELIMINAR)
    // =================================================================

    public function edit($id)
    {
        $enrollment = Enrollment::findOrFail($id);
        $this->editingId = $id;
        $this->editUser = $enrollment->user->name;
        $this->editCourse = $enrollment->course->title;
        $this->editStatus = $enrollment->status;
        $this->editPrice = $enrollment->price_paid;
        $this->editDate = $enrollment->enrolled_at?->format('Y-m-d');
        $this->showEditModal = true;
    }

    public function update()
    {
        $this->validate([
            'editStatus' => 'required|in:pending,active,completed,cancelled',
            'editPrice' => 'required|numeric|min:0',
            'editDate' => 'required|date',
        ]);

        $enrollment = Enrollment::findOrFail($this->editingId);
        $enrollment->update([
            'status' => $this->editStatus,
            'price_paid' => $this->editPrice,
            'enrolled_at' => $this->editDate,
        ]);

        $this->showEditModal = false;
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Cambios guardados']);
    }

    // Eliminar una sola matrícula
    public function deleteSingle($params = null)
    {
        $id = null;
        if (is_array($params)) {
            $id = $params['id'] ?? null;
        } elseif (is_numeric($params)) {
            $id = $params;
        }
        if ($id) {
            Enrollment::find($id)?->delete();
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Matrícula eliminada']);
        }
    }

    // =================================================================
    //  NUEVAS FUNCIONALIDADES: GESTIÓN POR CURSO
    // =================================================================

    public function updateExpirationForCourse()
    {
        $this->validate([
            'bulkCourseId' => 'required|exists:courses,id',
            'newExpirationDate' => 'required|date',
        ]);

        $courseId = $this->bulkCourseId;
        $newDate = Carbon::parse($this->newExpirationDate);

        $count = Enrollment::where('course_id', $courseId)
            ->where('status', 'active')
            ->update(['expiration_date' => $newDate]);

        $this->dispatch('swal:toast', [
            'type' => 'success',
            'title' => "$count matrículas actualizadas",
            'text' => "Nueva fecha de caducidad: {$newDate->format('d/m/Y')}"
        ]);

        $this->reset(['bulkCourseId', 'newExpirationDate']);
    }

    public function confirmDeleteCourseEnrollments()
    {
        $this->validate([
            'deleteCourseId' => 'required|exists:courses,id',
        ]);

        $course = Course::find($this->deleteCourseId);
        $this->dispatch('confirm-delete-course-enrollments', [
            'courseId' => $this->deleteCourseId,
            'courseTitle' => $course->title,
        ]);
    }

    // Eliminar todas las matrículas de un curso
    public function deleteCourseEnrollments($params = null)
    {
        // Depuración: si el error persiste, puedes descomentar la siguiente línea para ver qué llega
        // logger('deleteCourseEnrollments params:', [$params]);

        $courseId = null;

        // Si es un array asociativo o indexado
        if (is_array($params)) {
            $courseId = $params['courseId'] ?? ($params[0] ?? null);
        }
        // Si es un objeto (stdClass)
        elseif (is_object($params)) {
            $courseId = $params->courseId ?? null;
        }
        // Si es un número directamente
        elseif (is_numeric($params)) {
            $courseId = $params;
        }

        // Si aún no tenemos ID, intentamos obtener de la propiedad pública $deleteCourseId
        if (!$courseId && $this->deleteCourseId) {
            $courseId = $this->deleteCourseId;
        }

        if (!$courseId) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => 'ID de curso no válido. No se pudo extraer el identificador.']);
            return;
        }

        $count = Enrollment::where('course_id', $courseId)->delete();

        $this->dispatch('swal:toast', [
            'type' => 'success',
            'title' => "$count matrículas eliminadas",
        ]);

        $this->reset('deleteCourseId');
    }

    // =================================================================
    //  LISTENERS DE EVENTOS (Livewire)
    // =================================================================
    protected function getListeners()
    {
        return [
            'delete-enrollments-confirmed' => 'deleteSelected',
            'delete-single-confirmed' => 'deleteSingle',
            'delete-course-enrollments-confirmed' => 'deleteCourseEnrollments',
        ];
    }

    // =================================================================
    //  CONSULTAS Y RENDER
    // =================================================================

    private function getQuery()
    {
        return Enrollment::with(['user', 'course'])
            ->when($this->activeTab === 'pending', fn($q) => $q->where('status', 'pending'))
            ->when($this->activeTab === 'active', function ($q) {
                $q->whereIn('status', ['active', 'completed', 'cancelled']);
                if ($this->courseFilter) $q->where('course_id', $this->courseFilter);
            })
            ->when(
                $this->search,
            fn($q) => $q->whereHas(
                'user',
                fn($u) => $u
                    ->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%")
                    ->orWhere('dni', 'like', "%{$this->search}%")  // ← NUEVA LÍNEA
            )
            )
            ->latest('enrolled_at');
    }

    public function render()
    {
        $enrollments = $this->activeTab !== 'bulk'
            ? $this->getQuery()->paginate(10)
            : collect();

        $courses = Course::orderBy('title')->get(['id', 'title']);

        return view('livewire.admin.enrollment-manager', compact('enrollments', 'courses'));
    }
}
