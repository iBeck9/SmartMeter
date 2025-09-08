<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShieldImage extends Model
{
    protected $table = 'sodb_shield_images';
    protected $fillable = ['shield_id', 'shield_image_path', 'shield_image_comments', 'user_id', 'created_at'];
    public $timestamps = false;

    public function shield(): BelongsTo { return $this->belongsTo(Shield::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
