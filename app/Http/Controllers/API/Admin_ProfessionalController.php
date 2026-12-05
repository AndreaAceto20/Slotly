<?php

namespace App\Http\Controllers\API;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProfessionalRequest;
use App\Models\User;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Str;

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

        return view('professionals_admin_show', compact('professional'));
    }

    public function create()
    {
        return view('professional_admin_create');
    }

    public function store(StoreProfessionalRequest $request)
    {
        $data = $request->validated();

        $professional = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => UserRole::Professional,
            'slug' => $this->uniqueSlug($data['name']),
            'business_name' => $data['business_name'] ?? null,
            'bio' => $data['bio'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin_professionals.show', $professional)
            ->with('status', 'professional-created');
    }

    public function destroy(User $professional)
    {
        abort_unless($professional->isProfessional(), 404);

        $professional->delete();

        return redirect()
            ->route('admin_professionals.index')
            ->with('status', 'professional-deleted');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (User::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }
}
