<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AntenatalVisit;
use App\Models\HealthRecord;
use App\Models\ImmunizationServiceRecord;
use App\Models\Mother;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date', 'after_or_equal:start'],
        ]);
        $start = $filters['start'] ?? now()->startOfMonth()->toDateString();
        $end = $filters['end'] ?? now()->endOfMonth()->toDateString();
        $countFor = fn (string $model, string $column) => $model::whereBetween($column, [$start, $end])->count();
        $appointmentWindow = [Carbon::parse($start)->startOfDay(), Carbon::parse($end)->endOfDay()];

        return view('reports.index', [
            'start' => $start,
            'end' => $end,
            'motherCount' => Mother::count(),
            'visitCount' => $countFor(AntenatalVisit::class, 'visit_date'),
            'immunizationCount' => $countFor(ImmunizationServiceRecord::class, 'administered_at'),
            'appointmentCount' => Appointment::whereBetween('scheduled_at', $appointmentWindow)->count(),
            'recordCount' => $countFor(HealthRecord::class, 'recorded_at'),
            'appointments' => Appointment::with('mother')->whereBetween('scheduled_at', $appointmentWindow)->orderBy('scheduled_at')->get(),
        ]);
    }
}
