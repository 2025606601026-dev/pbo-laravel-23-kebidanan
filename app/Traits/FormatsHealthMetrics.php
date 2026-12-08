<?php

namespace App\Traits;

trait FormatsHealthMetrics
{
    protected function formatWeight(?float $weight): string
    {
        return $weight === null ? 'Belum dicatat' : number_format($weight, 1, ',', '.') . ' kg';
    }
}
