<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mother extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'national_id', 'date_of_birth', 'phone', 'address', 'blood_type', 'gravida', 'status'];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date'];
    }

    public function antenatalVisits(): HasMany { return $this->hasMany(AntenatalVisit::class); }
    public function immunizations(): HasMany { return $this->hasMany(ImmunizationServiceRecord::class); }
    public function appointments(): HasMany { return $this->hasMany(Appointment::class); }
    public function healthRecords(): HasMany { return $this->hasMany(HealthRecord::class); }
}
