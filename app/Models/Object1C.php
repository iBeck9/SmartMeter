<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Object1C extends Model
{
    protected $table = 'sodb_objects';
    protected $fillable = ['address_id', 'floor_id', 'object_name', 'user_id', 'created_at'];
    public $timestamps = false;

    public function address(): BelongsTo { return $this->belongsTo(Address::class); }
    public function floor(): BelongsTo { return $this->belongsTo(Floor::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
