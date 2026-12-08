<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = ['mother_id', 'user_id', 'scheduled_at', 'reason', 'status', 'notes'];
    protected function casts(): array { return ['scheduled_at' => 'datetime']; }
    public function mother(): BelongsTo { return $this->belongsTo(Mother::class); }
    public function midwife(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
}
