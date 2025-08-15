<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Log;

class ApprovalPolicy
{
    use HandlesAuthorization;

    const TIMESTAMP_APPROVAL_AUTHORITY = 'timestamp_approval';

    /**
     * Determine whether the user can view the approval dashboard.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user)
    {
        // Eager load the necessary relationships
        $user->load('groups.authorities');

        foreach ($user->groups as $group) {
            foreach ($group->authorities as $authority) {
                if (in_array(self::TIMESTAMP_APPROVAL_AUTHORITY, json_decode($authority->authorities, true))) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Determine whether the user can view the timestamps for a specific user.
     *
     * @param  \App\Models\User  $approver
     * @param  \App\Models\User  $targetUser
     * @return bool
     */
    public function view(User $approver, User $targetUser)
    {
        return $this->canManageUser($approver, $targetUser);
    }

    /**
     * Determine whether the user can update the timestamps for a specific user.
     *
     * @param  \App\Models\User  $approver
     * @param  \App\Models\User  $targetUser
     * @return bool
     */
    public function update(User $approver, User $targetUser)
    {
        return $this->canManageUser($approver, $targetUser);
    }

    /**
     * Check if the approver has authority over the target user.
     *
     * @param  \App\Models\User  $approver
     * @param  \App\Models\User  $targetUser
     * @return bool
     */
    private function canManageUser(User $approver, User $targetUser)
    {
        // Eager load relationships for efficiency
        $approver->load('groups.authorities');
        $targetUser->load('groups');

        $targetGroupIds = $targetUser->groups->pluck('id');

        foreach ($approver->groups as $group) {
            foreach ($group->authorities as $authority) {
                // Check if the authority includes timestamp approval
                if (in_array(self::TIMESTAMP_APPROVAL_AUTHORITY, json_decode($authority->authorities, true))) {
                    // Check if the authority's target group matches any of the target user's groups
                    if (in_array($authority->target_group_id, $targetGroupIds->all())) {
                        return true;
                    }
                    // A null target_group_id could signify a global approver
                    if (is_null($authority->target_group_id)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }
}
