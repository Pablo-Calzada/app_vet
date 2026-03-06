<?php

namespace App\Policies;

use App\Models\MedicalRecord;
use App\Models\User;

class MedicalRecordPolicy
{
    public function view(User $user, MedicalRecord $medicalRecord): bool 
    {
        return $user->clinics()
                    ->where('clinic_id', $medicalRecord->clinic_id)
                    ->wherePivot('is_active', true)
                    ->exists();
    }

    public function create(User $user): bool 
    {
        $clinicId = app('current_clinic_id');
        return $user->hasRoleInClinic($clinicId, 'admin_clinic') ||
               $user->hasRoleInClinic($clinicId, 'vet');
    }

    public function delete(User $user, MedicalRecord $medicalRecord): bool 
    {
        return $user->hasRoleInClinic($medicalRecord->clinic_id, 'admin_clinic');
    }
}
