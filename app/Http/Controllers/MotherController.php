<?php

namespace App\Http\Controllers;

use App\Models\Mother;
use App\Services\MotherService;
use App\Services\HealthRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MotherController extends Controller
{
    public function __construct(private MotherService $mothers) {}

    public function index(Request $request): View
    {
        return view('mothers.index', ['mothers' => $this->mothers->list($request->string('q')->toString()), 'search' => $request->string('q')->toString()]);
    }

    public function create(): View { return view('mothers.form', ['mother' => new Mother()]); }
    public function show(Mother $mother): View
    {
        $mother->load(['antenatalVisits.midwife', 'immunizations', 'appointments', 'healthRecords.midwife']);
        $lastVisit = $mother->antenatalVisits->sortByDesc('visit_date')->first();
        return view('mothers.show', [
            'mother' => $mother,
            'followUpMessage' => (new HealthRecordService($mother))->followUpRecommendation($lastVisit?->gestational_week),
            'nextVisit' => $lastVisit?->next_visit,
        ]);
    }
    public function edit(Mother $mother): View { return view('mothers.form', compact('mother')); }

    public function store(Request $request): RedirectResponse
    {
        $mother = $this->mothers->create($this->validated($request));
        return redirect()->route('mothers.show', $mother)->with('success', 'Data ibu berhasil ditambahkan.');
    }

    public function update(Request $request, Mother $mother): RedirectResponse
    {
        $this->mothers->update($mother, $this->validated($request, $mother));
        return redirect()->route('mothers.show', $mother)->with('success', 'Data ibu berhasil diperbarui.');
    }

    public function destroy(Mother $mother): RedirectResponse
    {
        $this->mothers->delete($mother);
        return redirect()->route('mothers.index')->with('success', 'Data ibu berhasil dihapus.');
    }

    private function validated(Request $request, ?Mother $mother = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'national_id' => ['nullable', 'string', 'max:32', Rule::unique('mothers', 'national_id')->ignore($mother?->id)],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'blood_type' => ['nullable', 'in:A,B,AB,O'],
            'gravida' => ['required', 'integer', 'min:1', 'max:20'],
            'status' => ['required', 'in:active,completed,follow_up'],
        ]);
    }
}
