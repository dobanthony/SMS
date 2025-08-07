<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleBasedDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        if ($user->isAdmin()) {
            return inertia('Admin/Dashboard', [
                'message' => 'Welcome Admin!',
                'user' => $user,
            ]);
        }

        if ($user->isTeacher()) {
            return inertia('Teacher/Dashboard', [
                'message' => 'Welcome Teacher!',
                'user' => $user,
            ]);
        }

        if ($user->isStudent()) {
            return inertia('Student/Dashboard', [
                'message' => 'Welcome Student!',
                'user' => $user,
            ]);
        }

        // fallback for unknown role
        abort(403, 'Unauthorized role.');
    }
}
