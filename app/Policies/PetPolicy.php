<?php

namespace App\Policies;

use App\Models\Pet;
use App\Models\User;

class PetPolicy
{
    public function view(User $user, Pet $pet): bool
    {
        return $user->clinics()
                    ->where('clinic_id', $pet->clinic_id)
                    ->wherePivot('is_active', true)
                    ->exists();
    }

    public function create(User $user):bool 
    {
        $clinicId = app('current_clinic_id');
        return $user->hasRoleInClinic($clinicId, 'admin_clinic') ||
               $user->hasRoleInClinic($clinicId, 'vet') ||
               $user->hasRoleInClinic($clinicId, 'reception') ||
               $user->hasRoleInClinic($clinicId, 'assistant');
    }

    public function update(User $user, Pet $pet): bool 
    {
        return $user->hasRoleInClinic($pet->clinic_id, 'admin_clinic') ||
               $user->hasRoleInClinic($pet->clinic_id, 'vet') ||
               $user->hasRoleInClinic($pet->clinic_id, 'reception') ||
               $user->hasRoleInClinic($pet->clinic_id, 'assistant');
    }

    public function delete(User $user, Pet $pet): bool 
    {
        return $user->hasRoleInClinic($pet->clinic_id, 'admin_clinic') ||
               $user->hasRoleInClinic($pet->clinic_id, 'vet');
    }
}
