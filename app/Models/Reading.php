<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reading extends Model
{
    protected $table = 'sodb_readings';
    protected $fillable = ['device_id', 'reading_value', 'reading_date', 'reading_image_path', 'reading_comments', 'user_id', 'created_at'];
    public $timestamps = false;

    protected $casts = [
        'reading_date' => 'date',
        'created_at'   => 'datetime',
    ];

    public function device(): BelongsTo { return $this->belongsTo(Device::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
