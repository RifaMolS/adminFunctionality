<?php

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

function logActivity($action)
{
    ActivityLog::create([
        'user_id'   => Auth::id(),
        'action'    => $action,
        'ip_address'=> request()->ip(),
    ]);
}
