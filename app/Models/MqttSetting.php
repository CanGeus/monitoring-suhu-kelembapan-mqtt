<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MqttSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'host',
        'tcp_port',
        'websocket_port',
        'tls_tcp_port',
        'tls_websocket_port',
        'username',
        'password',
        'topic',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function booted()
    {
        static::saving(function ($setting) {
            // If this setting is being set to active, deactivate all others
            if ($setting->is_active) {
                static::where('id', '!=', $setting->id)->update(['is_active' => false]);
            }
        });
    }
}
