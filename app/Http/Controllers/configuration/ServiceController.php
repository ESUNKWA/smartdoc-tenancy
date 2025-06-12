<?php

namespace App\Http\Controllers\configuration;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function index() {
        $services = Service::all();
        return view('pages.configuration.services.services', compact('services'));
    }

    public function create() {
        return view('pages.configuration.services.form-services', ['service' => null]);
    }

    public function store(Request $request) {
        $request->validate(['r_nom' => 'required|unique:services']);
        Service::create($request->all());
        return back()->with("success", "Enregistrement effectué avec succès");
    }

    public function edit(Service $service) {
        return view('pages.configuration.services.form-services', compact('service'));
    }

    public function update(Request $request, Service $service) {
      
        $request->validate(['r_nom' => 'required|unique:services,r_nom,' . $service->id]);
        $service->update($request->all());
        return redirect()->route('services.index')->with('success', 'Service modifié.');
    }

    public function destroy(Service $service) {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service supprimé.');
    }
}
