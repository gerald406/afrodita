<?php

namespace App\Observers;

use App\Models\Enrollment;
use Carbon\Carbon;

class EnrollmentObserver
{
    /**
     * Cuando se está creando una nueva matrícula.
     */
    public function creating(Enrollment $enrollment): void
    {
        // Si la matrícula se crea como 'active', asignamos fecha de caducidad a 30 días.
        if ($enrollment->status === 'active') {
            $enrollment->expiration_date = Carbon::now()->addDays(30);
        }
    }

    /**
     * Cuando se actualiza una matrícula (por ejemplo, cambia de 'pending' a 'active').
     */
    public function updating(Enrollment $enrollment): void
    {
        // Verificar si el campo 'status' está cambiando a 'active' y que aún no tenga fecha de caducidad.
        if ($enrollment->isDirty('status') && $enrollment->status === 'active' && is_null($enrollment->expiration_date)) {
            $enrollment->expiration_date = Carbon::now()->addDays(30);
        }
    }
}
