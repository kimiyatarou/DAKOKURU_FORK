<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Attendance System Settings
    |--------------------------------------------------------------------------
    |
    | This file contains settings specific to the attendance tracking system.
    |
    */

    // The time of day when the date is considered to have changed for attendance purposes.
    // For example, '05:00' means that work done until 4:59 AM is considered part of the previous day.
    'day_change_time' => '05:00',

    // The number of recent timestamp records to display in the user's history.
    'history_display_limit' => 12,

    // The default approval status for a new timestamp.
    // 0: Unapproved, 1: Approved, etc. This should be managed by a more robust status system in the future.
    'default_approval_status' => 0,

];
