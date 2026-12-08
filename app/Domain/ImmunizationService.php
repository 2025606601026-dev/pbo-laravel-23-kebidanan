<?php

namespace App\Domain;

class ImmunizationService extends MaternalService
{
    public function recommendedFollowUp(?int $gestationalWeek = null): string
    {
        return 'Periksa rencana dosis berikutnya bersama tenaga kesehatan.';
    }
}
