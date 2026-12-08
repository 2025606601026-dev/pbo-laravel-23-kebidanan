<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImmunizationServiceRecord extends Model
{
    protected $table = 'immunization_services';
    protected $fillable = ['mother_id', 'user_id', 'vaccine_name', 'dose', 'administered_at', 'notes'];
    protected function casts(): array { return ['administered_at' => 'date']; }
    public function mother(): BelongsTo { return $this->belongsTo(Mother::class); }
    public function midwife(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
}
