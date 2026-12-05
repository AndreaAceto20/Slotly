<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;


class ProfessionalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $professionals = User::where('role', UserRole::Professional)
            ->withCount('services')
            ->orderBy('name')
            ->get();

        return view('professional_index', compact('professionals'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $professional)
    {
        abort_unless($professional->isProfessional(), 404);

        $professional->load('services');

        return view('professional_show', compact('professional'));
    }
}
