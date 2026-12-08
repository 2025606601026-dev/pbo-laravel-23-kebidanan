<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AntenatalVisit extends Model
{
    protected $fillable = ['mother_id', 'user_id', 'visit_date', 'gestational_week', 'blood_pressure', 'weight_kg', 'complaints', 'next_visit', 'notes'];
    protected function casts(): array { return ['visit_date' => 'date', 'next_visit' => 'date', 'weight_kg' => 'decimal:2']; }
    public function mother(): BelongsTo { return $this->belongsTo(Mother::class); }
    public function midwife(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
}
