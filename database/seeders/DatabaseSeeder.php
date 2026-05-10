<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MqttSetting;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Default MQTT Broker Setting
        MqttSetting::create([
            'name' => 'HiveMQ Public',
            'host' => 'broker.hivemq.com',
            'tcp_port' => 1883,
            'websocket_port' => 8000,
            'tls_tcp_port' => 8883,
            'tls_websocket_port' => 8884,
            'is_active' => true,
        ]);
    }
}
