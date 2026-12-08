<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthRecord extends Model
{
    protected $fillable = ['mother_id', 'user_id', 'record_type', 'recorded_at', 'details'];
    protected function casts(): array { return ['recorded_at' => 'date']; }
    public function mother(): BelongsTo { return $this->belongsTo(Mother::class); }
    public function midwife(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
}
