<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PanelImage extends Model
{
    protected $table = 'sodb_panel_images';
    protected $fillable = ['panel_id', 'panel_image_path', 'panel_image_comments', 'user_id', 'created_at'];
    public $timestamps = false;

    public function panel(): BelongsTo { return $this->belongsTo(Panel::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
