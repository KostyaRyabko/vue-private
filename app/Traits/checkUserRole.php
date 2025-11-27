<?php
declare(strict_types=1);

namespace App\Traits;

use CurrentSeller;
use App\Models\CRM\CrmRole;

/**
 * checkUserRole
 */
trait checkUserRole
{
    /**
     * @param ...$data
     * @return bool
     */
    public static function hasRole(...$data): bool
    {
        $user = CurrentSeller::user();

        foreach ($user->rolesForUser as $role) {

            $permission = CrmRole::where('id', $role->id)->first();

            foreach ($data as $params) {

                foreach ($params['roles'] as $roles) {

                    if ($role->name === $roles) {
                        foreach ($params['permissions'] as $permissions) {
                            if ($permission->permissions->contains('name', $permissions)) {
                                return true;
                            }
                        }
                    }
                }
            }
        }

        foreach ($data as $params) {
            foreach ($params['permissions'] as $permissions) {
                if ($user->permissionsForUser->contains('name', $permissions)) {
                    return true;
                }
            }
        }


        return false;
    }
}
