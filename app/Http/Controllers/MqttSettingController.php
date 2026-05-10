<?php

namespace App\Http\Controllers;

use App\Models\MqttSetting;
use Illuminate\Http\Request;

class MqttSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = MqttSetting::orderBy('created_at', 'desc')->get();
        return view('mqtt_settings.index', compact('settings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mqtt_settings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'host' => 'required|string|max:255',
            'tcp_port' => 'required|integer',
            'websocket_port' => 'required|integer',
            'tls_tcp_port' => 'nullable|integer',
            'tls_websocket_port' => 'nullable|integer',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'topic' => 'nullable|string|max:255',
        ]);

        $setting = MqttSetting::create($validated);

        // If it's the first one, make it active
        if (MqttSetting::count() === 1) {
            $setting->update(['is_active' => true]);
        }

        return redirect()->route('mqtt-settings.index')->with('success', 'MQTT Broker setting created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MqttSetting $mqttSetting)
    {
        return view('mqtt_settings.edit', compact('mqttSetting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MqttSetting $mqttSetting)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'host' => 'required|string|max:255',
            'tcp_port' => 'required|integer',
            'websocket_port' => 'required|integer',
            'tls_tcp_port' => 'nullable|integer',
            'tls_websocket_port' => 'nullable|integer',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'topic' => 'nullable|string|max:255',
        ]);

        $mqttSetting->update($validated);

        return redirect()->route('mqtt-settings.index')->with('success', 'MQTT Broker setting updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MqttSetting $mqttSetting)
    {
        if ($mqttSetting->is_active) {
            return redirect()->route('mqtt-settings.index')->with('error', 'Cannot delete the active MQTT Broker setting.');
        }

        $mqttSetting->delete();

        return redirect()->route('mqtt-settings.index')->with('success', 'MQTT Broker setting deleted successfully.');
    }

    /**
     * Set the specified resource as the active broker.
     */
    public function makeActive(MqttSetting $mqttSetting)
    {
        $mqttSetting->is_active = true;
        $mqttSetting->save();

        return redirect()->route('mqtt-settings.index')->with('success', 'MQTT Broker ' . $mqttSetting->name . ' is now active.');
    }
    /**
     * Update the topic of the active broker.
     */
    public function updateActiveTopic(Request $request)
    {
        $validated = $request->validate([
            'topic' => 'required|string|max:255',
        ]);

        $activeSetting = MqttSetting::where('is_active', true)->first();

        if ($activeSetting) {
            $activeSetting->update(['topic' => $validated['topic']]);
            return redirect()->back()->with('success', 'Active MQTT Topic updated successfully.');
        }

        return redirect()->back()->with('error', 'No active MQTT Broker found.');
    }
}
