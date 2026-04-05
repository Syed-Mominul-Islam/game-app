<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Configuration;

class ConfigurationController extends Controller
{
    
    public function __construct()
    {
        // Protect all methods with appropriate permissions for configurations
        $this->middleware('permission:view configurations')->only(['index', 'show']);
        $this->middleware('permission:create configurations')->only(['create', 'store']);
        $this->middleware('permission:edit configurations')->only(['edit', 'update']);
        $this->middleware('permission:delete configurations')->only('destroy');

    }



    public function index()
    {
        $configurations = Configuration::all();
        return view('configurations.index', compact('configurations'));
    }

    // Show the form for creating a new resource
    public function create()
    {
        return view('configurations.create');
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $request->validate([
            'activity_complete' => 'required|integer',
            'activity_cancel' => 'required|integer',
        ]);

        $config = new Configuration();
        $config->activity_complete = $request->activity_complete;
        $config->activity_cancel = $request->activity_cancel;
        $config->save();


        return redirect()->route('configurations.index')->with('success', 'Configuration created successfully.');
    }

    // Display the specified resource
    public function show($id)
    {
        $configuration = Configuration::findOrFail($id);
        return view('configurations.show', compact('configuration'));
    }

    // Show the form for editing the specified resource
    public function edit($id)
    {
        $configuration = Configuration::findOrFail($id);
        return view('configurations.edit', compact('configuration'));
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'activity_complete' => 'required|integer',
            'activity_cancel' => 'required|integer',
        ]);

        $configuration = Configuration::findOrFail($id);
        $configuration->activity_complete = $request->activity_complete;
        $configuration->activity_cancel = $request->activity_cancel;
        $configuration->save();

        return redirect()->route('configurations.index')->with('success', 'Configuration updated successfully.');
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $configuration = Configuration::findOrFail($id);
        $configuration->delete();

        return redirect()->route('configurations.index')->with('success', 'Configuration deleted successfully.');
    }

}
