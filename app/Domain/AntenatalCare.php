<?php

namespace App\Domain;

class AntenatalCare extends MaternalService
{
    public function recommendedFollowUp(?int $gestationalWeek = null): string
    {
        return $gestationalWeek === null
            ? 'Atur tanggal kontrol berikutnya bersama bidan.'
            : "Jadwal kontrol selanjutnya mengikuti rencana bidan setelah pemeriksaan minggu ke-{$gestationalWeek}.";
    }
}
