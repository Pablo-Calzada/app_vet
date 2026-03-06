<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
   public function view(User $user, Client $client): bool
   {
        return $user->clinics()
                    ->where('clinic_id', $client->clinic_id)
                    ->wherePivot('is_active', true)
                    ->exists();
   }

   public function create(User $user): bool
   {
        $clinicId = app('current_clinic_id');
        return $user->hasRoleInClinic($clinicId, 'admin_clinic') ||
               $user->hasRoleInClinic($clinicId, 'vet') ||
               $user->hasRoleInClinic($clinicId, 'reception') ||
               $user->hasRoleInClinic($clinicId, 'assistant');
   }

   public function update(User $user, Client $client): bool 
   {
        return $user->hasRoleInClinic($client->clinic_id, 'admin_clinic') || 
               $user->hasRoleInClinic($client->clinic_id, 'vet') || 
               $user->hasRoleInClinic($client->clinic_id, 'reception') || 
               $user->hasRoleInClinic($client->clinic_id, 'assistant');
   }

   public function delete(User $user, client $client): bool 
   {
        return $user->hasRoleInClinic($client->clinic_id, 'admin_clinic') || 
               $user->hasRoleInClinic($client->clinic_id, 'vet');
   }
}
