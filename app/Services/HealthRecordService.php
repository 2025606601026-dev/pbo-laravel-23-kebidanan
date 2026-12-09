<?php

namespace App\Services;

use App\Domain\AntenatalCare;
use App\Exceptions\MaternalCareException;
use App\Interfaces\HealthRecordInterface;
use App\Models\HealthRecord;
use App\Models\Mother;
use App\Traits\FormatsHealthMetrics;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthRecordService implements HealthRecordInterface
{
    use FormatsHealthMetrics;

    private Mother $mother;

    public function __construct(Mother $mother)
    {
        $this->mother = $mother;
    }

    public function createRecord(array $data): HealthRecord
    {
        try {
            return DB::transaction(fn () => $this->mother->healthRecords()->create([
                ...$data,
                'record_type' => $data['record_type'] ?? 'pemeriksaan',
                'user_id' => $data['user_id'] ?? auth()->id(),
            ]));
        } catch (Throwable $exception) {
            throw new MaternalCareException('Catatan kesehatan gagal disimpan.', previous: $exception);
        }
    }

    public function followUpRecommendation(?int $week): string
    {
        return (new AntenatalCare($this->mother))->recommendedFollowUp($week);
    }

    public function formatRecordedWeight(?float $weight): string
    {
        return $this->formatWeight($weight);
    }

    public static function activeMotherLabel(): string
    {
        return 'Ibu aktif';
    }
}
