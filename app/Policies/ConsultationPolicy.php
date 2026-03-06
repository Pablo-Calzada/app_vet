<?php

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    public function view(User $user, Consultation $consultation): bool
    {
        return $user->clinics()->where('clinic_id', $consultation->clinic_id)->wherePivot('is_active', true)->exists();
    }

    public function create(User $user): bool 
    {
        $clinicId = app('current_clinic_id');
        return $user->hasRoleInClinic($clinicId, 'admin_clinic') ||
               $user->hasRoleInClinic($clinicId, 'vet');
    }

    public function update(User $user, Consultation $consultation): bool 
    {
        return $user->hasRoleInClinic($consultation->clinic_id, 'admin_clinic') || 
               $user->hasRoleInClinic($consultation->clinic_id, 'vet');
    }

    public function delete(User $user, Consultation $consultation): bool 
    {
        return $user->hasRoleInClinic($consultation->clinic_id, 'admin_clinic');
    }
}
