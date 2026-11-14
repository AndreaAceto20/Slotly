<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::all();
        return view('services_index', compact('services'));
    }


    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return view('service_show', compact('service'));
    }
}
