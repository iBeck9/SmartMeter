<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Panel extends Model
{
    protected $table = 'sodb_panels';
    protected $fillable = ['address_id', 'floor_id', 'panel_number', 'user_id', 'created_at'];
    public $timestamps = false;

    public function shields(): HasMany { return $this->hasMany(Shield::class); }
    public function address(): BelongsTo { return $this->belongsTo(Address::class); }
    public function floor(): BelongsTo { return $this->belongsTo(Floor::class); }
    public function images(): HasMany { return $this->hasMany(PanelImage::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
