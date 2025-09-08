<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Floor extends Model
{
    protected $table = 'sodb_floors';
    protected $fillable = ['floor_name', 'user_id', 'created_at'];
    public $timestamps = false;

    public function devices(): HasMany { return $this->hasMany(Device::class); }
    public function panels(): HasMany { return $this->hasMany(Panel::class); }
    public function objects(): HasMany { return $this->hasMany(Object1C::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
