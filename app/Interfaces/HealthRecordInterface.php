<?php

namespace App\Interfaces;

use App\Models\HealthRecord;

interface HealthRecordInterface
{
    public function createRecord(array $data): HealthRecord;
}
