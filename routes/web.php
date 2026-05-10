<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $activeMqtt = \App\Models\MqttSetting::where('is_active', true)->first();
    $devices = \App\Models\Device::where('is_active', true)
        ->with(['deviceLogs' => function ($query) {
            $query->latest()->limit(20);
        }])
        ->get();
        
    // Transform data for charts
    $devices->each(function ($device) {
        $logs = $device->deviceLogs->reverse();
        $device->chart_labels = $logs->map(fn($log) => $log->created_at->format('H:i'))->values();
        $device->chart_temp = $logs->map(fn($log) => (float)$log->temperature)->values();
        $device->chart_hum = $logs->map(fn($log) => (float)$log->humidity)->values();
    });

    return view('dashboard', compact('activeMqtt', 'devices'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // MQTT Settings Routes
    Route::resource('mqtt-settings', App\Http\Controllers\MqttSettingController::class)->except(['show']);
    Route::patch('mqtt-settings/{mqtt_setting}/active', [App\Http\Controllers\MqttSettingController::class, 'makeActive'])->name('mqtt-settings.make-active');
    Route::patch('mqtt-settings/update-topic', [App\Http\Controllers\MqttSettingController::class, 'updateActiveTopic'])->name('mqtt-settings.update-topic');

    // Devices Routes
    Route::resource('devices', App\Http\Controllers\DeviceController::class)->except(['show']);
});

require __DIR__.'/auth.php';
