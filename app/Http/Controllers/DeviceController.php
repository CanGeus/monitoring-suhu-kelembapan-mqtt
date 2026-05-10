<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $devices = Device::latest()->get();
        return view('devices.index', compact('devices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('devices.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'topic_identifier' => 'required|string|max:255|unique:devices',
            'max_temperature' => 'nullable|numeric',
            'max_humidity' => 'nullable|numeric',
            'is_active' => 'boolean',
        ]);

        Device::create([
            'name' => $validated['name'],
            'topic_identifier' => $validated['topic_identifier'],
            'max_temperature' => $validated['max_temperature'] ?? null,
            'max_humidity' => $validated['max_humidity'] ?? null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('devices.index')->with('success', 'Device added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Device $device)
    {
        return view('devices.edit', compact('device'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'topic_identifier' => 'required|string|max:255|unique:devices,topic_identifier,' . $device->id,
            'max_temperature' => 'nullable|numeric',
            'max_humidity' => 'nullable|numeric',
            'is_active' => 'boolean',
        ]);

        $device->update([
            'name' => $validated['name'],
            'topic_identifier' => $validated['topic_identifier'],
            'max_temperature' => $validated['max_temperature'] ?? null,
            'max_humidity' => $validated['max_humidity'] ?? null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('devices.index')->with('success', 'Device updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('devices.index')->with('success', 'Device deleted successfully.');
    }
}
