<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Requests\StoreServiceRequest;
use App\Enums\UserRole;
use App\Models\User;

class Admin_ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::all();
        return view('service_admin_index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $professionals = User::where('role', UserRole::Professional)
            ->orderBy('name')
            ->get();

        return view('service_admin_create', compact('professionals'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request)
    {
        $data = $request->validated();

        $service = Service::create([
            'user_id' => $data['user_id'],
            'name' => $data['name'],
            'description' => $data['description'],
            'duration_minutes' => $data['duration_minutes'],
            'price_cents' => (int) round($data['price'] * 100),
            'deposit_cents' => (int) round($data['deposit'] * 100),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin_services.show', $service)
            ->with('status', 'service-created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        // @dd($service);
        $service->load('professional');

        return view('service_admin_show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        $professionals = User::where('role', UserRole::Professional)
            ->orderBy('name')
            ->get();

        return view('service_admin_edit', compact('service', 'professionals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $data = $request->all();


        $service->update([
            'user_id' => $data['user_id'],
            'name' => $data['name'],
            'description' => $data['description'],
            'duration_minutes' => $data['duration_minutes'],
            'price_cents' => (int) round($data['price'] * 100),
            'deposit_cents' => (int) round($data['deposit'] * 100),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin_services.index')
            ->with('status', 'service-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin_services.index')->with('status', 'service-deleted');
    }
}
