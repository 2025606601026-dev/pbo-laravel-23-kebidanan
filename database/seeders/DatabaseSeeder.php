<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mother;
use App\Models\AntenatalVisit;
use App\Models\ImmunizationServiceRecord;
use App\Models\Appointment;
use App\Models\HealthRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@bidancare.test'], [
            'name' => 'Cici Fitri Anggraini', 'password' => Hash::make('BidanCare123!'), 'role' => 'admin',
        ]);
        User::updateOrCreate(['email' => 'bidan@bidancare.test'], [
            'name' => 'Bidan Praktik', 'password' => Hash::make('BidanCare123!'), 'role' => 'user',
        ]);
        $mother = Mother::firstOrCreate(['national_id' => '3276010101010001'], [
            'name' => 'Aulia Rahma', 'date_of_birth' => '1998-03-12', 'phone' => '081234567890',
            'address' => 'Pringsewu, Lampung', 'blood_type' => 'O', 'gravida' => 2, 'status' => 'active',
        ]);
        $user = User::where('email', 'admin@bidancare.test')->first();
        AntenatalVisit::firstOrCreate(['mother_id' => $mother->id, 'visit_date' => now()->subDays(2)->toDateString()], [
            'user_id' => $user->id, 'gestational_week' => 24, 'blood_pressure' => '110/70', 'weight_kg' => 58.4,
            'complaints' => 'Kontrol rutin', 'next_visit' => now()->addDays(14)->toDateString(), 'notes' => 'Contoh data untuk demo tugas.',
        ]);
        ImmunizationServiceRecord::firstOrCreate(['mother_id' => $mother->id, 'vaccine_name' => 'Tetanus', 'administered_at' => now()->subDays(2)->toDateString()], [
            'user_id' => $user->id, 'dose' => 1, 'notes' => 'Contoh data untuk demo tugas.',
        ]);
        Appointment::firstOrCreate(['mother_id' => $mother->id, 'scheduled_at' => now()->addDays(5)->setTime(9, 0)], [
            'user_id' => $user->id, 'reason' => 'Kontrol kehamilan', 'status' => 'scheduled', 'notes' => 'Contoh data untuk demo tugas.',
        ]);
        HealthRecord::firstOrCreate(['mother_id' => $mother->id, 'record_type' => 'Pemeriksaan umum', 'recorded_at' => now()->subDays(2)->toDateString()], [
            'user_id' => $user->id, 'details' => 'Contoh catatan untuk demonstrasi aplikasi.',
        ]);
    }
}
