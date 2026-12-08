<?php

namespace App\Services;

use App\Models\Mother;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MotherService
{
    public function list(string $search = ''): LengthAwarePaginator
    {
        return Mother::query()
            ->when($search, fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('national_id', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")))
            ->latest()->paginate(10)->withQueryString();
    }

    public function create(array $data): Mother
    {
        return Mother::create($data);
    }

    public function update(Mother $mother, array $data): Mother
    {
        $mother->update($data);
        return $mother->refresh();
    }

    public function delete(Mother $mother): void
    {
        $mother->delete();
    }
}
