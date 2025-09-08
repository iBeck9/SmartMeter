<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceType extends Model
{
    protected $table = 'sodb_device_types';
    protected $fillable = ['type_name', 'user_id', 'created_at'];
    public $timestamps = false;

    public function devices(): HasMany { return $this->hasMany(Device::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
