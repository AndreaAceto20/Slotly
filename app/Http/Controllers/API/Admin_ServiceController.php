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

    /**<button type="button"
                            x-data=""
                            x-on:click.prevent="$dispatch('open-modal', 'confirm-logout')"
                            class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-800 transition duration-150 ease-in-out">
                            {{ __('Log Out') }}
                        </button>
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
