<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment): bool 
    {
        return $user->clinics()
                    ->where('clinic_id', $appointment->clinic_id)
                    ->wherePivot('is_active', true)
                    ->exists();
    }

    public function create(User $user): bool 
    {
        $clinicId = app('current_clinic_id');
        return $user->hasRoleInClinic($clinicId, 'admin_clinic') ||
               $user->hasRoleInClinic($clinicId, 'reception') ||
               $user->hasRoleInClinic($clinicId, 'vet') ||
               $user->hasRoleInClinic($clinicId, 'assistant') ||
               $user->hasRoleInClinic($clinicId, 'nutritionist');
    }

    public function update(User $user, Appointment $appointment): bool 
    {
        return $user->hasRoleInClinic($$appointment->clinic_id, 'admin_clinic') ||
               $user->hasRoleInClinic($$appointment->clinic_id, 'reception') ||
               $user->hasRoleInClinic($$appointment->clinic_id, 'vet') ||
               $user->hasRoleInClinic($$appointment->clinic_id, 'assistant') ||
               $user->hasRoleInClinic($$appointment->clinic_id, 'nutritionist');
    }

    public function delete(User $user, Appointment $appointment): bool 
    {
        return $user->hasRoleInClinic($$appointment->clinic_id, 'admin_clinic') ||
               $user->hasRoleInClinic($$appointment->clinic_id, 'reception') ||
               $user->hasRoleInClinic($$appointment->clinic_id, 'vet');
    }
}
