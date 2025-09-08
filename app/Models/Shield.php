<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shield extends Model
{
    protected $table = 'sodb_shields';
    protected $fillable = ['panel_id', 'shield_number', 'shield_comments', 'user_id', 'created_at'];
    public $timestamps = false;

    public function panel(): BelongsTo { return $this->belongsTo(Panel::class); }
    public function images(): HasMany { return $this->hasMany(ShieldImage::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
