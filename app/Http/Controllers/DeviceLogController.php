<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Device;
use App\Models\DeviceLog;

class DeviceLogController extends Controller
{
    /**
     * Store a newly created log from IoT Device or Browser Webhook.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'topic_identifier' => 'required|string',
            'temperature' => 'nullable|numeric',
            'humidity' => 'nullable|numeric',
        ]);

        // Find the device by its identifier
        $device = Device::where('topic_identifier', $validated['topic_identifier'])->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found.'
            ], 404);
        }

        // Create the log entry
        $log = DeviceLog::create([
            'device_id' => $device->id,
            'temperature' => $validated['temperature'] ?? null,
            'humidity' => $validated['humidity'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Log saved successfully.',
            'data' => $log
        ], 201);
    }

    /**
     * Get the latest log data for all active devices.
     */
    public function latestData()
    {
        $devices = Device::where('is_active', true)->get();
        $data = $devices->map(function($device) {
            $lastLog = $device->deviceLogs()->latest()->first();
            return [
                'id' => $device->id,
                'temp' => $lastLog ? (float)$lastLog->temperature : '--',
                'hum' => $lastLog ? (float)$lastLog->humidity : '--',
                'time' => $lastLog ? $lastLog->created_at->format('H:i:s') : now()->format('H:i:s')
            ];
        });

        return response()->json($data);
    }
}
