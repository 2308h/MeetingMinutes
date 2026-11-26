<?php

namespace App\Policies;

use App\Models\MeetingMinute;
use App\Models\User;

/**
 * Every logged-in user may read all minutes (so people who missed a
 * meeting can see what was decided). Only the creator may change them,
 * and minutes marked "final" are locked against edits.
 */
class MeetingMinutePolicy
{
    public function view(User $user, MeetingMinute $meeting): bool
    {
        return true;
    }

    public function update(User $user, MeetingMinute $meeting): bool
    {
        return $meeting->user_id === $user->id && ! $meeting->isFinal();
    }

    public function delete(User $user, MeetingMinute $meeting): bool
    {
        return $meeting->user_id === $user->id;
    }

    /** Add / edit / remove action items, and toggle their status. */
    public function manageActionItems(User $user, MeetingMinute $meeting): bool
    {
        return $meeting->user_id === $user->id;
    }
}
