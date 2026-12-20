<?php 
namespace App\Models; 
use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\Relations\BelongsTo; 
class Bookmark extends Model { protected $fillable = ['user_id', 'nasa_id', 'section', 'title', 'image_url', 'note']; public function user(): BelongsTo { return $this->belongsTo(\App\Models\User::class); } }
