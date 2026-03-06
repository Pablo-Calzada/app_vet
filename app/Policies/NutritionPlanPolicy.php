<?php

namespace App\Policies;

use App\Models\NutritionPlan;
use App\Models\User;

class NutritionPlanPolicy
{
    public function view(User $user, NutritionPlan $nutritionPlan): bool 
    {
        return $user->clinics()
                    ->where('clinic_id', $nutritionPlan->clinic_id)
                    ->wherePivot('is_active', true)
                    ->exists();
    }

    public function create(User $user): bool 
    {
        $clinicId = app('current_clinic_id');
        return $user->hasRoleInClinic($clinicId, 'admin_clinic') ||
               $user->hasRoleInClinic($clinicId, 'vet') ||
               $user->hasRoleInClinic($clinicId, 'nutritionist');
    }

    public function update(User $user, NutritionPlan $nutritionPlan): bool 
    {
        return $user->hasRoleInClinic($$nutritionPlan->clinic_id, 'admin_clinic') ||
               $user->hasRoleInClinic($$nutritionPlan->clinic_id, 'vet') ||
               $user->hasRoleInClinic($$nutritionPlan->clinic_id, 'nutritionist');
    }

    public function delete(User $user, NutritionPlan $nutritionPlan): bool 
    {
        return $user->hasRoleInClinic($$nutritionPlan->clinic_id, 'admin_clinic') ||
               $user->hasRoleInClinic($$nutritionPlan->clinic_id, 'vet') ||
               $user->hasRoleInClinic($$nutritionPlan->clinic_id, 'nutritionist');
    }
}
