<?php

namespace App\Domain;

use App\Models\Mother;

abstract class MaternalService
{
    protected Mother $mother;

    public function __construct(Mother $mother)
    {
        $this->mother = $mother;
    }

    public function mother(): Mother
    {
        return $this->mother;
    }

    public function __destruct()
{
    unset($this->mother);
}

public function setMother(Mother $mother): void
{
    $this->mother = $mother;
}
abstract public function recommendedFollowUp(?int $gestationalWeek): string;
}