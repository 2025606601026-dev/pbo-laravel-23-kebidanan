<?php

namespace App\Services;

use App\Exceptions\MaternalCareException;
use App\Models\Appointment;
use App\Models\AntenatalVisit;
use App\Models\HealthRecord;
use App\Models\ImmunizationServiceRecord;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Throwable;

class CareRecordService
{
    private const TYPES = [
        'visits' => [
            'title' => 'Pemeriksaan kehamilan', 'model' => AntenatalVisit::class, 'date' => 'visit_date',
            'fields' => [
                'visit_date' => ['label' => 'Tanggal pemeriksaan', 'type' => 'date', 'rules' => ['required', 'date']],
                'gestational_week' => ['label' => 'Usia kehamilan (minggu)', 'type' => 'number', 'rules' => ['nullable', 'integer', 'between:1,45']],
                'blood_pressure' => ['label' => 'Tekanan darah', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:20']],
                'weight_kg' => ['label' => 'Berat badan (kg)', 'type' => 'number', 'step' => '0.1', 'rules' => ['nullable', 'numeric', 'between:1,300']],
                'complaints' => ['label' => 'Keluhan', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:2000']],
                'next_visit' => ['label' => 'Rencana kontrol berikutnya', 'type' => 'date', 'rules' => ['nullable', 'date', 'after_or_equal:visit_date']],
                'notes' => ['label' => 'Catatan bidan', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:2000']],
            ],
        ],
        'immunizations' => [
            'title' => 'Imunisasi', 'model' => ImmunizationServiceRecord::class, 'date' => 'administered_at',
            'fields' => [
                'vaccine_name' => ['label' => 'Nama vaksin', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                'dose' => ['label' => 'Dosis ke-', 'type' => 'number', 'rules' => ['required', 'integer', 'between:1,10']],
                'administered_at' => ['label' => 'Tanggal pemberian', 'type' => 'date', 'rules' => ['required', 'date']],
                'notes' => ['label' => 'Catatan', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:2000']],
            ],
        ],
        'appointments' => [
            'title' => 'Jadwal kunjungan', 'model' => Appointment::class, 'date' => 'scheduled_at',
            'fields' => [
                'scheduled_at' => ['label' => 'Waktu kunjungan', 'type' => 'datetime-local', 'rules' => ['required', 'date']],
                'reason' => ['label' => 'Keperluan', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
                'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['scheduled' => 'Terjadwal', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'], 'rules' => ['required', 'in:scheduled,completed,cancelled']],
                'notes' => ['label' => 'Catatan', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:2000']],
            ],
        ],
        'health-records' => [
            'title' => 'Catatan kesehatan', 'model' => HealthRecord::class, 'date' => 'recorded_at',
            'fields' => [
                'record_type' => ['label' => 'Jenis catatan', 'type' => 'text', 'rules' => ['required', 'string', 'max:80']],
                'recorded_at' => ['label' => 'Tanggal pencatatan', 'type' => 'date', 'rules' => ['required', 'date']],
                'details' => ['label' => 'Rincian', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:3000']],
            ],
        ],
    ];

    public function types(): array { return self::TYPES; }

    public function definition(string $type): array
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        return self::TYPES[$type];
    }

    public function list(string $type, string $search = ''): LengthAwarePaginator
    {
        $definition = $this->definition($type);
        $model = $definition['model'];
        return $model::with('mother')->when($search, fn ($q) => $q->whereHas('mother', fn ($m) => $m->where('name', 'like', "%{$search}%")))
            ->latest($definition['date'])->paginate(12)->withQueryString();
    }

    public function find(string $type, int $id): Model
    {
        $model = $this->definition($type)['model'];
        return $model::with('mother')->findOrFail($id);
    }

    public function rules(string $type): array
    {
        $definition = $this->definition($type);
        return ['mother_id' => ['required', 'exists:mothers,id']] + array_map(fn ($field) => $field['rules'], $definition['fields']);
    }

    public function create(string $type, array $data): Model
    {
        $definition = $this->definition($type);
        try {
            return DB::transaction(fn () => $definition['model']::create([...$data, 'user_id' => auth()->id()]));
        } catch (Throwable $exception) {
            throw new MaternalCareException('Catatan pelayanan gagal disimpan.', previous: $exception);
        }
    }

    public function update(string $type, Model $record, array $data): Model
    {
        $this->definition($type);
        try {
            return DB::transaction(function () use ($record, $data) {
                $record->update($data);
                return $record->refresh();
            });
        } catch (Throwable $exception) {
            throw new MaternalCareException('Catatan pelayanan gagal diperbarui.', previous: $exception);
        }
    }

    public function delete(string $type, Model $record): void
    {
        $this->definition($type);
        $record->delete();
    }
}
