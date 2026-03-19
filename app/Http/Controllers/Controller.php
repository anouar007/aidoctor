<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function logActivity($action, $details = null)
    {
        if (auth()->check()) {
            \App\Models\ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'details' => $details,
                'ip_address' => request()->ip(),
            ]);
        }
    }
}
