<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Device extends Model
{
    protected $table = 'sodb_devices';
    protected $fillable = [
        'address_id', 'device_type_id', 'object_id', 'shield_id', 'floor_id',
        'actualization_date', 'object_code', 'device_number', 'device_power', 
        'consumer', 'emeter_number', 'in_1c', 'user_id', 'created_at', 'updated_at'
    ];

    protected $casts = [
        'actualization_date' => 'date:Y-m-d',
    ];

    public function address(): BelongsTo     { return $this->belongsTo(Address::class); }
    public function type(): BelongsTo        { return $this->belongsTo(DeviceType::class, 'device_type_id'); }
    public function object(): BelongsTo      { return $this->belongsTo(Object1C::class, 'object_id'); }
    public function shield(): BelongsTo      { return $this->belongsTo(Shield::class); }
    public function floor(): BelongsTo       { return $this->belongsTo(Floor::class); }
    public function readings()               { return $this->hasMany(Reading::class); }
}
