<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Psr7\Request;

class Admin_ProfessionalController extends Controller
{
    public function index()
    {
        $professionals = User::where('role', UserRole::Professional)
            ->withCount('services')
            ->orderBy('name')
            ->get();

        return view('professionals_admin_index', compact('professionals'));
    }

    public function show(User $professional)
    {
        abort_unless($professional->isProfessional(), 404);

        $professional->load('services');

        return view('professional_admin_show', compact('professional'));
    }
}
